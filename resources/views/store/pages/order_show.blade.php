@extends('store/layouts.app')
@section('title', 'Order Details')
@section('content')

    <div class="container-fluid pt-5">
        <div class="row px-xl-5">
            <div class="col-lg-8">
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="mb-0">Order #{{ $order->order_number }}</h5>
                        </div>
                        <div class="text-right">
                            <div class="">{{ ucfirst($order->order_status ?? 'processing') }}</div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <h5 class="font-weight-medium mb-3">Shipping Address</h5>
                            <div class="text-right">{{ optional($order->created_at)->format('M d, Y H:i') }}</div>
                        </div>
                        @if($order->address)
                            <p class="mb-1">{{ $order->address->name ?? '' }}</p>
                            <p class="mb-1">{{ $order->address->door_no ?? '' }}, {{ $order->address->street ?? '' }}</p>
                            <p class="mb-1">{{ $order->address->city ?? '' }}, {{ $order->address->state ?? '' }},
                                {{ $order->address->country ?? '' }}
                            </p>
                            <p class="mb-1">{{ $order->address->zip_code ?? '' }}</p>
                            <p class="mb-1">Phone: {{ $order->address->phone ?? '' }}</p>
                        @else
                            <div class="text-muted">No address information available.</div>
                        @endif

                        <hr>

                        <h5 class="font-weight-medium mb-3">Items</h5>
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th>Variant</th>
                                        <th>Qty</th>
                                        <th>Price</th>
                                        <th>Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($order->items as $item)
                                        <tr>
                                            <td>{{ optional($item->product)->name ?? $item->product_name ?? 'Product' }}</td>
                                            <td>
                                                @if($item->variant)
                                                    <table class="table table-borderless table-sm mb-0">
                                                        <thead>
                                                            <tr>
                                                                <td class="py-1 px-2 text-muted">Color</td>
                                                                <td class="py-1 px-2 text-muted">Size</td>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td class="py-1 px-2">{{ $item->variant->color }}</td>
                                                                <td class="py-1 px-2">{{ $item->variant->size }}</td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                @else
                                                    <span class="text-muted">N/A</span>
                                                @endif
                                            </td>
                                            <td>{{ $item->quantity }}</td>
                                            <td>₹{{ number_format($item->price, 2) }}</td>
                                            <td>₹{{ number_format($item->total_price, 2) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-end">
                            <div class="w-50">
                                <div class="d-flex justify-content-between">
                                    <div>Subtotal</div>
                                    <div>₹{{ number_format($order->subtotal, 2) }}</div>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <div>Discount</div>
                                    <div>₹{{ number_format($order->discount ?? 0, 2) }}</div>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <div>Shipping</div>
                                    <div>₹{{ number_format((isset($order->shipping) ? $order->shipping : 10), 2) }}</div>
                                </div>
                                <hr>
                                <div class="d-flex justify-content-between">
                                    <div class="font-weight-bold">Total</div>
                                    <div class="font-weight-bold">₹{{ number_format($order->total_amount, 2) }}</div>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="card-footer d-flex justify-content-between">
                        <a href="{{ route('store.myorders') }}" class="btn btn-secondary">Back to orders</a>
                        <a href="{{ route('store.invoice.download', $order->id) }}" class="btn btn-primary">
                            <i class="fa fa-download mr-1"></i> Download Invoice
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card border-secondary mb-5">
                    <div class="card-header bg-secondary border-0">
                        <h4 class="font-weight-semi-bold m-0">Order Info</h4>
                    </div>
                    <div class="card-body">
                        <p class="mb-1"><strong>Order #</strong> {{ $order->order_number }}</p>
                        <p class="mb-1"><strong>Status</strong> {{ ucfirst($order->order_status ?? 'processing') }}</p>
                        <p class="mb-1"><strong>Payment</strong> {{ ucfirst($order->payment_status ?? 'pending') }}</p>
                        <p class="mb-1"><strong>Placed</strong> {{ optional($order->created_at)->format('M d, Y H:i') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection