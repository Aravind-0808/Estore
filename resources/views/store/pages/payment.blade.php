@extends('store/layouts.app')
@section('title', 'Store - Payment')
@section('content')

<div class="container-fluid pt-5">
    <div class="row px-xl-5">
        <div class="col-lg-8">
            <h4 class="font-weight-semi-bold mb-4">Complete Payment</h4>

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <div class="card">
                <div class="card-body">
                    <h5>Order #{{ $order->order_number }}</h5>
                    <p>Total Amount: ₹{{ number_format($order->total_amount, 2) }}</p>
                    <p>Payment Method: {{ $order->paymentMethod->name }}</p>

                    <button id="rzp-button1" class="btn btn-primary">Pay with Razorpay</button>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
var options = {
    "key": "{{ config('services.razorpay.key') }}", // Enter the Key ID generated from the Dashboard
    "amount": "{{ $order->total_amount * 100 }}", // Amount is in currency subunits. Default currency is INR. Hence, 50000 refers to 50000 paise
    "currency": "INR",
    "name": "Estore",
    "description": "Order #{{ $order->order_number }}",
    "image": "https://example.com/your_logo",
    "order_id": "{{ $transaction->ref_id }}", // This is a sample Order ID. Pass the `id` obtained in the response of Step 1
    "handler": function (response){
        alert(response.razorpay_payment_id);
        alert(response.razorpay_order_id);
        alert(response.razorpay_signature);
        // Send to server
        fetch('/payment/callback', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                razorpay_payment_id: response.razorpay_payment_id,
                razorpay_order_id: response.razorpay_order_id,
                razorpay_signature: response.razorpay_signature,
                order_id: {{ $order->id }}
            })
        }).then(res => res.json()).then(data => {
            if (data.success) {
                window.location.href = '/my-orders';
            } else {
                alert('Payment failed');
            }
        });
    },
    "prefill": {
        "name": "{{ auth()->user()->name }}",
        "email": "{{ auth()->user()->email }}",
    },
    "theme": {
        "color": "#3399cc"
    }
};
var rzp1 = new Razorpay(options);
rzp1.on('payment.failed', function (response){
    alert(response.error.code);
    alert(response.error.description);
    alert(response.error.source);
    alert(response.error.step);
    alert(response.error.reason);
    alert(response.error.metadata.order_id);
    alert(response.error.metadata.payment_id);
});
document.getElementById('rzp-button1').onclick = function(e){
    rzp1.open();
    e.preventDefault();
}
</script>
@endpush