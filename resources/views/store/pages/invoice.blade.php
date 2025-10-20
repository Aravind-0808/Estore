@extends('store/layouts.invoice')
@section('title', 'Invoice #' . $order->order_number)

@section('content')
<div class="container mt-5">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="row">
                        <div class="col-6">
                            <h4>INVOICE</h4>
                        </div>
                        <div class="col-6 text-right">
                            <h4>#{{ $order->order_number }}</h4>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-6">
                            <h5 class="mb-3">From:</h5>
                            <div><strong>Estore</strong></div>
                            <div>123 Commerce Street</div>
                            <div>Retail City, RC 12345</div>
                            <div>Email: support@estore.com</div>
                            <div>Phone: +1 123 456 7890</div>
                        </div>
                        <div class="col-6 text-right">
                            <h5 class="mb-3">To:</h5>
                            @if($order->address)
                                <div><strong>{{ $order->address->name ?? $order->user->name }}</strong></div>
                                <div>{{ $order->address->door_no ?? '' }}, {{ $order->address->street ?? '' }}</div>
                                <div>{{ $order->address->city ?? '' }}, {{ $order->address->state ?? '' }}</div>
                                <div>{{ $order->address->country ?? '' }}, {{ $order->address->zip_code ?? '' }}</div>
                                <div>Phone: {{ $order->address->phone ?? '' }}</div>
                            @else
                                <div>{{ $order->user->name }}</div>
                                <div>{{ $order->user->email }}</div>
                            @endif
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-6">
                            <div><strong>Order Date:</strong> {{ $order->created_at->format('M d, Y H:i') }}</div>
                            <div><strong>Payment Status:</strong> {{ ucfirst($order->payment_status ?? 'pending') }}</div>
                        </div>
                        <div class="col-6 text-right">
                            <div><strong>Order Status:</strong> {{ ucfirst($order->order_status ?? 'processing') }}</div>
                        </div>
                    </div>

                    <div class="table-responsive-sm">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th class="text-center">#</th>
                                    <th>Product</th>
                                    <th class="text-center">Variant</th>
                                    <th class="text-right">Quantity</th>
                                    <th class="text-right">Unit Price</th>
                                    <th class="text-right">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->items as $index => $item)
                                <tr>
                                    <td class="text-center">{{ $index + 1 }}</td>
                                    <td>{{ optional($item->product)->name ?? $item->product_name ?? 'Product' }}</td>
                                    <td class="text-center">
                                        @if($item->variant)
                                            {{ $item->variant->color }} / {{ $item->variant->size }}
                                        @else
                                            N/A
                                        @endif
                                    </td>
                                    <td class="text-right">{{ $item->quantity }}</td>
                                    <td class="text-right">₹{{ number_format($item->price, 2) }}</td>
                                    <td class="text-right">₹{{ number_format($item->total_price, 2) }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="row">
                        <div class="col-8">
                            <p class="mt-3">
                                <strong>Thank you for shopping with us!</strong><br>
                                If you have any questions about this invoice, please contact our customer support.
                            </p>
                        </div>
                        <div class="col-4">
                            <table class="table table-clear">
                                <tbody>
                                    <tr>
                                        <td class="text-right"><strong>Subtotal</strong></td>
                                        <td class="text-right">₹{{ number_format($order->subtotal, 2) }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-right"><strong>Discount</strong></td>
                                        <td class="text-right">₹{{ number_format($order->discount ?? 0, 2) }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-right"><strong>Shipping</strong></td>
                                        <td class="text-right">₹{{ number_format((isset($order->shipping) ? $order->shipping : 10), 2) }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-right"><strong>Total</strong></td>
                                        <td class="text-right"><strong>₹{{ number_format($order->total_amount, 2) }}</strong></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4 mb-5">
        <div class="col-12 text-center">
            <p class="text-muted">
                This is a computer-generated invoice and does not require a signature.
            </p>
        </div>
    </div>
</div>

<script>
    // Auto-print when the page loads
    window.onload = function() {
        window.print();
    }
</script>
@endsection