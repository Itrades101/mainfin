<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InvestmentPlan;
use App\Models\Investment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class InvestmentPlanController extends Controller
{
    /**
     * Display a listing of investment plans
     */
    public function index()
    {
        $plans = InvestmentPlan::withCount(['investments', 'activeInvestments'])
                               ->orderBy('created_at', 'desc')
                               ->get();
        
        $totalInvestments = Investment::sum('amount');
        $activeInvestments = Investment::where('status', 'active')->sum('amount');
        $completedInvestments = Investment::where('status', 'completed')->count();
        
        return view('admin.investments.index', compact('plans', 'totalInvestments', 'activeInvestments', 'completedInvestments'));
    }

    /**
     * Show the form for creating a new investment plan
     */
    public function create()
    {
        return view('admin.investments.create');
    }

    /**
     * Store a newly created investment plan
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'min_amount' => 'required|numeric|min:0',
            'max_amount' => 'required|numeric|gt:min_amount',
            'interest_rate' => 'required|numeric|min:0',
            'interest_type' => 'required|in:percentage,fixed',
            'duration_days' => 'required|integer|min:1',
            'status' => 'required|in:active,inactive',
            'icon' => 'nullable|string|max:255',
            'color' => 'nullable|string|max:50',
            'features' => 'nullable|array',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $plan = InvestmentPlan::create([
            'name' => $request->name,
            'description' => $request->description,
            'min_amount' => $request->min_amount,
            'max_amount' => $request->max_amount,
            'interest_rate' => $request->interest_rate,
            'interest_type' => $request->interest_type,
            'duration_days' => $request->duration_days,
            'status' => $request->status,
            'icon' => $request->icon ?? 'fa-chart-line',
            'color' => $request->color ?? 'primary',
            'features' => $request->features ?? [],
        ]);

        return redirect()->route('admin.investment-plans.index')
                        ->with('message', 'Investment plan created successfully!');
    }

    /**
     * Show the form for editing an investment plan
     */
    public function edit($id)
    {
        $plan = InvestmentPlan::findOrFail($id);
        return view('admin.investments.edit', compact('plan'));
    }

    /**
     * Update the specified investment plan
     */
    public function update(Request $request, $id)
    {
        $plan = InvestmentPlan::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'min_amount' => 'required|numeric|min:0',
            'max_amount' => 'required|numeric|gt:min_amount',
            'interest_rate' => 'required|numeric|min:0',
            'interest_type' => 'required|in:percentage,fixed',
            'duration_days' => 'required|integer|min:1',
            'status' => 'required|in:active,inactive',
            'icon' => 'nullable|string|max:255',
            'color' => 'nullable|string|max:50',
            'features' => 'nullable|array',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $plan->update([
            'name' => $request->name,
            'description' => $request->description,
            'min_amount' => $request->min_amount,
            'max_amount' => $request->max_amount,
            'interest_rate' => $request->interest_rate,
            'interest_type' => $request->interest_type,
            'duration_days' => $request->duration_days,
            'status' => $request->status,
            'icon' => $request->icon,
            'color' => $request->color,
            'features' => $request->features ?? [],
        ]);

        return redirect()->route('admin.investment-plans.index')
                        ->with('message', 'Investment plan updated successfully!');
    }

    /**
     * Remove the specified investment plan
     */
    public function destroy($id)
    {
        $plan = InvestmentPlan::findOrFail($id);
        
        // Check if there are active investments
        if ($plan->activeInvestments()->count() > 0) {
            return back()->with('message', 'Cannot delete plan with active investments!');
        }

        $plan->delete();

        return redirect()->route('admin.investment-plans.index')
                        ->with('message', 'Investment plan deleted successfully!');
    }

    /**
     * View all investments for a plan
     */
    public function viewInvestments($id)
    {
        $plan = InvestmentPlan::findOrFail($id);
        $investments = Investment::where('investment_plan_id', $id)
                                 ->with('user')
                                 ->orderBy('created_at', 'desc')
                                 ->get();
        
        return view('admin.investments.view-investments', compact('plan', 'investments'));
    }

    /**
     * View all investments (all plans)
     */
    public function allInvestments()
    {
        $investments = Investment::with(['user', 'plan'])
                                 ->orderBy('created_at', 'desc')
                                 ->get();
        
        $stats = [
            'total_amount' => Investment::sum('amount'),
            'active_count' => Investment::where('status', 'active')->count(),
            'completed_count' => Investment::where('status', 'completed')->count(),
            'total_returns' => Investment::where('status', 'completed')->sum('expected_return'),
        ];
        
        return view('admin.investments.all-investments', compact('investments', 'stats'));
    }

    /**
     * Show form to manually add investment history
     */
    public function addHistoryForm()
    {
        $users = \App\Models\User::orderBy('name', 'asc')->get();
        $plans = InvestmentPlan::orderBy('name', 'asc')->get();
        
        return view('admin.investments.add-history', compact('users', 'plans'));
    }

    /**
     * Store manually added investment history
     */
    public function storeHistory(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:users,id',
            'investment_plan_id' => 'required|exists:investment_plans,id',
            'amount' => 'required|numeric|min:0',
            'return_amount' => 'required|numeric|min:0',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'status' => 'required|in:active,completed,cancelled',
            'credit_account' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $user = \App\Models\User::findOrFail($request->user_id);
        $plan = InvestmentPlan::findOrFail($request->investment_plan_id);

        \DB::beginTransaction();
        try {
            // Calculate expected return based on plan
            $calculatedReturn = $plan->calculateReturn($request->amount);
            $totalReturn = $request->amount + $request->return_amount;

            // Create investment record
            $investment = Investment::create([
                'user_id' => $request->user_id,
                'investment_plan_id' => $request->investment_plan_id,
                'amount' => $request->amount,
                'expected_return' => $request->return_amount,
                'total_return' => $totalReturn,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'status' => $request->status,
                'auto_reinvest' => false,
            ]);

            // Credit user account if requested and status is completed
            if ($request->credit_account && $request->status == 'completed') {
                $user->account_bal += $totalReturn;
                $user->save();
            }

            \DB::commit();

            return redirect()->route('admin.investments.all')
                           ->with('message', 'Investment history added successfully!' . 
                                  ($request->credit_account ? ' User account credited with $' . number_format($totalReturn, 2) : ''));
        } catch (\Exception $e) {
            \DB::rollBack();
            return back()->with('message', 'An error occurred while adding investment history. Please try again.');
        }
    }
}
