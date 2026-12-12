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
                    <h1 class="title1">Investment Plans Management</h1>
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
                                            <i class="fas fa-chart-line"></i>
                                        </div>
                                    </div>
                                    <div class="col col-stats ml-3 ml-sm-0">
                                        <div class="numbers">
                                            <p class="card-category">Total Plans</p>
                                            <h4 class="card-title">{{ $plans->count() }}</h4>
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
                                            <i class="fas fa-dollar-sign"></i>
                                        </div>
                                    </div>
                                    <div class="col col-stats ml-3 ml-sm-0">
                                        <div class="numbers">
                                            <p class="card-category">Total Invested</p>
                                            <h4 class="card-title">{{ number_format($totalInvestments, 2) }}</h4>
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
                                            <p class="card-category">Active Amount</p>
                                            <h4 class="card-title">{{ number_format($activeInvestments, 2) }}</h4>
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
                                            <i class="fas fa-check-circle"></i>
                                        </div>
                                    </div>
                                    <div class="col col-stats ml-3 ml-sm-0">
                                        <div class="numbers">
                                            <p class="card-category">Completed</p>
                                            <h4 class="card-title">{{ $completedInvestments }}</h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mb-5 row">
                    <div class="col-12">
                        <a href="{{ route('admin.investment-plans.create') }}" class="btn btn-primary mb-3">
                            <i class="fa fa-plus"></i> Create New Plan
                        </a>
                        <a href="{{ route('admin.investments.all') }}" class="btn btn-info mb-3">
                            <i class="fa fa-list"></i> View All Investments
                        </a>
                    </div>
                    
                    <div class="col card p-3 shadow">
                        <div class="bs-example widget-shadow table-responsive" data-example-id="hoverable-table">
                            <table id="ShipTable" class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Name</th>
                                        <th>Interest Rate</th>
                                        <th>Duration</th>
                                        <th>Amount Range</th>
                                        <th>Status</th>
                                        <th>Investments</th>
                                        <th>Active</th>
                                        <th>Date Created</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($plans as $plan)
                                        <tr>
                                            <td>{{ $plan->id }}</td>
                                            <td>
                                                <i class="fas {{ $plan->icon }} text-{{ $plan->color }}"></i>
                                                {{ $plan->name }}
                                            </td>
                                            <td>
                                                @if($plan->interest_type == 'percentage')
                                                    {{ $plan->interest_rate }}%
                                                @else
                                                    ${{ number_format($plan->interest_rate, 2) }}
                                                @endif
                                            </td>
                                            <td>{{ $plan->duration_days }} days</td>
                                            <td>
                                                ${{ number_format($plan->min_amount, 2) }} - 
                                                ${{ number_format($plan->max_amount, 2) }}
                                            </td>
                                            <td>
                                                @if ($plan->status == 'active')
                                                    <span class="badge badge-success">Active</span>
                                                @else
                                                    <span class="badge badge-secondary">Inactive</span>
                                                @endif
                                            </td>
                                            <td>{{ $plan->investments_count }}</td>
                                            <td>{{ $plan->active_investments_count }}</td>
                                            <td>{{ \Carbon\Carbon::parse($plan->created_at)->format('M d, Y') }}</td>
                                            <td>
                                                <a href="{{ route('admin.investment-plans.edit', $plan->id) }}" 
                                                   class="btn btn-primary btn-sm m-1">
                                                    <i class="fa fa-edit"></i> Edit
                                                </a>
                                                <a href="{{ route('admin.investment-plans.view-investments', $plan->id) }}" 
                                                   class="btn btn-info btn-sm m-1">
                                                    <i class="fa fa-eye"></i> View
                                                </a>
                                                <form action="{{ route('admin.investment-plans.destroy', $plan->id) }}" 
                                                      method="POST" 
                                                      style="display:inline-block;"
                                                      onsubmit="return confirm('Are you sure you want to delete this plan?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm m-1">
                                                        <i class="fa fa-trash"></i> Delete
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="10" class="text-center">No investment plans found</td>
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
