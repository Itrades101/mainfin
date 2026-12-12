<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class InvestmentPlanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $plans = [
            [
                'name' => 'Starter Savings',
                'description' => 'Perfect for beginners looking to start their investment journey with minimal risk and guaranteed returns.',
                'min_amount' => 100,
                'max_amount' => 5000,
                'interest_rate' => 5.5,
                'interest_type' => 'percentage',
                'duration_days' => 30,
                'status' => 'active',
                'features' => json_encode([
                    'Low Risk Investment',
                    'Daily Interest Calculation',
                    'Early Withdrawal Allowed',
                    '24/7 Customer Support'
                ]),
                'icon' => 'fas fa-seedling',
                'color' => 'success',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Silver Plan',
                'description' => 'Moderate returns with balanced risk. Ideal for building wealth steadily over a quarter.',
                'min_amount' => 1000,
                'max_amount' => 10000,
                'interest_rate' => 8.5,
                'interest_type' => 'percentage',
                'duration_days' => 90,
                'status' => 'active',
                'features' => json_encode([
                    'Moderate Risk',
                    'Quarterly Returns',
                    'Portfolio Diversification',
                    'Compound Interest Option'
                ]),
                'icon' => 'fas fa-medal',
                'color' => 'secondary',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Gold Plan',
                'description' => 'Premium investment option offering excellent returns for serious investors over 6 months.',
                'min_amount' => 5000,
                'max_amount' => 50000,
                'interest_rate' => 12.0,
                'interest_type' => 'percentage',
                'duration_days' => 180,
                'status' => 'active',
                'features' => json_encode([
                    'High Returns',
                    'Priority Customer Service',
                    'Investment Insurance',
                    'Auto-Reinvestment Option',
                    'Monthly Statements'
                ]),
                'icon' => 'fas fa-crown',
                'color' => 'warning',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Platinum Elite',
                'description' => 'Exclusive annual plan with maximum returns for high-net-worth individuals.',
                'min_amount' => 10000,
                'max_amount' => 100000,
                'interest_rate' => 18.0,
                'interest_type' => 'percentage',
                'duration_days' => 365,
                'status' => 'active',
                'features' => json_encode([
                    'Maximum Returns',
                    'VIP Support Team',
                    'Dedicated Account Manager',
                    'Full Investment Insurance',
                    'Flexible Withdrawal Terms',
                    'Bonus Interest Rate'
                ]),
                'icon' => 'fas fa-gem',
                'color' => 'primary',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Quick Returns',
                'description' => 'Fast-track investment with returns in just 14 days. Perfect for short-term goals.',
                'min_amount' => 500,
                'max_amount' => 3000,
                'interest_rate' => 3.0,
                'interest_type' => 'percentage',
                'duration_days' => 14,
                'status' => 'active',
                'features' => json_encode([
                    'Fastest ROI',
                    'Low Entry Amount',
                    'No Lock-in Period',
                    'Instant Notifications'
                ]),
                'icon' => 'fas fa-bolt',
                'color' => 'danger',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Fixed Income Builder',
                'description' => 'Guaranteed fixed returns regardless of market conditions. Secure and predictable income.',
                'min_amount' => 2000,
                'max_amount' => 20000,
                'interest_rate' => 500,
                'interest_type' => 'fixed',
                'duration_days' => 60,
                'status' => 'active',
                'features' => json_encode([
                    'Fixed Amount Returns',
                    'Market Independent',
                    'Guaranteed Payout',
                    'Risk-Free Investment'
                ]),
                'icon' => 'fas fa-shield-alt',
                'color' => 'info',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Business Growth Fund',
                'description' => 'Tailored for business owners looking to grow capital over 6 months with competitive rates.',
                'min_amount' => 10000,
                'max_amount' => 250000,
                'interest_rate' => 15.0,
                'interest_type' => 'percentage',
                'duration_days' => 180,
                'status' => 'active',
                'features' => json_encode([
                    'Business-Focused',
                    'High Capital Returns',
                    'Tax Benefits',
                    'Quarterly Reports',
                    'Business Advisory Support'
                ]),
                'icon' => 'fas fa-briefcase',
                'color' => 'dark',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Retirement Wealth Builder',
                'description' => 'Long-term wealth accumulation plan designed for retirement planning with maximum growth potential.',
                'min_amount' => 15000,
                'max_amount' => 500000,
                'interest_rate' => 22.0,
                'interest_type' => 'percentage',
                'duration_days' => 730,
                'status' => 'active',
                'features' => json_encode([
                    'Long-Term Growth',
                    'Retirement Focused',
                    'Highest Interest Rate',
                    'Compound Returns',
                    'Estate Planning Support',
                    'Life Insurance Option'
                ]),
                'icon' => 'fas fa-piggy-bank',
                'color' => 'success',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Education Fund',
                'description' => 'Invest in your children\'s future with this education-focused plan offering steady growth.',
                'min_amount' => 3000,
                'max_amount' => 50000,
                'interest_rate' => 10.0,
                'interest_type' => 'percentage',
                'duration_days' => 365,
                'status' => 'active',
                'features' => json_encode([
                    'Education Focused',
                    'Steady Annual Growth',
                    'Multiple Beneficiaries',
                    'Tax Advantages',
                    'Flexible Contributions'
                ]),
                'icon' => 'fas fa-graduation-cap',
                'color' => 'primary',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Premium Flex Plan',
                'description' => 'Flexible investment with the freedom to adjust terms and excellent mid-term returns.',
                'min_amount' => 5000,
                'max_amount' => 75000,
                'interest_rate' => 14.0,
                'interest_type' => 'percentage',
                'duration_days' => 270,
                'status' => 'active',
                'features' => json_encode([
                    'Flexible Terms',
                    'Adjustable Investment Amount',
                    'Premium Returns',
                    'Top-Up Facility',
                    'Partial Withdrawals',
                    'Personalized Support'
                ]),
                'icon' => 'fas fa-sliders-h',
                'color' => 'info',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ];

        DB::table('investment_plans')->insert($plans);

        $this->command->info('10 Investment Plans created successfully!');
    }
}
