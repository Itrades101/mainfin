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
                    <h1 class="title1">{{ $plan->name }} - Investments</h1>
                </div>
                <x-danger-alert />
                <x-success-alert />
                
                <!-- Plan Details Card -->
                <div class="row mb-4">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-3">
                                        <h5>Interest Rate</h5>
                                        <p class="text-muted">
                                            @if($plan->interest_type == 'percentage')
                                                {{ $plan->interest_rate }}%
                                            @else
                                                ${{ number_format($plan->interest_rate, 2) }}
                                            @endif
                                        </p>
                                    </div>
                                    <div class="col-md-3">
                                        <h5>Duration</h5>
                                        <p class="text-muted">{{ $plan->duration_days }} days</p>
                                    </div>
                                    <div class="col-md-3">
                                        <h5>Amount Range</h5>
                                        <p class="text-muted">
                                            ${{ number_format($plan->min_amount, 2) }} - 
                                            ${{ number_format($plan->max_amount, 2) }}
                                        </p>
                                    </div>
                                    <div class="col-md-3">
                                        <h5>Status</h5>
                                        <p>
                                            @if($plan->status == 'active')
                                                <span class="badge badge-success">Active</span>
                                            @else
                                                <span class="badge badge-secondary">Inactive</span>
                                            @endif
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mb-5 row">
                    <div class="col-12">
                        <a href="{{ route('admin.investment-plans.index') }}" class="btn btn-secondary mb-3">
                            <i class="fa fa-arrow-left"></i> Back to Plans
                        </a>
                    </div>
                    
                    <div class="col card p-3 shadow">
                        <div class="bs-example widget-shadow table-responsive" data-example-id="hoverable-table">
                            <table id="ShipTable" class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>User</th>
                                        <th>Amount</th>
                                        <th>Expected Return</th>
                                        <th>Total Return</th>
                                        <th>Start Date</th>
                                        <th>End Date</th>
                                        <th>Status</th>
                                        <th>Progress</th>
                                        <th>Auto Reinvest</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($investments as $investment)
                                        <tr>
                                            <td>{{ $investment->id }}</td>
                                            <td>{{ $investment->user->name }}</td>
                                            <td>${{ number_format($investment->amount, 2) }}</td>
                                            <td>${{ number_format($investment->expected_return, 2) }}</td>
                                            <td>${{ number_format($investment->total_return, 2) }}</td>
                                            <td>{{ $investment->start_date->format('M d, Y') }}</td>
                                            <td>{{ $investment->end_date->format('M d, Y') }}</td>
                                            <td>
                                                @if ($investment->status == 'active')
                                                    <span class="badge badge-warning">Active</span>
                                                @elseif($investment->status == 'completed')
                                                    <span class="badge badge-success">Completed</span>
                                                @else
                                                    <span class="badge badge-secondary">{{ ucfirst($investment->status) }}</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($investment->status == 'active')
                                                    <div class="progress" style="height: 20px;">
                                                        <div class="progress-bar" role="progressbar" 
                                                             style="width: {{ $investment->progressPercentage() }}%;" 
                                                             aria-valuenow="{{ $investment->progressPercentage() }}" 
                                                             aria-valuemin="0" aria-valuemax="100">
                                                            {{ round($investment->progressPercentage()) }}%
                                                        </div>
                                                    </div>
                                                    <small class="text-muted">{{ $investment->daysRemaining() }} days left</small>
                                                @else
                                                    <span class="badge badge-success">100%</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($investment->auto_reinvest)
                                                    <span class="badge badge-info">
                                                        <i class="fa fa-sync-alt"></i> Yes
                                                    </span>
                                                @else
                                                    <span class="badge badge-secondary">No</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="10" class="text-center">No investments found for this plan</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
