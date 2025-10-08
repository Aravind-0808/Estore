<div class="container-fluid pt-5">
    <div class="text-center mb-4">
        <h2 class="section-title px-5"><span class="px-2">Trandy Products</span></h2>
    </div>
    <div class="row px-xl-5 pb-3">
        @foreach($products as $product)
            <div class="col-lg-3 col-md-6 col-sm-12 pb-1">
                <div class="card product-item border-0 mb-4">
                    <span class="badge badge-primary text-white position-absolute"
                        style="top: 10px; z-index:100; right: 10px; font-size: 0.85rem; padding: 5px 8px;">
                        {{ round($product->discount_percentage) }}% OFF
                    </span>
                    <div
                        class="card-header product-img position-relative overflow-hidden bg-transparent border p-0 text-center">
                        <img class="img-fluid" style="width: 200px; height: auto;"
                            src="{{ asset('storage/' . $product->primary_img_url) }}" alt="{{ $product->name }}">
                    </div>

                    <div class="card-body border-left border-right text-center p-0 pt-4 pb-3">
                        <h6 class="text-truncate mb-3">{{ $product->name }}</h6>
                        <div class="d-flex justify-content-center">
                            <h6>${{ number_format($product->original_price, 2) }}</h6>
                            <h6 class="text-muted ml-2"><del>${{ number_format($product->discounted_price, 2) }}</del></h6>
                        </div>
                    </div>
                    <div class="card-footer d-flex justify-content-between bg-light border">
                        <a href="{{ route('store.details', $product->id) }}" class="btn btn-sm text-dark p-0">
                            <i class="fas fa-eye text-primary mr-1"></i>View Detail
                        </a>
                        <a href="{{ $product->link }}" class="btn btn-sm text-dark p-0">
                            <i class="fas fa-shopping-cart text-primary mr-1"></i>Add To Cart
                        </a>
                    </div>
                </div>
            </div>
        @endforeach

    </div>
    <div class="text-center mt-4">
        <a href="{{ url('/shop') }}" class="btn-lg text-white btn-primary px-4 py-2">Shop More</a>
    </div>
</div>