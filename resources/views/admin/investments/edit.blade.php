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
                    <h1 class="title1">Edit Investment Plan</h1>
                </div>
                <x-danger-alert />
                <x-success-alert />
                
                <div class="row">
                    <div class="col-lg-8">
                        <div class="card">
                            <div class="card-body">
                                <form method="POST" action="{{ route('admin.investment-plans.update', $plan->id) }}">
                                    @csrf
                                    @method('PUT')
                                    
                                    <div class="form-group">
                                        <label>Plan Name <span class="text-danger">*</span></label>
                                        <input type="text" name="name" class="form-control" 
                                               value="{{ old('name', $plan->name) }}" required>
                                    </div>

                                    <div class="form-group">
                                        <label>Description</label>
                                        <textarea name="description" class="form-control" rows="3">{{ old('description', $plan->description) }}</textarea>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Minimum Amount <span class="text-danger">*</span></label>
                                                <input type="number" name="min_amount" class="form-control" 
                                                       value="{{ old('min_amount', $plan->min_amount) }}" step="0.01" min="0" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Maximum Amount <span class="text-danger">*</span></label>
                                                <input type="number" name="max_amount" class="form-control" 
                                                       value="{{ old('max_amount', $plan->max_amount) }}" step="0.01" min="0" required>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Interest Rate <span class="text-danger">*</span></label>
                                                <input type="number" name="interest_rate" class="form-control" 
                                                       value="{{ old('interest_rate', $plan->interest_rate) }}" step="0.01" min="0" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Interest Type <span class="text-danger">*</span></label>
                                                <select name="interest_type" class="form-control" required>
                                                    <option value="percentage" {{ old('interest_type', $plan->interest_type) == 'percentage' ? 'selected' : '' }}>
                                                        Percentage (%)
                                                    </option>
                                                    <option value="fixed" {{ old('interest_type', $plan->interest_type) == 'fixed' ? 'selected' : '' }}>
                                                        Fixed Amount ($)
                                                    </option>
                                                </select>
                                                <small class="form-text text-muted">
                                                    Percentage: Rate applied to investment amount<br>
                                                    Fixed: Flat return amount regardless of investment
                                                </small>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label>Duration (Days) <span class="text-danger">*</span></label>
                                        <input type="number" name="duration_days" class="form-control" 
                                               value="{{ old('duration_days', $plan->duration_days) }}" min="1" required>
                                        <small class="form-text text-muted">Investment maturity period in days</small>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Icon (FontAwesome class)</label>
                                                <input type="text" name="icon" class="form-control" 
                                                       value="{{ old('icon', $plan->icon) }}" 
                                                       placeholder="fa-chart-line">
                                                <small class="form-text text-muted">
                                                    <a href="https://fontawesome.com/icons" target="_blank">Browse icons</a>
                                                </small>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Color Theme</label>
                                                <select name="color" class="form-control">
                                                    <option value="primary" {{ old('color', $plan->color) == 'primary' ? 'selected' : '' }}>Primary (Blue)</option>
                                                    <option value="success" {{ old('color', $plan->color) == 'success' ? 'selected' : '' }}>Success (Green)</option>
                                                    <option value="warning" {{ old('color', $plan->color) == 'warning' ? 'selected' : '' }}>Warning (Orange)</option>
                                                    <option value="danger" {{ old('color', $plan->color) == 'danger' ? 'selected' : '' }}>Danger (Red)</option>
                                                    <option value="info" {{ old('color', $plan->color) == 'info' ? 'selected' : '' }}>Info (Cyan)</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label>Status <span class="text-danger">*</span></label>
                                        <select name="status" class="form-control" required>
                                            <option value="active" {{ old('status', $plan->status) == 'active' ? 'selected' : '' }}>Active</option>
                                            <option value="inactive" {{ old('status', $plan->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <label>Features (Optional)</label>
                                        <div id="features-container">
                                            @if(old('features') || ($plan->features && count($plan->features) > 0))
                                                @foreach(old('features', $plan->features ?? []) as $feature)
                                                    <div class="input-group mb-2">
                                                        <input type="text" name="features[]" class="form-control" value="{{ $feature }}">
                                                        <div class="input-group-append">
                                                            <button type="button" class="btn btn-danger" onclick="this.closest('.input-group').remove()">
                                                                <i class="fa fa-minus"></i>
                                                            </button>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            @else
                                                <div class="input-group mb-2">
                                                    <input type="text" name="features[]" class="form-control" placeholder="e.g., Daily returns">
                                                    <div class="input-group-append">
                                                        <button type="button" class="btn btn-success" onclick="addFeature()">
                                                            <i class="fa fa-plus"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                        <button type="button" class="btn btn-sm btn-success mt-2" onclick="addFeature()">
                                            <i class="fa fa-plus"></i> Add Feature
                                        </button>
                                        <small class="form-text text-muted">Add key features or benefits of this plan</small>
                                    </div>

                                    <div class="form-group">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fa fa-save"></i> Update Plan
                                        </button>
                                        <a href="{{ route('admin.investment-plans.index') }}" class="btn btn-secondary">
                                            <i class="fa fa-times"></i> Cancel
                                        </a>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Plan Statistics</h4>
                            </div>
                            <div class="card-body">
                                <p><strong>Total Investments:</strong> {{ $plan->investments()->count() }}</p>
                                <p><strong>Active Investments:</strong> {{ $plan->activeInvestments()->count() }}</p>
                                <p><strong>Created:</strong> {{ $plan->created_at->format('M d, Y') }}</p>
                                <p><strong>Last Updated:</strong> {{ $plan->updated_at->format('M d, Y') }}</p>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Warning</h4>
                            </div>
                            <div class="card-body">
                                <div class="alert alert-warning">
                                    <i class="fa fa-exclamation-triangle"></i>
                                    Changes to interest rate and duration will only affect new investments.
                                    Existing investments will maintain their original terms.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function addFeature() {
            const container = document.getElementById('features-container');
            const div = document.createElement('div');
            div.className = 'input-group mb-2';
            div.innerHTML = `
                <input type="text" name="features[]" class="form-control" placeholder="Enter feature">
                <div class="input-group-append">
                    <button type="button" class="btn btn-danger" onclick="this.closest('.input-group').remove()">
                        <i class="fa fa-minus"></i>
                    </button>
                </div>
            `;
            container.appendChild(div);
        }
    </script>
@endsection
