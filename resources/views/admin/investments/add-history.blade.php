<?php
if (Auth('admin')->User()->dashboard_style == 'light') {
    $text = 'dark';
} else {
    $text = 'light';
}
?>
@extends('layouts.app')
@section('content')
    @include('admin.topmenu')
    @include('admin.sidebar')
    <div class="main-panel">
        <div class="content">
            <div class="page-inner">
                <div class="mt-2 mb-4">
                    <h1 class="title1">Add Investment History</h1>
                </div>
                <x-danger-alert />
                <x-success-alert />
                
                <div class="row">
                    <div class="col-lg-10">
                        <div class="card">
                            <div class="card-body">
                                <form method="POST" action="{{ route('admin.investments.store-history') }}">
                                    @csrf
                                    
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Select User <span class="text-danger">*</span></label>
                                                <select name="user_id" class="form-control" required>
                                                    <option value="">-- Select User --</option>
                                                    @foreach($users as $user)
                                                        <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                                            {{ $user->name }} ({{ $user->email }})
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Investment Plan <span class="text-danger">*</span></label>
                                                <select name="investment_plan_id" class="form-control" id="investment_plan" required>
                                                    <option value="">-- Select Plan --</option>
                                                    @foreach($plans as $plan)
                                                        <option value="{{ $plan->id }}" 
                                                                data-min="{{ $plan->min_amount }}"
                                                                data-max="{{ $plan->max_amount }}"
                                                                data-rate="{{ $plan->interest_rate }}"
                                                                data-type="{{ $plan->interest_type }}"
                                                                data-days="{{ $plan->duration_days }}"
                                                                {{ old('investment_plan_id') == $plan->id ? 'selected' : '' }}>
                                                            {{ $plan->name }} ({{ $plan->duration_days }} days - {{ $plan->interest_rate }}{{ $plan->interest_type == 'percentage' ? '%' : ' Fixed' }})
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Investment Amount <span class="text-danger">*</span></label>
                                                <input type="number" name="amount" id="amount" class="form-control" 
                                                       value="{{ old('amount') }}" step="0.01" min="0" required>
                                                <small class="form-text text-muted" id="amount-range"></small>
                                            </div>
                                        </div>
                                        
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Return Amount <span class="text-danger">*</span></label>
                                                <input type="number" name="return_amount" id="return_amount" class="form-control" 
                                                       value="{{ old('return_amount') }}" step="0.01" min="0" required>
                                                <small class="form-text text-muted">Profit amount (excluding principal)</small>
                                            </div>
                                        </div>
                                        
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Status <span class="text-danger">*</span></label>
                                                <select name="status" class="form-control" required>
                                                    <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active</option>
                                                    <option value="completed" {{ old('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                                                    <option value="cancelled" {{ old('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Start Date <span class="text-danger">*</span></label>
                                                <input type="date" name="start_date" id="start_date" class="form-control" 
                                                       value="{{ old('start_date', date('Y-m-d')) }}" required>
                                            </div>
                                        </div>
                                        
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>End Date <span class="text-danger">*</span></label>
                                                <input type="date" name="end_date" id="end_date" class="form-control" 
                                                       value="{{ old('end_date') }}" required>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" name="credit_account" value="1" 
                                                   class="custom-control-input" id="credit_account"
                                                   {{ old('credit_account') ? 'checked' : '' }}>
                                            <label class="custom-control-label" for="credit_account">
                                                Credit user account with total return (Amount + Return)
                                            </label>
                                            <small class="form-text text-muted">
                                                Only applicable for completed investments
                                            </small>
                                        </div>
                                    </div>

                                    <div class="alert alert-info">
                                        <strong>Total Return:</strong> 
                                        <span id="total-return">$0.00</span>
                                        <br>
                                        <small>This is the total amount (principal + return) that will be credited if the checkbox above is selected.</small>
                                    </div>

                                    <div class="form-group mt-4">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fa fa-plus"></i> Add Investment History
                                        </button>
                                        <a href="{{ route('admin.investments.all') }}" class="btn btn-secondary">
                                            <i class="fa fa-times"></i> Cancel
                                        </a>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
       
    </div>

    <script>
        $(document).ready(function() {
            // Update amount range when plan is selected
            $('#investment_plan').on('change', function() {
                var selected = $(this).find(':selected');
                var min = selected.data('min');
                var max = selected.data('max');
                var days = selected.data('days');
                
                if (min && max) {
                    $('#amount-range').text('Range: $' + parseFloat(min).toFixed(2) + ' - $' + parseFloat(max).toFixed(2));
                    $('#amount').attr('min', min);
                    $('#amount').attr('max', max);
                } else {
                    $('#amount-range').text('');
                }
                
                // Calculate end date if start date is set
                if (days && $('#start_date').val()) {
                    var startDate = new Date($('#start_date').val());
                    startDate.setDate(startDate.getDate() + parseInt(days));
                    var endDateStr = startDate.toISOString().split('T')[0];
                    $('#end_date').val(endDateStr);
                }
                
                // Calculate return if amount is set
                calculateReturn();
            });
            
            // Auto-calculate return based on plan
            $('#amount').on('input', function() {
                calculateReturn();
            });
            
            // Update total return display
            $('#amount, #return_amount').on('input', function() {
                updateTotalReturn();
            });
            
            // Update end date when start date changes
            $('#start_date').on('change', function() {
                var selected = $('#investment_plan').find(':selected');
                var days = selected.data('days');
                
                if (days && $(this).val()) {
                    var startDate = new Date($(this).val());
                    startDate.setDate(startDate.getDate() + parseInt(days));
                    var endDateStr = startDate.toISOString().split('T')[0];
                    $('#end_date').val(endDateStr);
                }
            });
            
            function calculateReturn() {
                var amount = parseFloat($('#amount').val()) || 0;
                var selected = $('#investment_plan').find(':selected');
                var rate = parseFloat(selected.data('rate')) || 0;
                var type = selected.data('type');
                
                if (amount > 0 && rate > 0) {
                    var returnAmount = 0;
                    if (type === 'percentage') {
                        returnAmount = (amount * rate) / 100;
                    } else {
                        returnAmount = rate;
                    }
                    $('#return_amount').val(returnAmount.toFixed(2));
                }
                
                updateTotalReturn();
            }
            
            function updateTotalReturn() {
                var amount = parseFloat($('#amount').val()) || 0;
                var returnAmount = parseFloat($('#return_amount').val()) || 0;
                var total = amount + returnAmount;
                $('#total-return').text('$' + total.toFixed(2));
            }
            
            // Initial calculation
            updateTotalReturn();
        });
    </script>
@endsection
