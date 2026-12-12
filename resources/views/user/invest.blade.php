@extends('layouts.dash2')
@section('title', $title)
@section('content')

<div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-100 dark:from-slate-900 dark:via-slate-800 dark:to-slate-900 p-4 lg:p-6">
    <div class="max-w-4xl mx-auto">
        <!-- Mobile Header -->
        <div class="lg:hidden mb-2">
            @include('partials._mobile_header', [
                'title' => 'Invest',
                'showBackButton' => true,
                'backUrl' => route('investment-plans'),
                'showNotifications' => true,
                'showDarkMode' => true,
                'financeUser' => Auth::user()
            ])
        </div>

        <!-- Desktop Header -->
        <div class="hidden lg:block mb-4">
            <div class="flex items-center space-x-3 mb-2">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-r from-{{ $plan->color }}-500 to-{{ $plan->color }}-600 flex items-center justify-center">
                    <i class="fas {{ $plan->icon }} text-white text-lg"></i>
                </div>
                <h1 class="text-3xl font-bold text-gray-900 dark:text-white">{{ $plan->name }}</h1>
            </div>
            <p class="text-gray-600 dark:text-gray-400 ml-13">Complete your investment in a few simple steps</p>
        </div>

        <div x-data="{
            amount: '',
            pin: '',
            autoReinvest: false,
            showPreview: false,
            isSubmitting: false,

            calculateReturn() {
                if (!this.amount || this.amount <= 0) return 0;
                @if($plan->interest_type == 'percentage')
                    return (parseFloat(this.amount) * {{ $plan->interest_rate }}) / 100;
                @else
                    return {{ $plan->interest_rate }};
                @endif
            },

            calculateTotal() {
                return parseFloat(this.amount || 0) + this.calculateReturn();
            },

            validateAmount() {
                const minAmount = {{ $plan->min_amount }};
                const maxAmount = {{ $plan->max_amount }};
                const balance = {{ Auth::user()->account_bal }};

                if (this.amount > balance) {
                    this.amount = balance;
                }

                if (this.amount < minAmount) {
                    return false;
                }

                if (this.amount > maxAmount) {
                    return false;
                }

                return true;
            }
        }">

            <!-- Alerts -->
            <div class="mb-4">
                <x-danger-alert />
                <x-success-alert />
            </div>

            <!-- Plan Details Card -->
            <div class="bg-white/95 dark:bg-gray-800/95 backdrop-blur-xl rounded-2xl shadow-xl border border-white/20 dark:border-gray-700/50 overflow-hidden mb-6">
                <div class="relative bg-gradient-to-br from-{{ $plan->color }}-500 via-{{ $plan->color }}-600 to-{{ $plan->color }}-700 p-6">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="text-center">
                            <p class="text-white/80 text-sm mb-1">Return Rate</p>
                            <h3 class="text-2xl font-bold text-white">
                                @if($plan->interest_type == 'percentage')
                                    {{ $plan->interest_rate }}%
                                @else
                                    {{ $settings->currency }}{{ number_format($plan->interest_rate, 2) }}
                                @endif
                            </h3>
                        </div>
                        <div class="text-center">
                            <p class="text-white/80 text-sm mb-1">Duration</p>
                            <h3 class="text-2xl font-bold text-white">{{ $plan->duration_days }} Days</h3>
                        </div>
                        <div class="text-center">
                            <p class="text-white/80 text-sm mb-1">Investment Range</p>
                            <h3 class="text-lg font-bold text-white">
                                {{ $settings->currency }}{{ number_format($plan->min_amount, 0) }} - 
                                {{ $settings->currency }}{{ number_format($plan->max_amount, 0) }}
                            </h3>
                        </div>
                    </div>

                    <!-- Background Pattern -->
                    <div class="absolute inset-0 opacity-10">
                        <div class="absolute top-0 right-0 w-32 h-32 rounded-full bg-white transform translate-x-16 -translate-y-16"></div>
                        <div class="absolute bottom-0 left-0 w-24 h-24 rounded-full bg-white transform -translate-x-12 translate-y-12"></div>
                    </div>
                </div>
            </div>

            <!-- Investment Form -->
            <div class="bg-white/95 dark:bg-gray-800/95 backdrop-blur-xl rounded-2xl shadow-xl border border-white/20 dark:border-gray-700/50 overflow-hidden">
                <div class="p-6 lg:p-8">
                    <form @submit.prevent="showPreview = true" id="investmentForm">
                        @csrf

                        <!-- Account Balance Display -->
                        <div class="space-y-4 mb-6">
                            <div class="flex items-center space-x-2 mb-1">
                                <i class="fas fa-wallet text-{{ $plan->color }}-500"></i>
                                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Available Balance</h3>
                            </div>

                            <div class="bg-gradient-to-br from-gray-50/80 to-white/80 dark:from-gray-800/50 dark:to-gray-900/50 backdrop-blur-sm rounded-xl border border-gray-200/50 dark:border-gray-700/50 p-4">
                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-gray-600 dark:text-gray-400">Account Balance</span>
                                    <span class="text-2xl font-bold text-{{ $plan->color }}-600 dark:text-{{ $plan->color }}-400">
                                        {{ $settings->currency }}{{ number_format(Auth::user()->account_bal, 2) }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Amount Input -->
                        <div class="space-y-4 mb-6">
                            <div class="flex items-center space-x-2 mb-1">
                                <i class="fas fa-coins text-{{ $plan->color }}-500"></i>
                                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Investment Amount</h3>
                            </div>

                            <div class="bg-gradient-to-br from-gray-50/80 to-white/80 dark:from-gray-800/50 dark:to-gray-900/50 backdrop-blur-sm rounded-xl border border-gray-200/50 dark:border-gray-700/50 p-4">
                                <div class="relative">
                                    <span class="absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-500 dark:text-gray-400 text-lg font-semibold">
                                        {{ $settings->currency }}
                                    </span>
                                    <input 
                                        type="number" 
                                        name="amount"
                                        x-model="amount"
                                        step="0.01"
                                        min="{{ $plan->min_amount }}"
                                        max="{{ min($plan->max_amount, Auth::user()->account_bal) }}"
                                        placeholder="Enter amount"
                                        class="w-full pl-12 pr-4 py-3 bg-white dark:bg-gray-900 border border-gray-300 dark:border-gray-600 rounded-xl text-gray-900 dark:text-white text-xl font-semibold focus:ring-2 focus:ring-{{ $plan->color }}-500 focus:border-transparent transition-all duration-200"
                                        required
                                    >
                                </div>

                                <div class="mt-4 flex flex-wrap gap-2">
                                    <button type="button" @click="amount = {{ $plan->min_amount }}" class="px-4 py-2 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg text-sm hover:bg-{{ $plan->color }}-500 hover:text-white transition-all duration-200">
                                        Min: {{ $settings->currency }}{{ number_format($plan->min_amount, 0) }}
                                    </button>
                                    <button type="button" @click="amount = {{ min($plan->max_amount, Auth::user()->account_bal) / 4 }}" class="px-4 py-2 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg text-sm hover:bg-{{ $plan->color }}-500 hover:text-white transition-all duration-200">
                                        25%
                                    </button>
                                    <button type="button" @click="amount = {{ min($plan->max_amount, Auth::user()->account_bal) / 2 }}" class="px-4 py-2 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg text-sm hover:bg-{{ $plan->color }}-500 hover:text-white transition-all duration-200">
                                        50%
                                    </button>
                                    <button type="button" @click="amount = {{ min($plan->max_amount, Auth::user()->account_bal) }}" class="px-4 py-2 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg text-sm hover:bg-{{ $plan->color }}-500 hover:text-white transition-all duration-200">
                                        Max: {{ $settings->currency }}{{ number_format(min($plan->max_amount, Auth::user()->account_bal), 0) }}
                                    </button>
                                </div>

                                <p class="mt-3 text-xs text-gray-500 dark:text-gray-400">
                                    <i class="fas fa-info-circle mr-1"></i>
                                    Enter an amount between {{ $settings->currency }}{{ number_format($plan->min_amount, 2) }} and 
                                    {{ $settings->currency }}{{ number_format(min($plan->max_amount, Auth::user()->account_bal), 2) }}
                                </p>
                            </div>
                        </div>

                        <!-- Investment Summary -->
                        <div x-show="amount > 0" class="bg-gradient-to-br from-{{ $plan->color }}-50/80 to-blue-50/80 dark:from-{{ $plan->color }}-900/30 dark:to-slate-800/60 backdrop-blur-sm rounded-xl border border-{{ $plan->color }}-200/50 dark:border-{{ $plan->color }}-700/50 p-6 mb-6">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4 flex items-center">
                                <i class="fas fa-calculator text-{{ $plan->color }}-500 mr-2"></i>
                                Investment Summary
                            </h3>

                            <div class="space-y-3">
                                <div class="flex items-center justify-between py-2 border-b border-{{ $plan->color }}-200 dark:border-{{ $plan->color }}-700">
                                    <span class="text-gray-600 dark:text-white">Investment Amount</span>
                                    <span class="font-semibold text-gray-900 dark:text-white">
                                        {{ $settings->currency }}<span x-text="parseFloat(amount || 0).toFixed(2)"></span>
                                    </span>
                                </div>

                                <div class="flex items-center justify-between py-2 border-b border-{{ $plan->color }}-200 dark:border-{{ $plan->color }}-700">
                                    <span class="text-gray-600 dark:text-white">Expected Return</span>
                                    <span class="font-semibold text-{{ $plan->color }}-600 dark:text-{{ $plan->color }}-400">
                                        {{ $settings->currency }}<span x-text="calculateReturn().toFixed(2)"></span>
                                    </span>
                                </div>

                                <div class="flex items-center justify-between py-2 border-b border-{{ $plan->color }}-200 dark:border-{{ $plan->color }}-700">
                                    <span class="text-gray-600 dark:text-white">Duration</span>
                                    <span class="font-semibold text-gray-900 dark:text-white">{{ $plan->duration_days }} Days</span>
                                </div>

                                <div class="flex items-center justify-between py-2 border-b border-{{ $plan->color }}-200 dark:border-{{ $plan->color }}-700">
                                    <span class="text-gray-600 dark:text-white">Maturity Date</span>
                                    <span class="font-semibold text-gray-900 dark:text-white">
                                        {{ \Carbon\Carbon::now()->addDays($plan->duration_days)->format('M d, Y') }}
                                    </span
                                </div>

                                <div class="flex items-center justify-between py-3 bg-{{ $plan->color }}-100 dark:bg-{{ $plan->color }}-900/50 rounded-lg px-3 mt-3">
                                    <span class="text-lg font-semibold text-gray-900 dark:text-white">Total Return</span>
                                    <span class="text-xl font-bold text-{{ $plan->color }}-600 dark:text-{{ $plan->color }}-400">
                                        {{ $settings->currency }}<span x-text="calculateTotal().toFixed(2)"></span>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Auto Reinvest Option -->
                        <div class="bg-white/80 dark:bg-gray-800/80 backdrop-blur-sm rounded-xl border border-gray-200/50 dark:border-gray-700/50 p-4 mb-6">
                            <label class="flex items-center cursor-pointer">
                                <input 
                                    type="checkbox" 
                                    name="auto_reinvest" 
                                    x-model="autoReinvest"
                                    class="w-5 h-5 text-{{ $plan->color }}-500 border-gray-300 rounded focus:ring-{{ $plan->color }}-500"
                                >
                                <div class="ml-3">
                                    <span class="text-sm font-semibold text-gray-900 dark:text-white">Auto Reinvest</span>
                                    <p class="text-xs text-gray-600 dark:text-gray-400">Automatically reinvest returns into the same plan at maturity</p>
                                </div>
                            </label>
                        </div>

                        <!-- PIN Input -->
                        <div class="space-y-4 mb-6">
                            <div class="flex items-center space-x-2 mb-1">
                                <i class="fas fa-lock text-{{ $plan->color }}-500"></i>
                                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Security PIN</h3>
                            </div>

                            <div class="bg-gradient-to-br from-gray-50/80 to-white/80 dark:from-gray-800/50 dark:to-gray-900/50 backdrop-blur-sm rounded-xl border border-gray-200/50 dark:border-gray-700/50 p-4">
                                <input 
                                    type="password" 
                                    name="pin"
                                    x-model="pin"
                                    placeholder="Enter your 4-digit PIN"
                                    maxlength="4"
                                    pattern="[0-9]{4}"
                                    class="w-full px-4 py-3 bg-white dark:bg-gray-900 border border-gray-300 dark:border-gray-600 rounded-xl text-gray-900 dark:text-white focus:ring-2 focus:ring-{{ $plan->color }}-500 focus:border-transparent transition-all duration-200"
                                    required
                                >
                                <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">
                                    <i class="fas fa-shield-alt mr-1"></i>
                                    Enter your 4-digit security PIN to confirm investment
                                </p>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex flex-col lg:flex-row lg:space-x-3 space-y-2 lg:space-y-0">
                            <button
                                type="submit"
                                :disabled="!amount || !pin || amount < {{ $plan->min_amount }} || amount > {{ min($plan->max_amount, Auth::user()->account_bal) }}"
                                :class="{ 'opacity-60 cursor-not-allowed': !amount || !pin }"
                                class="w-full lg:flex-1 inline-flex items-center justify-center px-6 py-3 bg-gradient-to-r from-{{ $plan->color }}-500 to-{{ $plan->color }}-600 text-white rounded-xl shadow-lg hover:shadow-xl focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-{{ $plan->color }}-500 transition-all duration-300 transform hover:scale-105 font-semibold"
                            >
                                <i class="fas fa-check-circle mr-2"></i> Review Investment
                            </button>
                            <a
                                href="{{ route('investment-plans') }}"
                                class="w-full lg:w-auto inline-flex items-center justify-center px-6 py-3 border border-gray-300 dark:border-gray-600 rounded-xl shadow-sm text-base font-semibold text-gray-700 dark:text-gray-300 bg-white/70 dark:bg-gray-700/70 backdrop-blur-sm hover:bg-gray-50 dark:hover:bg-gray-600/70 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-{{ $plan->color }}-500 transition-all duration-300"
                            >
                                <i class="fas fa-arrow-left mr-2"></i> Back to Plans
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Preview Modal -->
            <div
                x-show="showPreview"
                x-cloak
                class="fixed inset-0 z-50 overflow-y-auto"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
            >
                <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
                    <!-- Background overlay -->
                    <div
                        class="fixed inset-0 transition-opacity bg-gray-900/75 backdrop-blur-sm"
                        aria-hidden="true"
                        @click="showPreview = false"
                    ></div>

                    <!-- Modal panel -->
                    <div
                        class="inline-block w-full max-w-md p-6 my-8 overflow-hidden text-left align-middle transition-all transform bg-white/95 dark:bg-gray-800/95 backdrop-blur-xl rounded-3xl shadow-2xl border border-white/20 dark:border-gray-700/50 sm:align-middle sm:max-w-lg"
                        x-transition:enter="transition ease-out duration-300"
                        x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                        x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                        x-transition:leave="transition ease-in duration-200"
                        x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                        x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                    >
                        <!-- Modal header -->
                        <div class="flex items-center justify-between mb-6 pb-4 border-b border-gray-200 dark:border-gray-600">
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 rounded-xl bg-gradient-to-r from-{{ $plan->color }}-500 to-{{ $plan->color }}-600 flex items-center justify-center">
                                    <i class="fas fa-chart-line text-white"></i>
                                </div>
                                <h3 class="text-xl font-bold text-gray-900 dark:text-white">Confirm Investment</h3>
                            </div>
                            <button
                                type="button"
                                class="text-gray-400 hover:text-gray-500 dark:hover:text-gray-300"
                                @click="showPreview = false"
                            >
                                <i class="fas fa-times text-xl"></i>
                            </button>
                        </div>

                        <!-- Modal content -->
                        <div class="space-y-6">
                            <!-- Investment details -->
                            <div class="bg-gradient-to-br from-gray-50/80 to-white/80 dark:from-gray-700/50 dark:to-gray-800/50 backdrop-blur-sm rounded-2xl p-6 border border-gray-200/50 dark:border-gray-600/50">
                                <h4 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Investment Details</h4>

                                <div class="space-y-3">
                                    <div class="flex justify-between items-center">
                                        <span class="text-gray-600 dark:text-gray-400">Plan</span>
                                        <span class="font-semibold text-gray-900 dark:text-white">{{ $plan->name }}</span>
                                    </div>
                                    <div class="flex justify-between items-center">
                                        <span class="text-gray-600 dark:text-gray-400">Amount</span>
                                        <span class="font-semibold text-gray-900 dark:text-white">
                                            {{ $settings->currency }}<span x-text="parseFloat(amount).toFixed(2)"></span>
                                        </span>
                                    </div>
                                    <div class="flex justify-between items-center">
                                        <span class="text-gray-600 dark:text-gray-400">Expected Return</span>
                                        <span class="font-semibold text-{{ $plan->color }}-600 dark:text-{{ $plan->color }}-400">
                                            {{ $settings->currency }}<span x-text="calculateReturn().toFixed(2)"></span>
                                        </span>
                                    </div>
                                    <div class="flex justify-between items-center">
                                        <span class="text-gray-600 dark:text-gray-400">Duration</span>
                                        <span class="font-semibold text-gray-900 dark:text-white">{{ $plan->duration_days }} Days</span>
                                    </div>
                                    <div class="flex justify-between items-center">
                                        <span class="text-gray-600 dark:text-gray-400">Maturity Date</span>
                                        <span class="font-semibold text-gray-900 dark:text-white">
                                            {{ \Carbon\Carbon::now()->addDays($plan->duration_days)->format('M d, Y') }}
                                        </span>
                                    </div>
                                    <div class="flex justify-between items-center pt-3 border-t border-gray-200 dark:border-gray-600">
                                        <span class="text-lg font-semibold text-gray-900 dark:text-white">Total at Maturity</span>
                                        <span class="text-xl font-bold text-{{ $plan->color }}-600 dark:text-{{ $plan->color }}-400">
                                            {{ $settings->currency }}<span x-text="calculateTotal().toFixed(2)"></span>
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- Security notice -->
                            <div class="flex items-start p-4 bg-blue-50/80 dark:bg-blue-900/20 border-l-4 border-blue-400 dark:border-blue-500 rounded-r-xl backdrop-blur-sm">
                                <i class="fas fa-info-circle text-blue-500 dark:text-blue-400 mt-1 mr-3"></i>
                                <div class="text-sm text-blue-800 dark:text-blue-300">
                                    <p class="font-semibold mb-1">Important Information:</p>
                                    <ul class="list-disc list-inside space-y-1">
                                        <li>Amount will be deducted from your account balance</li>
                                        <li>Returns will be credited automatically at maturity</li>
                                        <li>Investment cannot be withdrawn before maturity</li>
                                    </ul>
                                </div>
                            </div>

                            <!-- Action buttons -->
                            <div class="flex flex-col-reverse sm:flex-row sm:space-x-4">
                                <button
                                    type="button"
                                    @click="showPreview = false"
                                    class="w-full mt-2 sm:mt-0 inline-flex justify-center items-center px-6 py-3 border border-gray-300 dark:border-gray-600 text-base font-semibold rounded-xl shadow-sm text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-{{ $plan->color }}-500 transition-all duration-200"
                                >
                                    <i class="fas fa-times mr-2"></i> Cancel
                                </button>
                                <button
                                    type="button"
                                    @click="isSubmitting = true; document.getElementById('confirmInvestmentForm').submit()"
                                    :disabled="isSubmitting"
                                    class="w-full inline-flex justify-center items-center px-6 py-3 border border-transparent text-base font-semibold rounded-xl shadow-lg text-white bg-gradient-to-r from-{{ $plan->color }}-500 to-{{ $plan->color }}-600 hover:from-{{ $plan->color }}-600 hover:to-{{ $plan->color }}-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-{{ $plan->color }}-500 transition-all duration-200 transform hover:scale-105 active:scale-95"
                                >
                                    <i class="fas fa-check-circle mr-2"></i>
                                    <span x-show="!isSubmitting">Confirm Investment</span>
                                    <span x-show="isSubmitting" class="flex items-center">
                                        <svg class="animate-spin h-5 w-5 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                        </svg>
                                        Processing...
                                    </span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Hidden form for submission -->
            <form id="confirmInvestmentForm" method="POST" action="{{ route('process-investment') }}" style="display: none;">
                @csrf
                <input type="hidden" name="investment_plan_id" value="{{ $plan->id }}">
                <input type="hidden" name="amount" x-model="amount">
                <input type="hidden" name="pin" x-model="pin">
                <input type="hidden" name="auto_reinvest" x-model="autoReinvest ? '1' : '0'">
            </form>

        </div>
    </div>
</div>

<style>
    [x-cloak] { display: none !important; }
</style>

@endsection
