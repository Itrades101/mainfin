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
                    <h1 class="title1">All Investments</h1>
                </div>
                <x-danger-alert />
                <x-success-alert />
                
                <!-- Stats Cards -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="card card-stats card-round">
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col-icon">
                                        <div class="icon-big text-center icon-primary bubble-shadow-small">
                                            <i class="fas fa-dollar-sign"></i>
                                        </div>
                                    </div>
                                    <div class="col col-stats ml-3 ml-sm-0">
                                        <div class="numbers">
                                            <p class="card-category">Total Amount</p>
                                            <h4 class="card-title">${{ number_format($stats['total_amount'], 2) }}</h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card card-stats card-round">
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col-icon">
                                        <div class="icon-big text-center icon-warning bubble-shadow-small">
                                            <i class="fas fa-hourglass-half"></i>
                                        </div>
                                    </div>
                                    <div class="col col-stats ml-3 ml-sm-0">
                                        <div class="numbers">
                                            <p class="card-category">Active</p>
                                            <h4 class="card-title">{{ $stats['active_count'] }}</h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card card-stats card-round">
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col-icon">
                                        <div class="icon-big text-center icon-success bubble-shadow-small">
                                            <i class="fas fa-check-circle"></i>
                                        </div>
                                    </div>
                                    <div class="col col-stats ml-3 ml-sm-0">
                                        <div class="numbers">
                                            <p class="card-category">Completed</p>
                                            <h4 class="card-title">{{ $stats['completed_count'] }}</h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card card-stats card-round">
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col-icon">
                                        <div class="icon-big text-center icon-info bubble-shadow-small">
                                            <i class="fas fa-chart-line"></i>
                                        </div>
                                    </div>
                                    <div class="col col-stats ml-3 ml-sm-0">
                                        <div class="numbers">
                                            <p class="card-category">Total Returns</p>
                                            <h4 class="card-title">${{ number_format($stats['total_returns'], 2) }}</h4>
                                        </div>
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
                                        <th>Plan</th>
                                        <th>Amount</th>
                                        <th>Expected Return</th>
                                        <th>Total Return</th>
                                        <th>Start Date</th>
                                        <th>End Date</th>
                                        <th>Status</th>
                                        <th>Progress</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($investments as $investment)
                                        <tr>
                                            <td>{{ $investment->id }}</td>
                                            <td>{{ $investment->user->name }}</td>
                                            <td>
                                                <i class="fas {{ $investment->plan->icon }} text-{{ $investment->plan->color }}"></i>
                                                {{ $investment->plan->name }}
                                            </td>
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
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="10" class="text-center">No investments found</td>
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
