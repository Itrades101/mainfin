<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Investment;
use App\Models\User;
use App\Models\Notification;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ProcessMaturedInvestments extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'investments:process-matured';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Process matured investments and credit returns to user accounts';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info('Starting to process matured investments...');

        // Get all matured investments that haven't been paid
        $maturedInvestments = Investment::with(['user', 'plan'])
                                       ->where('status', 'active')
                                       ->where('end_date', '<=', Carbon::now())
                                       ->whereNull('paid_at')
                                       ->get();

        if ($maturedInvestments->isEmpty()) {
            $this->info('No matured investments to process.');
            return 0;
        }

        $this->info('Found ' . $maturedInvestments->count() . ' matured investments to process.');

        $successCount = 0;
        $failCount = 0;

        foreach ($maturedInvestments as $investment) {
            DB::beginTransaction();
            try {
                $user = $investment->user;
                
                // Check if auto-reinvest is enabled
                if ($investment->auto_reinvest) {
                    // Create a new investment with the total return
                    $newInvestment = Investment::create([
                        'user_id' => $user->id,
                        'investment_plan_id' => $investment->investment_plan_id,
                        'amount' => $investment->total_return,
                        'expected_return' => $investment->plan->calculateReturn($investment->total_return),
                        'total_return' => $investment->plan->calculateTotalReturn($investment->total_return),
                        'start_date' => Carbon::now(),
                        'end_date' => Carbon::now()->addDays($investment->plan->duration_days),
                        'status' => 'active',
                        'auto_reinvest' => $investment->auto_reinvest,
                    ]);

                    $this->info("Investment #{$investment->id} auto-reinvested as #{$newInvestment->id}");

                    // Create notification for auto-reinvest
                    Notification::create([
                        'user_id' => $user->id,
                        'title' => 'Investment Auto-Reinvested',
                        'message' => "Your {$investment->plan->name} investment has matured and been automatically reinvested. New investment ID: #{$newInvestment->id}",
                        'type' => 'investment',
                    ]);
                } else {
                    // Credit the total return to user's account
                    $user->account_bal += $investment->total_return;
                    $user->save();

                    $this->info("Credited {$investment->total_return} to user {$user->name} (ID: {$user->id})");

                    // Create notification
                    Notification::create([
                        'user_id' => $user->id,
                        'title' => 'Investment Matured',
                        'message' => "Your {$investment->plan->name} investment has matured. {$investment->total_return} has been credited to your account.",
                        'type' => 'investment',
                    ]);
                }

                // Update investment status
                $investment->status = 'completed';
                $investment->matured_at = Carbon::now();
                $investment->paid_at = Carbon::now();
                $investment->save();

                DB::commit();
                $successCount++;

                $this->info("✓ Successfully processed investment #{$investment->id}");
            } catch (\Exception $e) {
                DB::rollBack();
                $failCount++;
                
                $this->error("✗ Failed to process investment #{$investment->id}: " . $e->getMessage());
                Log::error("Failed to process matured investment #{$investment->id}", [
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ]);
            }
        }

        $this->info("\n=== Processing Complete ===");
        $this->info("Successful: {$successCount}");
        $this->info("Failed: {$failCount}");
        $this->info("Total: " . $maturedInvestments->count());

        return 0;
    }
}
