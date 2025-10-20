@extends('store/layouts.app')
@section('title', 'Store - checkout')
@section('content')

    @php
        // Use real cart items passed from controller. If none exist, default to empty collection.
        $cartItems = $cartItems ?? collect();

        // Calculate subtotal from cart items (use discounted price if available)
        $subtotal = 0;
        foreach ($cartItems as $item) {
            $price = $item->product->discounted_price ?? $item->product->original_price;
            $subtotal += $price * $item->quantity;
        }

        $shipping = $cartItems->count() > 0 ? 10 : 0;

        // Apply coupon discount if available
        $discount = 0;
        if (session('coupon_discount')) {
            $discount = session('coupon_discount');
        } elseif (session('discount_amount')) {
            $discount = session('discount_amount');
        }

        $total = max(0, $subtotal - $discount) + $shipping;
        // Normalize incoming address variables: prefer $address, then $addr, else null
        $addressVar = $address ?? null;
        // Determine update mode from presence of an existing address id (server-driven)
        $isUpdate = optional($addressVar)->id ? true : false;
    @endphp

    <!-- Checkout Start -->
    <div class="container-fluid pt-5">
        <div class="row px-xl-5">
            <div class="col-lg-8">
                {{-- Billing Address --}}
                <div class="mb-4">
                    <h4 class="font-weight-semi-bold mb-4">Billing Address</h4>

                    {{-- Flash messages --}}
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    {{-- Validation errors (global) --}}
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form
                        action="{{ $isUpdate && optional($addressVar)->id ? route('store.address.update', optional($addressVar)->id) : route('store.address.save') }}"
                        method="POST">
                        @csrf
                        @if($isUpdate)
                            @method('PUT')
                        @endif
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label>Name</label>
                                <input name="name" class="form-control" type="text"
                                    value="{{ old('name', optional($addressVar)->name ?? '') }}" required>
                                @if($errors->has('name'))<small
                                class="text-danger">{{ $errors->first('name') }}</small>@endif
                            </div>
                            <div class="col-md-6 form-group">
                                <label>E-mail</label>
                                <input name="email" class="form-control" type="email"
                                    value="{{ old('email', optional($addressVar)->email ?? '') }}" required>
                                @if($errors->has('email'))<small
                                class="text-danger">{{ $errors->first('email') }}</small>@endif
                            </div>
                            <div class="col-md-6 form-group">
                                <label>Country Code</label>
                                <input name="country_code" class="form-control" type="text"
                                    value="{{ old('country_code', optional($addressVar)->country_code ?? '') }}" required>
                                @if($errors->has('country_code'))<small
                                class="text-danger">{{ $errors->first('country_code') }}</small>@endif
                            </div>
                            <div class="col-md-6 form-group">
                                <label>Mobile No</label>
                                <input name="phone" class="form-control" type="text"
                                    value="{{ old('phone', optional($addressVar)->phone ?? '') }}" required>
                                @if($errors->has('phone'))<small
                                class="text-danger">{{ $errors->first('phone') }}</small>@endif
                            </div>
                            <div class="col-md-6 form-group">
                                <label>Door Number</label>
                                <input name="door_no" class="form-control" type="text"
                                    value="{{ old('door_no', optional($addressVar)->door_no ?? '') }}" required>
                                @if($errors->has('door_no'))<small
                                class="text-danger">{{ $errors->first('door_no') }}</small>@endif
                            </div>
                            <div class="col-md-6 form-group">
                                <label>Street</label>
                                <input name="street" class="form-control" type="text"
                                    value="{{ old('street', optional($addressVar)->street ?? '') }}" required>
                                @if($errors->has('street'))<small
                                class="text-danger">{{ $errors->first('street') }}</small>@endif
                            </div>
                            <div class="col-md-6 form-group">
                                <label>City</label>
                                <input name="city" class="form-control" type="text"
                                    value="{{ old('city', optional($addressVar)->city ?? '') }}" required>
                                @if($errors->has('city'))<small
                                class="text-danger">{{ $errors->first('city') }}</small>@endif
                            </div>
                            <div class="col-md-6 form-group">
                                <label>State</label>
                                <input name="state" class="form-control" type="text"
                                    value="{{ old('state', optional($addressVar)->state ?? '') }}" required>
                                @if($errors->has('state'))<small
                                class="text-danger">{{ $errors->first('state') }}</small>@endif
                            </div>
                            <div class="col-md-6 form-group">
                                <label>Country</label>
                                <input name="country" class="form-control" type="text"
                                    value="{{ old('country', optional($addressVar)->country ?? '') }}" required>
                                @if($errors->has('country'))<small
                                class="text-danger">{{ $errors->first('country') }}</small>@endif
                            </div>
                            <div class="col-md-6 form-group">
                                <label>ZIP Code</label>
                                <input name="zip_code" class="form-control" type="text"
                                    value="{{ old('zip_code', optional($addressVar)->zip_code ?? '') }}" required>
                                @if($errors->has('zip_code'))<small
                                class="text-danger">{{ $errors->first('zip_code') }}</small>@endif
                            </div>
                        </div>
                        <div class="form-group">
                            <button type="submit"
                                class="btn btn-primary">{{ $isUpdate && optional($addressVar)->id ? 'Update Address' : 'Save Address' }}</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="col-lg-4">
                {{-- Order Total --}}
                <div class="card border-secondary mb-5">
                    <div class="card-header bg-secondary border-0">
                        <h4 class="font-weight-semi-bold m-0">Order Total</h4>
                    </div>
                    <div class="card-body">
                        <h5 class="font-weight-medium mb-3">Products</h5>

                        @forelse ($cartItems as $item)
                            @php
                                $price = $item->product->discounted_price ?? $item->product->original_price;
                            @endphp
                            <div class="d-flex justify-content-between">
                                <p>{{ $item->product->name }} x {{ $item->quantity }}</p>
                                <p>₹{{ number_format($price * $item->quantity, 2) }}</p>
                            </div>
                        @empty
                            <div class="text-muted">No items in your cart.</div>
                        @endforelse

                        <hr class="mt-0">
                        <div class="d-flex justify-content-between mb-3 pt-1">
                            <h6 class="font-weight-medium">Subtotal</h6>
                            <h6 class="font-weight-medium">₹{{ number_format($subtotal, 2) }}</h6>
                        </div>

                        {{-- Discount display (shown only when coupon is applied via session) --}}
                        @php
                            $discount = session('discount_amount') ?? session('coupon_discount') ?? 0;
                        @endphp

                        @if(session('coupon_code') && $discount > 0)
                            <div class="d-flex justify-content-between mb-3">
                                <h6 class="font-weight-medium text-success">
                                    Discount
                                </h6>
                                <h6 class="font-weight-medium text-success">-₹{{ number_format($discount, 2) }}</h6>
                            </div>
                        @endif

                        <div class="d-flex justify-content-between mb-2">
                            <h6 class="font-weight-medium">Shipping</h6>
                            <h6 class="font-weight-medium">+₹{{ number_format($shipping, 2) }}</h6>
                        </div>

                        @if(session('coupon_code') && $discount > 0)
                            <div class="border-top pt-2 mt-2">
                                <div class="alert alert-success p-2 mb-2">
                                    <div class="d-flex align-items-center">
                                        <div class="mr-2">
                                            <i class="fa fa-tags fa-lg"></i>
                                        </div>
                                        <div>
                                            <strong>{{ session('coupon_code') }} applied!</strong>
                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span class="text-muted">Calculation:</span>
                                    <span class="text-muted small">
                                        ₹{{ number_format($subtotal, 2) }} -
                                        ₹{{ number_format($discount, 2) }} +
                                        ₹{{ number_format($shipping, 2) }}
                                    </span>
                                </div>
                            </div>
                        @endif
                    </div>
                    <div class="card-footer border-secondary bg-transparent">
                        <div class="d-flex justify-content-between mt-2">
                            <h5 class="font-weight-bold">Total</h5>
                            <h5 class="font-weight-bold">₹{{ number_format($total, 2) }}</h5>
                        </div>
                    </div>
                </div>

                {{-- Payment --}}
                <div class="card border-secondary mb-5">
                    <div class="card-header bg-secondary border-0">
                        <h4 class="font-weight-semi-bold m-0">Payment</h4>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('store.placeorder') }}">
                            @csrf
                            {{-- Use existing address id if available --}}
                            <input type="hidden" name="address_id" value="{{ optional($addressVar)->id }}">
                            
                            @if(session('coupon_code') && (session('coupon_discount') || session('discount_amount')))
                                <input type="hidden" name="coupon_code" value="{{ session('coupon_code') }}">
                            @endif
                            
                            <div class="form-group">
                                <div class="custom-control custom-radio">
                                    <input type="radio" class="custom-control-input" name="payment_method" value="paypal" id="paypal" required>
                                    <label class="custom-control-label" for="paypal">Paypal</label>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="custom-control custom-radio">
                                    <input type="radio" class="custom-control-input" name="payment_method" value="check" id="directcheck">
                                    <label class="custom-control-label" for="directcheck">Direct Check</label>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="custom-control custom-radio">
                                    <input type="radio" class="custom-control-input" name="payment_method" value="bank" id="banktransfer">
                                    <label class="custom-control-label" for="banktransfer">Bank Transfer</label>
                                </div>
                            </div>
                            
                            <button type="submit" class="btn btn-lg btn-block btn-primary font-weight-bold my-3 py-3">Place Order</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Checkout End -->

