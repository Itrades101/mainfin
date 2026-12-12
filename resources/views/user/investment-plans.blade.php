@extends('layouts.dash2')
@section('title', $title)
@section('content')

<div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-100 dark:from-slate-900 dark:via-slate-800 dark:to-slate-900 p-4 lg:p-6">
    <div class="max-w-8xl mx-auto">
        <!-- Mobile Header -->
        <div class="lg:hidden mb-2">
            @include('partials._mobile_header', [
                'title' => 'Investment Plans',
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
                            <i class="fas fa-chart-line text-white text-lg"></i>
                        </div>
                        <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Investment Plans</h1>
                    </div>
                    <p class="text-gray-600 dark:text-gray-400 ml-13">Grow your wealth with our secure investment options</p>
                </div>
                <a href="{{ route('my-investments') }}" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-primary-500 to-primary-600 text-white rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:scale-105">
                    <i class="fas fa-briefcase mr-2"></i> My Investments
                </a>
            </div>
        </div>

        <!-- Alerts -->
        <div class="mb-4">
            <x-danger-alert />
            <x-success-alert />
        </div>

        <!-- Stats Overview -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            <div class="bg-white/95 dark:bg-gray-800/95 backdrop-blur-xl rounded-2xl shadow-lg border border-white/20 dark:border-gray-700/50 p-6">
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 rounded-xl bg-gradient-to-r from-blue-500 to-blue-600 flex items-center justify-center">
                        <i class="fas fa-chart-line text-white text-xl"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Available Plans</p>
                        <h3 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $plans->count() }}</h3>
                    </div>
                </div>
            </div>

            <div class="bg-white/95 dark:bg-gray-800/95 backdrop-blur-xl rounded-2xl shadow-lg border border-white/20 dark:border-gray-700/50 p-6">
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 rounded-xl bg-gradient-to-r from-green-500 to-green-600 flex items-center justify-center">
                        <i class="fas fa-wallet text-white text-xl"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Account Balance</p>
                        <h3 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $settings->currency }}{{ number_format(Auth::user()->account_bal, 2) }}</h3>
                    </div>
                </div>
            </div>

            <div class="bg-white/95 dark:bg-gray-800/95 backdrop-blur-xl rounded-2xl shadow-lg border border-white/20 dark:border-gray-700/50 p-6">
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 rounded-xl bg-gradient-to-r from-purple-500 to-purple-600 flex items-center justify-center">
                        <i class="fas fa-briefcase text-white text-xl"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600 dark:text-gray-400">My Active Investments</p>
                        <h3 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $myInvestments }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- Investment Plans Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($plans as $plan)
                <div class="bg-white/95 dark:bg-gray-800/95 backdrop-blur-xl rounded-2xl shadow-xl border border-white/20 dark:border-gray-700/50 overflow-hidden transform transition-all duration-300 hover:scale-105 hover:shadow-2xl">
                    <!-- Plan Header -->
                    <div class="relative bg-gradient-to-br from-{{ $plan->color }}-500 via-{{ $plan->color }}-600 to-{{ $plan->color }}-700 p-6">
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-14 h-14 rounded-xl bg-white/20 backdrop-blur-sm flex items-center justify-center">
                                <i class="fas {{ $plan->icon }} text-white text-2xl"></i>
                            </div>
                            <span class="px-3 py-1 bg-white/20 backdrop-blur-sm rounded-full text-white text-sm font-semibold">
                                {{ $plan->duration_days }} Days
                            </span>
                        </div>
                        <h3 class="text-2xl font-bold text-white mb-2">{{ $plan->name }}</h3>
                        <p class="text-white/80 text-sm">{{ $plan->description }}</p>
                        
                        <!-- Background Pattern -->
                        <div class="absolute inset-0 opacity-10">
                            <div class="absolute top-0 right-0 w-24 h-24 rounded-full bg-white transform translate-x-12 -translate-y-12"></div>
                            <div class="absolute bottom-0 left-0 w-16 h-16 rounded-full bg-white transform -translate-x-8 translate-y-8"></div>
                        </div>
                    </div>

                    <!-- Plan Details -->
                    <div class="p-6 space-y-4">
                        <!-- Interest Rate -->
                        <div class="text-center py-4 bg-gradient-to-br from-gray-50/80 to-white/80 dark:from-gray-700/50 dark:to-gray-800/50 backdrop-blur-sm rounded-xl border border-gray-200/50 dark:border-gray-600/50">
                            <p class="text-sm text-gray-600 dark:text-gray-400 mb-1">Return Rate</p>
                            <h4 class="text-3xl font-bold text-{{ $plan->color }}-600 dark:text-{{ $plan->color }}-400">
                                @if($plan->interest_type == 'percentage')
                                    {{ $plan->interest_rate }}%
                                @else
                                    {{ $settings->currency }}{{ number_format($plan->interest_rate, 2) }}
                                @endif
                            </h4>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                {{ $plan->interest_type == 'percentage' ? 'Percentage Return' : 'Fixed Return' }}
                            </p>
                        </div>

                        <!-- Amount Range -->
                        <div class="flex items-center justify-between py-3 border-b border-gray-200 dark:border-gray-700">
                            <span class="text-sm text-gray-600 dark:text-gray-400">
                                <i class="fas fa-coins mr-2 text-{{ $plan->color }}-500"></i>Min Amount
                            </span>
                            <span class="font-semibold text-gray-900 dark:text-white">
                                {{ $settings->currency }}{{ number_format($plan->min_amount, 2) }}
                            </span>
                        </div>

                        <div class="flex items-center justify-between py-3 border-b border-gray-200 dark:border-gray-700">
                            <span class="text-sm text-gray-600 dark:text-gray-400">
                                <i class="fas fa-coins mr-2 text-{{ $plan->color }}-500"></i>Max Amount
                            </span>
                            <span class="font-semibold text-gray-900 dark:text-white">
                                {{ $settings->currency }}{{ number_format($plan->max_amount, 2) }}
                            </span>
                        </div>

                        <!-- Features -->
                        @if($plan->features && count($plan->features) > 0)
                            <div class="space-y-2">
                                <p class="text-sm font-semibold text-gray-700 dark:text-gray-300">Features:</p>
                                @foreach($plan->features as $feature)
                                    <div class="flex items-start space-x-2">
                                        <i class="fas fa-check-circle text-{{ $plan->color }}-500 mt-1"></i>
                                        <span class="text-sm text-gray-600 dark:text-gray-400">{{ $feature }}</span>
                                    </div>
                                @endforeach
                            </div>
                        @endif

                        <!-- Invest Button -->
                        <a href="{{ route('invest', $plan->id) }}" 
                           class="w-full inline-flex items-center justify-center px-6 py-3 bg-gradient-to-r from-{{ $plan->color }}-500 to-{{ $plan->color }}-600 text-white rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:scale-105 font-semibold">
                            <i class="fas fa-arrow-right mr-2"></i> Invest Now
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-full">
                    <div class="bg-white/95 dark:bg-gray-800/95 backdrop-blur-xl rounded-2xl shadow-lg border border-white/20 dark:border-gray-700/50 p-12 text-center">
                        <i class="fas fa-chart-line text-gray-400 text-6xl mb-4"></i>
                        <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">No Investment Plans Available</h3>
                        <p class="text-gray-600 dark:text-gray-400">Check back later for new investment opportunities.</p>
                    </div>
                </div>
            @endforelse
        </div>

        <!-- Info Section -->
        <div class="mt-8 bg-white/95 dark:bg-gray-800/95 backdrop-blur-xl rounded-2xl shadow-lg border border-white/20 dark:border-gray-700/50 p-6">
            <div class="flex items-start space-x-4">
                <div class="w-12 h-12 rounded-xl bg-gradient-to-r from-blue-500 to-blue-600 flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-info-circle text-white text-xl"></i>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">Investment Information</h3>
                    <ul class="space-y-2 text-sm text-gray-600 dark:text-gray-400">
                        <li class="flex items-start space-x-2">
                            <i class="fas fa-check text-green-500 mt-1"></i>
                            <span>All investments are secured and protected</span>
                        </li>
                        <li class="flex items-start space-x-2">
                            <i class="fas fa-check text-green-500 mt-1"></i>
                            <span>Returns are automatically credited to your account on maturity</span>
                        </li>
                        <li class="flex items-start space-x-2">
                            <i class="fas fa-check text-green-500 mt-1"></i>
                            <span>You can track your investments in real-time</span>
                        </li>
                        <li class="flex items-start space-x-2">
                            <i class="fas fa-check text-green-500 mt-1"></i>
                            <span>Customer support available 24/7 for any questions</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
