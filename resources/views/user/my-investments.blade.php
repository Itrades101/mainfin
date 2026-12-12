@extends('layouts.dash2')
@section('title', $title)
@section('content')

<div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-100 dark:from-slate-900 dark:via-slate-800 dark:to-slate-900 p-4 lg:p-6">
    <div class="max-w-8xl mx-auto">
        <!-- Mobile Header -->
        <div class="lg:hidden mb-2">
            @include('partials._mobile_header', [
                'title' => 'My Investments',
                'showBackButton' => true,
                'backUrl' => route('dashboard'),
                'showNotifications' => true,
                'showDarkMode' => true,
                'financeUser' => Auth::user()
            ])
        </div>

        <!-- Desktop Header -->
        <div class="hidden lg:block mb-4">
            <div class="flex items-center justify-between">
                <div>
                    <div class="flex items-center space-x-3 mb-2">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-r from-primary-500 to-primary-600 flex items-center justify-center">
                            <i class="fas fa-briefcase text-white text-lg"></i>
                        </div>
                        <h1 class="text-3xl font-bold text-gray-900 dark:text-white">My Investments</h1>
                    </div>
                    <p class="text-gray-600 dark:text-gray-400 ml-13">Track and manage your investment portfolio</p>
                </div>
                <a href="{{ route('investment-plans') }}" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-primary-500 to-primary-600 text-white rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:scale-105">
                    <i class="fas fa-plus mr-2"></i> New Investment
                </a>
            </div>
        </div>

        <!-- Alerts -->
        <div class="mb-4">
            <x-danger-alert />
            <x-success-alert />
        </div>

        <!-- Stats Overview -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
            <div class="bg-white/95 dark:bg-gray-800/95 backdrop-blur-xl rounded-2xl shadow-lg border border-white/20 dark:border-gray-700/50 p-6">
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 rounded-xl bg-gradient-to-r from-blue-500 to-blue-600 flex items-center justify-center">
                        <i class="fas fa-dollar-sign text-white text-xl"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Total Invested</p>
                        <h3 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $settings->currency }}{{ number_format($stats['total_invested'], 2) }}</h3>
                    </div>
                </div>
            </div>

            <div class="bg-white/95 dark:bg-gray-800/95 backdrop-blur-xl rounded-2xl shadow-lg border border-white/20 dark:border-gray-700/50 p-6">
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 rounded-xl bg-gradient-to-r from-yellow-500 to-yellow-600 flex items-center justify-center">
                        <i class="fas fa-hourglass-half text-white text-xl"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Active</p>
                        <h3 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $stats['active_investments'] }}</h3>
                    </div>
                </div>
            </div>

            <div class="bg-white/95 dark:bg-gray-800/95 backdrop-blur-xl rounded-2xl shadow-lg border border-white/20 dark:border-gray-700/50 p-6">
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 rounded-xl bg-gradient-to-r from-green-500 to-green-600 flex items-center justify-center">
                        <i class="fas fa-check-circle text-white text-xl"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Completed</p>
                        <h3 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $stats['completed_investments'] }}</h3>
                    </div>
                </div>
            </div>

            <div class="bg-white/95 dark:bg-gray-800/95 backdrop-blur-xl rounded-2xl shadow-lg border border-white/20 dark:border-gray-700/50 p-6">
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 rounded-xl bg-gradient-to-r from-purple-500 to-purple-600 flex items-center justify-center">
                        <i class="fas fa-chart-line text-white text-xl"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Total Returns</p>
                        <h3 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $settings->currency }}{{ number_format($stats['total_returns'], 2) }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- Investments List -->
        <div class="space-y-4">
            @forelse($investments as $investment)
                <div class="bg-white/95 dark:bg-gray-800/95 backdrop-blur-xl rounded-2xl shadow-lg border border-white/20 dark:border-gray-700/50 overflow-hidden">
                    <div class="p-6">
                        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between space-y-4 lg:space-y-0">
                            <!-- Investment Info -->
                            <div class="flex items-start space-x-4">
                                <div class="w-12 h-12 rounded-xl bg-gradient-to-r from-{{ $investment->plan->color }}-500 to-{{ $investment->plan->color }}-600 flex items-center justify-center flex-shrink-0">
                                    <i class="fas {{ $investment->plan->icon }} text-white text-xl"></i>
                                </div>
                                <div>
                                    <h3 class="text-lg font-bold text-gray-900 dark:text-white">{{ $investment->plan->name }}</h3>
                                    <p class="text-sm text-gray-600 dark:text-gray-400">Started on {{ $investment->start_date->format('M d, Y') }}</p>
                                    <div class="flex items-center space-x-4 mt-2">
                                        <span class="text-sm text-gray-600 dark:text-gray-400">
                                            <i class="fas fa-calendar-alt mr-1 text-{{ $investment->plan->color }}-500"></i>
                                            Matures: {{ $investment->end_date->format('M d, Y') }}
                                        </span>
                                        @if($investment->status == 'active')
                                            <span class="px-3 py-1 bg-yellow-100 dark:bg-yellow-900/30 text-yellow-800 dark:text-yellow-300 rounded-full text-xs font-semibold">
                                                Active
                                            </span>
                                        @elseif($investment->status == 'completed')
                                            <span class="px-3 py-1 bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-300 rounded-full text-xs font-semibold">
                                                Completed
                                            </span>
                                        @else
                                            <span class="px-3 py-1 bg-gray-100 dark:bg-gray-900/30 text-gray-800 dark:text-gray-300 rounded-full text-xs font-semibold">
                                                {{ ucfirst($investment->status) }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <!-- Investment Stats -->
                            <div class="grid grid-cols-3 gap-4 lg:gap-6">
                                <div class="text-center">
                                    <p class="text-xs text-gray-600 dark:text-gray-400 mb-1">Invested</p>
                                    <p class="text-lg font-bold text-gray-900 dark:text-white">{{ $settings->currency }}{{ number_format($investment->amount, 2) }}</p>
                                </div>
                                <div class="text-center">
                                    <p class="text-xs text-gray-600 dark:text-gray-400 mb-1">Return</p>
                                    <p class="text-lg font-bold text-{{ $investment->plan->color }}-600 dark:text-{{ $investment->plan->color }}-400">{{ $settings->currency }}{{ number_format($investment->expected_return, 2) }}</p>
                                </div>
                                <div class="text-center">
                                    <p class="text-xs text-gray-600 dark:text-gray-400 mb-1">Total</p>
                                    <p class="text-lg font-bold text-gray-900 dark:text-white">{{ $settings->currency }}{{ number_format($investment->total_return, 2) }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Progress Bar (for active investments) -->
                        @if($investment->status == 'active')
                            <div class="mt-4">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-sm text-gray-600 dark:text-gray-400">Investment Progress</span>
                                    <span class="text-sm font-semibold text-{{ $investment->plan->color }}-600 dark:text-{{ $investment->plan->color }}-400">
                                        {{ $investment->daysRemaining() }} days remaining
                                    </span>
                                </div>
                                <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-3 overflow-hidden">
                                    <div class="bg-gradient-to-r from-{{ $investment->plan->color }}-500 to-{{ $investment->plan->color }}-600 h-3 rounded-full transition-all duration-500" 
                                         style="width: {{ $investment->progressPercentage() }}%"></div>
                                </div>
                                <div class="flex items-center justify-between mt-1">
                                    <span class="text-xs text-gray-500 dark:text-gray-400">{{ round($investment->progressPercentage()) }}% Complete</span>
                                    @if($investment->auto_reinvest)
                                        <span class="text-xs text-{{ $investment->plan->color }}-600 dark:text-{{ $investment->plan->color }}-400 flex items-center">
                                            <i class="fas fa-sync-alt mr-1"></i> Auto-reinvest enabled
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if($investment->status == 'completed')
                            <div class="mt-4 p-3 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-700 rounded-xl">
                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-green-800 dark:text-green-300">
                                        <i class="fas fa-check-circle mr-2"></i>
                                        Investment matured on {{ $investment->matured_at->format('M d, Y') }}
                                    </span>
                                    @if($investment->paid_at)
                                        <span class="text-xs text-green-600 dark:text-green-400">
                                            Paid: {{ $investment->paid_at->format('M d, Y') }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <div class="bg-white/95 dark:bg-gray-800/95 backdrop-blur-xl rounded-2xl shadow-lg border border-white/20 dark:border-gray-700/50 p-12 text-center">
                    <i class="fas fa-briefcase text-gray-400 text-6xl mb-4"></i>
                    <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">No Investments Yet</h3>
                    <p class="text-gray-600 dark:text-gray-400 mb-6">Start investing today to grow your wealth</p>
                    <a href="{{ route('investment-plans') }}" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-primary-500 to-primary-600 text-white rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:scale-105">
                        <i class="fas fa-plus mr-2"></i> Browse Investment Plans
                    </a>
                </div>
            @endforelse
        </div>

        <!-- Info Section -->
        <div class="mt-8 bg-white/95 dark:bg-gray-800/95 backdrop-blur-xl rounded-2xl shadow-lg border border-white/20 dark:border-gray-700/50 p-6">
            <div class="flex items-start space-x-4">
                <div class="w-12 h-12 rounded-xl bg-gradient-to-r from-blue-500 to-blue-600 flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-question-circle text-white text-xl"></i>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">Investment FAQs</h3>
                    <ul class="space-y-2 text-sm text-gray-600 dark:text-gray-400">
                        <li class="flex items-start space-x-2">
                            <i class="fas fa-arrow-right text-primary-500 mt-1"></i>
                            <span><strong>When do I get my returns?</strong> Returns are automatically credited to your account when the investment matures.</span>
                        </li>
                        <li class="flex items-start space-x-2">
                            <i class="fas fa-arrow-right text-primary-500 mt-1"></i>
                            <span><strong>Can I withdraw early?</strong> Early withdrawals may incur penalties. Contact support for details.</span>
                        </li>
                        <li class="flex items-start space-x-2">
                            <i class="fas fa-arrow-right text-primary-500 mt-1"></i>
                            <span><strong>What is auto-reinvest?</strong> Your returns will be automatically reinvested in the same plan at maturity.</span>
                        </li>
                        <li class="flex items-start space-x-2">
                            <i class="fas fa-arrow-right text-primary-500 mt-1"></i>
                            <span><strong>How secure are my investments?</strong> All investments are protected with bank-level security and insurance.</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
