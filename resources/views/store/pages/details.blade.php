@extends('store/layouts.app')
@section('title', 'Store - Details')
@section('content')

    @php
        $images = array_merge([$product->primary_img_url], array_values(json_decode($product->secondary_img_url_json, true) ?? []));
    @endphp

    <!-- Shop Detail Start -->
    <div class="container-fluid py-5">
        <div class="row px-xl-5">
            <!-- Product Images -->
            <div class="col-lg-6 pb-5">
                <div id="product-carousel" class="carousel slide" data-ride="carousel">
                    <div class="carousel-inner border rounded">
                        @foreach ($images as $i => $img)
                            <div class="carousel-item {{ $i == 0 ? 'active' : '' }}">
                                <img class="w-100" style="height: 450px; object-fit: cover;"
                                    src="{{ asset('./storage/' . $img) }}" alt="{{ $product->name }}">
                            </div>
                        @endforeach
                    </div>
                    @if(count($images) > 1)
                        <a class="carousel-control-prev" href="#product-carousel" data-slide="prev">
                            <i class="fa fa-2x fa-angle-left text-dark"></i>
                        </a>
                        <a class="carousel-control-next" href="#product-carousel" data-slide="next">
                            <i class="fa fa-2x fa-angle-right text-dark"></i>
                        </a>
                    @endif
                </div>
            </div>

            <!-- Product Details -->
            <div class="col-lg-6 pb-5 pl-lg-4">
                <h2 class="font-weight-bold mb-3">{{ $product->name }}</h2>
                <div class="mb-4">
                    @if($product->original_price > $product->discounted_price)
                        <span class="text-muted mr-2"><del>₹{{ number_format($product->original_price, 2) }}</del></span>
                    @endif
                    <h3 class="font-weight-bold text-primary d-inline">₹{{ number_format($product->discounted_price, 2) }}
                    </h3>
                </div>
                <p class="mb-4 text-muted">{{ $product->short_description }}</p>

                <!-- Sizes -->
                <div class="mb-4">
                    <h6 class="font-weight-bold mb-2">Size:</h6>
                    <div id="size-options">
                        @foreach ($sizes as $i => $size)
                            <div class="custom-control custom-radio custom-control-inline">
                                @if(isset($variantMatrix[$size]) && count($variantMatrix[$size]))
                                    <input type="radio" class="custom-control-input size-radio" id="size-{{ $i }}" name="size"
                                        value="{{ $size }}" {{ $i == 0 ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="size-{{ $i }}">{{ $size }}</label>
                                @else
                                    <input type="radio" class="custom-control-input" id="size-{{ $i }}" name="size" value="{{ $size }}" disabled>
                                    <label class="custom-control-label text-muted" for="size-{{ $i }}">{{ $size }} <small class="text-muted" style="font-size:0.75em;">(Not available)</small></label>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Colors -->
                <div class="mb-4">
                    <h6 class="font-weight-bold mb-2">Color:</h6>
                    <div id="color-options"></div>
                </div>

                <div class="mb-4">
                    <small class="text-muted"><i class="fas fa-box mr-1"></i>Stock: <span id="stock-display">Select
                            variant</span></small>
                </div>

                <!-- Quantity + Add to cart -->
                <div class="d-flex align-items-center mb-4 pt-2">
                    <div class="input-group quantity mr-3" style="width: 130px;">
                        <div class="input-group-btn">
                            <button class="btn btn-primary btn-minus"><i class="fa fa-minus"></i></button>
                        </div>
                        <input type="text" class="form-control bg-secondary text-center" value="1">
                        <div class="input-group-btn">
                            <button class="btn btn-primary btn-plus"><i class="fa fa-plus"></i></button>
                        </div>
                    </div>
                    <form action="{{ route('carts.store') }}" method="POST">
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <input type="hidden" name="quantity" value="1" id="quantity-input">
                        <input type="hidden" name="variant_id" value="" id="variant-input">
                        @csrf
                        <button class="btn btn-primary px-3" id="add-to-cart-btn"><i class="fa fa-shopping-cart mr-1"></i> Add To Cart</button>
                    </form>
                </div>

            </div>
        </div>

        <!-- Description -->
        @if($product->long_description)
            <div class="row px-xl-5 mt-4">
                <div class="col">
                    <div class="border-top pt-4">
                        <h4 class="mb-3">Product Description</h4>
                        <p>{{ $product->long_description }}</p>
                    </div>
                </div>
            </div>
        @endif

    </div>
    <!-- Shop Detail End -->

@endsection

@push('scripts')
    <script>
        // Disable Add to Cart if no valid variant
        function updateAddToCartButton() {
            const btn = document.getElementById('add-to-cart-btn');
            const size = document.querySelector('.size-radio:checked')?.value;
            const color = document.querySelector('.color-radio:checked')?.value;
            if (size && color && variantMatrix[size] && variantMatrix[size][color]) {
                const stock = parseInt(variantMatrix[size][color].stock);
                btn.disabled = stock < 1;
                btn.style.opacity = stock < 1 ? 0.6 : 1;
                btn.style.cursor = stock < 1 ? 'not-allowed' : 'pointer';
                btn.innerHTML = stock < 1 ? '<i class="fa fa-shopping-cart mr-1"></i> Out of Stock' : '<i class="fa fa-shopping-cart mr-1"></i> Add To Cart';
            } else {
                btn.disabled = true;
                btn.style.opacity = 0.6;
                btn.style.cursor = 'not-allowed';
                btn.innerHTML = '<i class="fa fa-shopping-cart mr-1"></i> Add To Cart';
            }
        }

        // Attach to color and size changes
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.size-radio').forEach(radio => radio.addEventListener('change', updateAddToCartButton));
            document.addEventListener('change', function(e) {
                if (e.target.classList.contains('color-radio')) updateAddToCartButton();
            });
            updateAddToCartButton();
        });
        // Variant matrix from controller: { size: { color: {id, stock, color, size} } }
        const variantMatrix = @json($variantMatrix);
        const colorContainer = document.getElementById('color-options');
        const stockDisplay = document.getElementById('stock-display');

        function renderColors(size) {
            colorContainer.innerHTML = '';
            if (!variantMatrix[size]) {
                colorContainer.innerHTML = '<span class="text-muted">Not available</span>';
                stockDisplay.textContent = 'Unavailable';
                updateAddToCartButton();
                return;
            }
            let first = true;
            Object.keys(variantMatrix[size]).forEach((color, idx) => {
                const variant = variantMatrix[size][color];
                const id = `color-${idx}`;
                const div = document.createElement('div');
                div.className = 'custom-control custom-radio custom-control-inline';
                if (variant.stock > 0) {
                    div.innerHTML = `
                        <input type="radio" class="custom-control-input color-radio" id="${id}" name="color" value="${color}" ${first ? 'checked' : ''} data-stock="${variant.stock}">
                        <label class="custom-control-label" for="${id}">${color}</label>
                    `;
                    if (first) first = false;
                } else {
                    div.innerHTML = `
                        <input type="radio" class="custom-control-input" id="${id}" name="color" value="${color}" disabled>
                        <label class="custom-control-label text-muted" for="${id}">${color} <span style='font-size:0.85em;'>(Not available)</span></label>
                    `;
                }
                colorContainer.appendChild(div);
            });
            attachColorListeners();
            updateStock();
        }

        function attachColorListeners() {
            document.querySelectorAll('.color-radio').forEach(r => r.addEventListener('change', updateStock));
        }

        function updateStock() {
            const size = document.querySelector('.size-radio:checked')?.value;
            const color = document.querySelector('.color-radio:checked')?.value;
            const variantInput = document.getElementById('variant-input');
            
            if (size && color && variantMatrix[size] && variantMatrix[size][color]) {
                const variant = variantMatrix[size][color];
                stockDisplay.textContent = variant.stock;
                variantInput.value = variant.id; // Update the hidden variant_id input
            } else {
                stockDisplay.textContent = 'Select variant';
                variantInput.value = ''; // Clear variant_id if no valid selection
            }
        }

        // Size change
        document.querySelectorAll('.size-radio').forEach(radio => radio.addEventListener('change', e => renderColors(e.target.value)));

        // Quantity controls
        const quantityInput = document.querySelector('.quantity input[type="text"]');
        const hiddenQuantityInput = document.getElementById('quantity-input');
        const minusBtn = document.querySelector('.btn-minus');
        const plusBtn = document.querySelector('.btn-plus');

        // Function to update both inputs
        function updateQuantityInputs(value) {
            quantityInput.value = value;
            hiddenQuantityInput.value = value;
        }

        // Decrease quantity
        minusBtn.addEventListener('click', function () {
            let currentValue = parseInt(quantityInput.value);
            if (currentValue > 1) {
                updateQuantityInputs(currentValue - 1);
            }
        });

        // Increase quantity
        plusBtn.addEventListener('click', function () {
            let currentValue = parseInt(quantityInput.value);
            let maxStock = getCurrentStock();
            if (currentValue < maxStock) {
                updateQuantityInputs(currentValue + 1);
            }
        });

        // Get current stock for selected variant
        function getCurrentStock() {
            const size = document.querySelector('.size-radio:checked')?.value;
            const color = document.querySelector('.color-radio:checked')?.value;
            if (size && color && variantMatrix[size] && variantMatrix[size][color]) {
                return parseInt(variantMatrix[size][color].stock);
            }
            return 10; // Default max if no variant selected
        }

        // Validate quantity input
        quantityInput.addEventListener('input', function () {
            let value = parseInt(this.value);
            let maxStock = getCurrentStock();
            if (isNaN(value) || value < 1) {
                updateQuantityInputs(1);
            } else if (value > maxStock) {
                updateQuantityInputs(maxStock);
            } else {
                hiddenQuantityInput.value = value; // Sync the hidden input when typing
            }
        });

        // Initial
        const initialSize = document.querySelector('.size-radio:checked')?.value;
        if (initialSize) { renderColors(initialSize); } else { stockDisplay.textContent = 'No variants'; }
    </script>
@endpush