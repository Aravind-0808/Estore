@extends('store/layouts.app')
@section('title', 'Store - Cart')

@section('content')

@php
$shipping = $cartItems->count() > 0 ? 10 : 0;
$subtotal = 0;

// Calculate subtotal from actual cart items
foreach ($cartItems as $item) {
    $price = $item->product->discounted_price ?? $item->product->original_price;
    $subtotal += $price * $item->quantity;
}

$total = $subtotal + $shipping;
@endphp

<!-- Cart Start -->
<div class="container-fluid pt-5">
    <div class="row px-xl-5">
        <div class="col-lg-8 table-responsive mb-5">
            <table class="table table-bordered text-center mb-0">
                <thead class="bg-secondary text-dark">
                    <tr>
                        <th class="text-center">Products</th>
                        <th class="text-center">Variants</th>
                        <th class="text-center">Price</th>
                        <th class="text-center">Quantity</th>
                        <th class="text-center">Total</th>
                        <th class="text-center">Remove</th>
                    </tr>
                </thead>
                <tbody class="align-middle">
                    @if(!auth()->check())
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <div class="text-muted">
                                <i class="fa fa-lock fa-4x mb-3 text-secondary"></i>
                                <h4 class="mb-3">Please login to view your cart</h4>
                                <p class="mb-4">You need to sign in to access your cart and continue shopping.</p>
                                <div class="mt-4">
                                    <a href="{{ route('login') }}" class="btn btn-primary me-2">Login</a>
                                    <a href="{{ route('register') }}" class="btn btn-outline-primary">Register</a>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @else
                        @forelse($cartItems as $item)
                        @php
                            $price = $item->product->discounted_price ?? $item->product->original_price;
                            $itemTotal = $price * $item->quantity;
                        @endphp
                        <tr>
                            <td class="align-middle text-left">
                                <div class="d-flex align-items-center">
                                    <img src="{{ asset('/storage/' . $item->product->primary_img_url) }}" 
                                         alt="{{ $item->product->name }}" 
                                         class="mr-3" 
                                         style="width: 60px; height: 60px; object-fit: cover;">
                                    <div>
                                        <h6 class="mb-0">{{ $item->product->name }}</h6>
                                    </div>
                                </div>
                            </td>
                            <td class="align-middle text-center">
                                <span class="text-muted small">
                                    <strong>Color:</strong> {{ $item->variant->color }}<br>
                                    <strong>Size:</strong> {{ $item->variant->size }}
                                </span>
                            </td>
                            <td class="align-middle text-center">
                                <span class="text-primary fw-bold">₹{{ number_format($item->product->discounted_price, 2) }}</span>        
                            </td>
                            <td class="align-middle text-center">
                                <div class="d-flex justify-content-center">
                                    <span class="badge bg-secondary fs-6 px-3 py-2">{{ $item->quantity }}</span>
                                </div>
                            </td>
                            <td class="align-middle text-center">
                                <strong class="text-dark">₹{{ number_format($itemTotal, 2) }}</strong>
                            </td>
                            <td class="align-middle text-center">
                                <form action="{{ route('carts.destroy', $item->id) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to remove this item?')">
                                        <i class="fa fa-times"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div class="text-muted">
                                    <i class="fa fa-shopping-cart fa-4x mb-3 text-secondary"></i>
                                    <h4 class="mb-3">Your cart is empty</h4>
                                    <p class="mb-4">Add some items to your cart to see them here.</p>
                                    <a href="{{ url('/shop') }}" class="btn btn-primary">Start Shopping</a>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    @endif
                </tbody>
            </table>
        </div>

        <div class="col-lg-4">
            <form class="mb-5" action="">
                <div class="input-group">
                    <input type="text" class="form-control p-4" placeholder="Coupon Code">
                    <div class="input-group-append">
                        <button class="btn btn-primary">Apply Coupon</button>
                    </div>
                </div>
            </form>
            <div class="card border-secondary mb-5">
                <div class="card-header bg-secondary border-0">
                    <h4 class="font-weight-semi-bold m-0">Cart Summary</h4>
                </div>
                @if(!auth()->check())
                <div class="card-body text-center py-4">
                    <i class="fa fa-user-circle fa-3x mb-3 text-secondary"></i>
                    <h6 class="mb-3">Please login to view your cart summary</h6>
                    <p class="mb-3 text-muted small">Sign in to see your personalized cart total and checkout.</p>
                </div>
                <div class="card-footer border-secondary bg-transparent text-center">
                    <a href="{{ route('login') }}" class="btn btn-block btn-primary my-3 py-3">Login to Continue</a>
                </div>
                @else
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-3 pt-1">
                        <h6 class="font-weight-medium">Subtotal</h6>
                        <h6 class="font-weight-medium">₹{{ number_format($subtotal, 2) }}</h6>
                    </div>
                    <div class="d-flex justify-content-between">
                        <h6 class="font-weight-medium">Shipping</h6>
                        <h6 class="font-weight-medium">
                            @if($cartItems->count() > 0)
                                ₹{{ number_format($shipping, 2) }}
                            @else
                                ₹0.00
                            @endif
                        </h6>
                    </div>
                </div>
                <div class="card-footer border-secondary bg-transparent">
                    <div class="d-flex justify-content-between mt-2">
                        <h5 class="font-weight-bold">Total</h5>
                        <h5 class="font-weight-bold">
                            @if($cartItems->count() > 0)
                                ₹{{ number_format($total, 2) }}
                            @else
                                ₹0.00
                            @endif
                        </h5>
                    </div>
                    @if($cartItems->count() > 0)
                        <a href="{{ route('store.checkout') }}" class="btn btn-block btn-primary my-3 py-3">Proceed To Checkout</a>
                    @else
                        <a href="{{ url('/shop') }}" class="btn btn-block btn-secondary my-3 py-3">Start Shopping</a>
                    @endif
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
<!-- Cart End -->

@endsection

@push('scripts')
<script>
function updateQuantity(cartId, newQuantity) {
    if (newQuantity < 1) {
        if (confirm('Remove this item from cart?')) {
            // Submit delete form
            document.querySelector(`form[action*="${cartId}"]`).submit();
        }
        return;
    }
    
    // Create form to update quantity
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = `/cart/${cartId}`;
    
    // Add CSRF token
    const csrfToken = document.createElement('input');
    csrfToken.type = 'hidden';
    csrfToken.name = '_token';
    csrfToken.value = '{{ csrf_token() }}';
    form.appendChild(csrfToken);
    
    // Add method field for PUT
    const methodField = document.createElement('input');
    methodField.type = 'hidden';
    methodField.name = '_method';
    methodField.value = 'PUT';
    form.appendChild(methodField);
    
    // Add quantity field
    const quantityField = document.createElement('input');
    quantityField.type = 'hidden';
    quantityField.name = 'quantity';
    quantityField.value = newQuantity;
    form.appendChild(quantityField);
    
    // Add other required fields (you may need to get these from the current cart item)
    const userIdField = document.createElement('input');
    userIdField.type = 'hidden';
    userIdField.name = 'user_id';
    userIdField.value = '{{ auth()->id() }}';
    form.appendChild(userIdField);
    
    // Submit form
    document.body.appendChild(form);
    form.submit();
}
</script>
@endpush
