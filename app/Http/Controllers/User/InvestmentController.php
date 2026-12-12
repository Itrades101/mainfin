<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\InvestmentPlan;
use App\Models\Investment;
use App\Models\Settings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class InvestmentController extends Controller
{
    /**
     * Display all investment plans
     */
    public function plans()
    {
        $title = 'Investment Plans';
        $settings = Settings::first();
        $plans = InvestmentPlan::where('status', 'active')
                              ->orderBy('min_amount', 'asc')
                              ->get();
        
        $user = Auth::user();
        $myInvestments = Investment::where('user_id', $user->id)
                                  ->where('status', 'active')
                                  ->count();
        
        return view('user.investment-plans', compact('title', 'settings', 'plans', 'myInvestments'));
    }

    /**
     * Show investment form for a specific plan
     */
    public function invest($planId)
    {
        $title = 'Make Investment';
        $settings = Settings::first();
        $plan = InvestmentPlan::where('status', 'active')->findOrFail($planId);
        $user = Auth::user();
        
        return view('user.invest', compact('title', 'settings', 'plan'));
    }

    /**
     * Process investment
     */
    public function processInvestment(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'investment_plan_id' => 'required|exists:investment_plans,id',
            'amount' => 'required|numeric|min:0',
            'pin' => 'required|string',
            'auto_reinvest' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $user = Auth::user();
        $plan = InvestmentPlan::findOrFail($request->investment_plan_id);

        // Verify PIN
        if ($user->pin != $request->pin) {
            return back()->with('message', 'Invalid PIN entered!');
        }

        // Check if plan is active
        if ($plan->status != 'active') {
            return back()->with('message', 'This investment plan is not available!');
        }

        // Validate amount range
        if ($request->amount < $plan->min_amount || $request->amount > $plan->max_amount) {
            return back()->with('message', "Investment amount must be between {$plan->min_amount} and {$plan->max_amount}!");
        }

        // Check account balance
        if ($user->account_bal < $request->amount) {
            return back()->with('message', 'Insufficient account balance!');
        }

        // Check account status
        if ($user->account_status == 'on-hold' || $user->account_status == 'suspended') {
            return back()->with('message', 'Your account is currently ' . $user->account_status . '. Please contact support.');
        }

        DB::beginTransaction();
        try {
            // Calculate returns
            $expectedReturn = $plan->calculateReturn($request->amount);
            $totalReturn = $plan->calculateTotalReturn($request->amount);
            
            $startDate = Carbon::now();
            $endDate = Carbon::now()->addDays($plan->duration_days);

            // Create investment
            $investment = Investment::create([
                'user_id' => $user->id,
                'investment_plan_id' => $plan->id,
                'amount' => $request->amount,
                'expected_return' => $expectedReturn,
                'total_return' => $totalReturn,
                'start_date' => $startDate,
                'end_date' => $endDate,
                'status' => 'active',
                'auto_reinvest' => $request->auto_reinvest ?? false,
            ]);

            // Deduct from user balance
            $user->account_bal -= $request->amount;
            $user->save();

            DB::commit();

            return redirect()->route('my-investments')
                           ->with('success', 'Investment created successfully! Your funds will mature on ' . $endDate->format('M d, Y'));
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('message', 'An error occurred processing your investment. Please try again.');
        }
    }

    /**
     * Display user's investments
     */
    public function myInvestments()
    {
        $title = 'My Investments';
        $settings = Settings::first();
        $user = Auth::user();
        
        $investments = Investment::where('user_id', $user->id)
                                 ->with('plan')
                                 ->orderBy('created_at', 'desc')
                                 ->get();
        
        $stats = [
            'total_invested' => Investment::where('user_id', $user->id)->sum('amount'),
            'active_investments' => Investment::where('user_id', $user->id)->where('status', 'active')->count(),
            'completed_investments' => Investment::where('user_id', $user->id)->where('status', 'completed')->count(),
            'total_returns' => Investment::where('user_id', $user->id)->where('status', 'completed')->sum('expected_return'),
        ];
        
        return view('user.my-investments', compact('title', 'settings', 'investments', 'stats'));
    }

    /**
     * Cancel an investment (if allowed)
     */
    public function cancelInvestment($id)
    {
        $investment = Investment::where('user_id', Auth::id())
                                ->where('id', $id)
                                ->firstOrFail();
        
        if ($investment->status != 'active') {
            return back()->with('message', 'This investment cannot be cancelled!');
        }

        // Optional: Add penalty for early cancellation
        $refundAmount = $investment->amount; // Full refund
        // $refundAmount = $investment->amount * 0.9; // 10% penalty
        
        DB::beginTransaction();
        try {
            $investment->status = 'cancelled';
            $investment->save();
            
            // Refund to user account
            $user = Auth::user();
            $user->account_bal += $refundAmount;
            $user->save();
            
            DB::commit();
            
            return back()->with('message', 'Investment cancelled successfully. ' . number_format($refundAmount, 2) . ' has been refunded to your account.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('message', 'An error occurred cancelling your investment.');
        }
    }
}
