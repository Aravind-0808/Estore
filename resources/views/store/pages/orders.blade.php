@extends('store/layouts.app')
@section('title', 'Store - my orders')
@section('content')

@php
    $orders = $orders ?? collect();
@endphp

<!-- Orders Start -->
<div class="container-fluid pt-5">
    <div class="row px-xl-5">
        <div class="col-lg-8">
            <h4 class="font-weight-semi-bold mb-4">My Orders</h4>

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <div class="table-responsive mb-4">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Date</th>
                            <th>Items</th>
                            <th>Subtotal</th>
                            <th>Discount</th>
                            <th>Shipping</th>
                            <th>Total</th>
                            <th>Order Status</th>
                            <th>Payment</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $order)
                            <tr>
                                <td>{{ $order->order_number }}</td>
                                <td>{{ optional($order->created_at)->format('M d, Y') }}</td>
                                <td>{{ $order->items->sum('quantity') ?? 0 }}</td>
                                <td>{{ number_format($order->subtotal, 2) }}</td>
                                <td>{{ number_format($order->discount ?? 0, 2) }}</td>
                                <td>{{ number_format((isset($order->shipping) ? $order->shipping : 10), 2) }}</td>
                                <td><strong>{{ number_format($order->total_amount, 2) }}</strong></td>
                                <td>
                                    <span class="badge badge-{{ ($order->order_status ?? 'processing') === 'processing' ? 'warning' : ((($order->order_status ?? '') === 'completed') ? 'success' : 'secondary') }}">
                                        {{ ucfirst($order->order_status ?? 'processing') }}
                                    </span>
                                </td>
                                <td>{{ ucfirst($order->payment_status ?? 'pending') }}</td>
                                <td>
                                    <a href="{{ route('store.order.show', $order->id) }}" class="btn btn-sm btn-outline-primary">Details</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center">You have not placed any orders yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination if using LengthAwarePaginator --}}
            @if(method_exists($orders, 'links'))
                <div class="d-flex justify-content-center">{{ $orders->links() }}</div>
            @endif
        </div>

        <div class="col-lg-4">
            {{-- Summary Card (total orders & amount) --}}
            <div class="card border-secondary mb-5">
                <div class="card-header bg-secondary border-0">
                    <h4 class="font-weight-semi-bold m-0">Orders Summary</h4>
                </div>
                <div class="card-body">
                    <h5 class="font-weight-medium mb-3">Overview</h5>
                    <div class="d-flex justify-content-between">
                        <p class="mb-0">Total Orders</p>
                        <p class="mb-0">{{ $orders->count() }}</p>
                    </div>
                    <div class="d-flex justify-content-between">
                        <p class="mb-0">Total Spent</p>
                        <p class="mb-0">{{ number_format($orders->sum('total_amount'), 2) }}</p>
                    </div>
                </div>
                <div class="card-footer border-secondary bg-transparent">
                    <a href="{{ route('store.index') }}" class="btn btn-block btn-primary">Continue Shopping</a>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Orders End -->

@endsection