@endsection

@push('scripts')
    <script>
        (function () {
            // Only run if there's an existing saved address (server populated $isUpdate)
            var isUpdate = {{ isset($isUpdate) && $isUpdate ? 'true' : 'false' }};
            if (!isUpdate) return;

            var form = document.querySelector('form[action*="address"]');
            if (!form) return;

            // Collect the input fields we care about
            var fields = Array.from(form.querySelectorAll('input[name]'))
                .filter(function (i) { return ['_token', '_method'].indexOf(i.name) === -1; });

            // Save original values so we can compare / revert
            var original = {};
            fields.forEach(function (f) { original[f.name] = f.value || ''; });

            var banner = document.getElementById('address-update-banner');
            var saveBtn = document.getElementById('address-save-btn');
            var cancelBtn = document.getElementById('address-cancel-btn');

            function hasChanged() {
                return fields.some(function (f) { return (f.value || '') !== (original[f.name] || ''); });
            }

            function showBanner() {
                if (banner) banner.classList.remove('d-none');
            }
            function hideBanner() {
                if (banner) banner.classList.add('d-none');
            }

            // Listen for input changes
            fields.forEach(function (f) {
                f.addEventListener('input', function () {
                    if (hasChanged()) showBanner(); else hideBanner();
                });
            });

            // On save: submit form to update route (form already points to update when isUpdate true)
            if (saveBtn) {
                saveBtn.addEventListener('click', function (e) {
                    e.preventDefault();
                    // Optionally show a small confirmation
                    if (confirm('Update saved address with the changes you made?')) {
                        form.submit();
                    }
                });
            }

            // On cancel: revert fields to original values and hide banner
            if (cancelBtn) {
                cancelBtn.addEventListener('click', function (e) {
                    e.preventDefault();
                    fields.forEach(function (f) { f.value = original[f.name] || ''; });
                    hideBanner();
                });
            }
        })();
    </script>
@endpush