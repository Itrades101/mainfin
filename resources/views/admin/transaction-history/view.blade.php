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
        <div class="content ">
            <div class="page-inner">
                <div class="mt-2 mb-4">
                    <h1 class="title1 d-inline">Transaction History</h1>
                    <div class="d-inline">
                        <div class="float-right btn-group">
                            <a class="btn btn-primary btn-sm" href="{{ route('transaction.form') }}">
                                <i class="fa fa-plus"></i> Generate New Transaction
                            </a>
                                <form id="bulkDeleteForm" action="{{ route('transaction.delete') }}" method="POST" class="d-inline" onsubmit="return confirm('Delete ALL selected transactions permanently? This action cannot be undone.');">
                                    @csrf
                                    <input type="hidden" name="ids" id="bulkIdsInput" value="">
                                    <button type="submit" id="bulkDeleteBtn" class="btn btn-danger btn-sm" disabled>
                                        <i class="fa fa-trash"></i> Delete Selected (<span id="selCount">0</span>)
                                    </button>
                                </form>
                        </div>
                    </div>
                </div>
                <x-danger-alert />
                <x-success-alert />
                <div class="mb-5 row">
                    <div class="col card p-3 shadow ">
                        <div class="bs-example widget-shadow table-responsive" data-example-id="hoverable-table">
                            <span style="margin:3px;">
                                <table id="TransactionTable" class="table table-hover ">
                                    <thead>
                                        <tr>
                                            <th><input type="checkbox" id="checkAllTxn"></th>
                                            <th>ID</th>
                                            <th>Transaction ID</th>
                                            <th>User</th>
                                            <th>Amount</th>
                                            <th>Type</th>
                                            <th>Payment Method</th>
                                            <th>Status</th>
                                            <th>Date</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($withdrawals as $transaction)
                                            <tr>
                                                <td><input type="checkbox" class="txn-check" value="{{ $transaction->id }}"></td>
                                                <td>{{ $transaction->id }}</td>
                                                <td>{{ $transaction->txn_id }}</td>
                                                <td>{{ $transaction->duser->name ?? 'N/A' }}</td>
                                                <td>{{ $transaction->duser->s_curr }}{{ number_format($transaction->amount) }}</td>
                                                <td>
                                                    @if($transaction->type == 'Credit')
                                                        <span class="badge badge-success">Credit</span>
                                                    @else
                                                        <span class="badge badge-danger">Debit</span>
                                                    @endif
                                                </td>
                                                <td>{{ $transaction->payment_mode }}</td>
                                                <td>
                                                    @if ($transaction->status == 'Processed')
                                                        <span class="badge badge-success">{{ $transaction->status }}</span>
                                                    @elseif($transaction->status == 'On-hold')
                                                        <span class="badge badge-warning">{{ $transaction->status }}</span>
                                                    @else
                                                        <span class="badge badge-danger">{{ $transaction->status }}</span>
                                                    @endif
                                                </td>
                                                <td>{{ \Carbon\Carbon::parse($transaction->created_at)->toDayDateTimeString() }}</td>
                                                <td>
                                                    <a href="{{ route('processwithdraw', $transaction->id) }}" class="btn btn-sm btn-info">
                                                        <i class="fa fa-eye"></i> View
                                                    </a>
                                                    <form action="{{ route('transaction.delete') }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this transaction permanently? This action cannot be undone.');">
                                                        @csrf
                                                        <input type="hidden" name="transaction_id" value="{{ $transaction->id }}">
                                                        <button type="submit" class="btn btn-sm btn-danger" title="Delete transaction">
                                                            <i class="fa fa-trash"></i> Delete
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            $('#TransactionTable').DataTable({
                order: [[8, 'desc']], // Sort by date column (index 8 - shifted by checkbox column) in descending order
                responsive: true,
                language: {
                    searchPlaceholder: "Search transaction...",
                    search: "",
                },
                lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
            });
        });
    </script>

    <script>
        // Bulk selection logic for transaction deletion
        $(document).ready(function() {
            $('#checkAllTxn').on('change', function() {
                $('.txn-check').prop('checked', this.checked).trigger('change');
            });

            $(document).on('change', '.txn-check', function() {
                var checked = $('.txn-check:checked').length;
                $('#selCount').text(checked);
                $('#bulkDeleteBtn').prop('disabled', checked === 0);
            });

            $('#bulkDeleteForm').on('submit', function() {
                var ids = $('.txn-check:checked').map(function() {
                    return this.value;
                }).get();
                if (ids.length === 0) {
                    return false;
                }
                $('#bulkIdsInput').val(ids.join(','));
                return true;
            });
        });
    </script>

@endsection