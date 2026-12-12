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
                    <h1 class="title1">Create Investment Plan</h1>
                </div>
                <x-danger-alert />
                <x-success-alert />
                
                <div class="row">
                    <div class="col-lg-8">
                        <div class="card">
                            <div class="card-body">
                                <form method="POST" action="{{ route('admin.investment-plans.store') }}">
                                    @csrf
                                    
                                    <div class="form-group">
                                        <label>Plan Name <span class="text-danger">*</span></label>
                                        <input type="text" name="name" class="form-control" 
                                               value="{{ old('name') }}" required>
                                    </div>

                                    <div class="form-group">
                                        <label>Description</label>
                                        <textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Minimum Amount <span class="text-danger">*</span></label>
                                                <input type="number" name="min_amount" class="form-control" 
                                                       value="{{ old('min_amount') }}" step="0.01" min="0" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Maximum Amount <span class="text-danger">*</span></label>
                                                <input type="number" name="max_amount" class="form-control" 
                                                       value="{{ old('max_amount') }}" step="0.01" min="0" required>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Interest Rate <span class="text-danger">*</span></label>
                                                <input type="number" name="interest_rate" class="form-control" 
                                                       value="{{ old('interest_rate') }}" step="0.01" min="0" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Interest Type <span class="text-danger">*</span></label>
                                                <select name="interest_type" class="form-control" required>
                                                    <option value="percentage" {{ old('interest_type') == 'percentage' ? 'selected' : '' }}>
                                                        Percentage (%)
                                                    </option>
                                                    <option value="fixed" {{ old('interest_type') == 'fixed' ? 'selected' : '' }}>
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
                                               value="{{ old('duration_days') }}" min="1" required>
                                        <small class="form-text text-muted">Investment maturity period in days</small>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Icon (FontAwesome class)</label>
                                                <input type="text" name="icon" class="form-control" 
                                                       value="{{ old('icon', 'fa-chart-line') }}" 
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
                                                    <option value="primary" {{ old('color') == 'primary' ? 'selected' : '' }}>Primary (Blue)</option>
                                                    <option value="success" {{ old('color') == 'success' ? 'selected' : '' }}>Success (Green)</option>
                                                    <option value="warning" {{ old('color') == 'warning' ? 'selected' : '' }}>Warning (Orange)</option>
                                                    <option value="danger" {{ old('color') == 'danger' ? 'selected' : '' }}>Danger (Red)</option>
                                                    <option value="info" {{ old('color') == 'info' ? 'selected' : '' }}>Info (Cyan)</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label>Status <span class="text-danger">*</span></label>
                                        <select name="status" class="form-control" required>
                                            <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active</option>
                                            <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <label>Features (Optional)</label>
                                        <div id="features-container">
                                            <div class="input-group mb-2">
                                                <input type="text" name="features[]" class="form-control" placeholder="e.g., Daily returns">
                                                <div class="input-group-append">
                                                    <button type="button" class="btn btn-success" onclick="addFeature()">
                                                        <i class="fa fa-plus"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                        <small class="form-text text-muted">Add key features or benefits of this plan</small>
                                    </div>

                                    <div class="form-group">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fa fa-save"></i> Create Plan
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
                                <h4 class="card-title">Tips</h4>
                            </div>
                            <div class="card-body">
                                <ul class="list-unstyled">
                                    <li class="mb-2">
                                        <i class="fa fa-check text-success"></i>
                                        Choose competitive interest rates
                                    </li>
                                    <li class="mb-2">
                                        <i class="fa fa-check text-success"></i>
                                        Set realistic duration periods
                                    </li>
                                    <li class="mb-2">
                                        <i class="fa fa-check text-success"></i>
                                        Use clear, descriptive names
                                    </li>
                                    <li class="mb-2">
                                        <i class="fa fa-check text-success"></i>
                                        Add features to make plans attractive
                                    </li>
                                    <li class="mb-2">
                                        <i class="fa fa-check text-success"></i>
                                        Test with inactive status first
                                    </li>
                                </ul>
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
