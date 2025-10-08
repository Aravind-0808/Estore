@extends('store/layouts.app')
@section('title', 'Store - Shop')
@section('content')

    <!-- Filter form will submit GET parameters for filtering -->

    <style>
        .filter-toggle-btn {
            display: none;
        }

        @media (max-width: 991px) {
            .filter-toggle-btn {
                display: flex;
                align-items: center;
                justify-content: center;
                height: 38px;
                width: 38px;
                margin-left: 10px;
            }

            .shop-sidebar {
                position: fixed;
                top: 0;
                left: -300px;
                width: 280px;
                height: 100%;
                overflow-y: auto;
                background: white;
                z-index: 1000;
                padding: 20px;
                transition: all 0.3s ease;
                box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
            }

            .shop-sidebar.active {
                left: 0;
            }

            .sidebar-overlay {
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(0, 0, 0, 0.5);
                z-index: 999;
                display: none;
            }

            .sidebar-overlay.active {
                display: block;
            }

            .close-sidebar {
                position: absolute;
                top: 15px;
                right: 15px;
                font-size: 24px;
                cursor: pointer;
            }

            .search-filter-container {
                display: flex;
                align-items: center;
            }
        }
    </style>

    <!-- Shop Start -->
    <div class="container-fluid pt-5">
        <div class="row px-xl-5">
            <!-- Overlay for mobile -->
            <div class="sidebar-overlay" id="sidebarOverlay"></div>

            <!-- Shop Sidebar Start -->
            <div class="col-lg-3 col-md-12 shop-sidebar" id="shopSidebar">
                <span class="close-sidebar d-lg-none" id="closeSidebar">&times;</span>

                <form method="GET" action="{{ route('store.shop') }}">
                    <!-- Price Filter -->
                    <div class="border-bottom mb-4 pb-4">
                        <h5 class="font-weight-semi-bold mb-4">Filter by price</h5>
                        @php
                            $priceRanges = [
                                ['label' => 'All Price', 'from' => null, 'to' => null],
                                ['label' => '$0 - $100', 'from' => 0, 'to' => 100],
                                ['label' => '$100 - $200', 'from' => 100, 'to' => 200],
                                ['label' => '$200 - $300', 'from' => 200, 'to' => 300],
                                ['label' => '$300 - $400', 'from' => 300, 'to' => 400],
                                ['label' => '$400 - $500', 'from' => 400, 'to' => 500],
                            ];
                            $selectedPrice = request('price_range', '');
                        @endphp
                        @foreach($priceRanges as $i => $range)
                            <div class="custom-control custom-checkbox d-flex align-items-center justify-content-between mb-3">
                                <input type="radio" class="custom-control-input" name="price_range" id="price-{{ $i }}" value="{{ $i }}" {{ $selectedPrice == $i ? 'checked' : ($i === 0 && $selectedPrice === '' ? 'checked' : '') }}>
                                <label class="custom-control-label" for="price-{{ $i }}">{{ $range['label'] }}</label>
                            </div>
                        @endforeach
                    </div>

                    <!-- Brand Filter -->
                    <div class="border-bottom mb-4 pb-4">
                        <h5 class="font-weight-semi-bold mb-4">Filter by brand</h5>
                        @foreach($brands as $brand)
                            <div class="custom-control custom-checkbox d-flex align-items-center justify-content-between mb-3">
                                <input type="radio" class="custom-control-input" name="brand_id" id="brand-{{ $brand->id }}" value="{{ $brand->id }}" {{ request('brand_id') == $brand->id ? 'checked' : '' }}>
                                <label class="custom-control-label" for="brand-{{ $brand->id }}">{{ $brand->name }}</label>
                            </div>
                        @endforeach
                        <div class="custom-control custom-checkbox d-flex align-items-center justify-content-between mb-3">
                            <input type="radio" class="custom-control-input" name="brand_id" id="brand-all" value="" {{ request('brand_id') == '' ? 'checked' : '' }}>
                            <label class="custom-control-label" for="brand-all">All Brands</label>
                        </div>
                    </div>

                    <!-- Category Filter -->
                    <div class="border-bottom mb-4 pb-4">
                        <h5 class="font-weight-semi-bold mb-4">Filter by category</h5>
                        @foreach($categories as $category)
                            <div class="custom-control custom-checkbox d-flex align-items-center justify-content-between mb-3">
                                <input type="radio" class="custom-control-input" name="category_id" id="category-{{ $category->id }}" value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'checked' : '' }}>
                                <label class="custom-control-label" for="category-{{ $category->id }}">{{ $category->name }}</label>
                            </div>
                        @endforeach
                        <div class="custom-control custom-checkbox d-flex align-items-center justify-content-between mb-3">
                            <input type="radio" class="custom-control-input" name="category_id" id="category-all" value="" {{ request('category_id') == '' ? 'checked' : '' }}>
                            <label class="custom-control-label" for="category-all">All Categories</label>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Apply Filters</button>
                </form>

            </div>
            <!-- Shop Sidebar End -->

            <!-- Shop Product Start -->
            <div class="col-lg-9 col-md-12">
                <div class="row pb-3">
                    <div class="col-12 pb-1">
                        <div class="d-flex align-items-center justify-content-between mb-4">
                            <div class="search-filter-container w-100">
                                <form action="{{ route('store.shop') }}" method="GET" class="w-100">
                                    <div class="input-group">
                                        <input type="text" name="search" class="form-control" placeholder="Search" value="{{ request('search') }}">
                                        <div class="input-group-append">
                                            <button class="btn input-group-text bg-transparent text-primary" type="submit">
                                                <i class="fa fa-search"></i>
                                            </button>
                                        </div>
                                        @foreach(request()->except('search', 'page') as $key => $val)
                                            <input type="hidden" name="{{ $key }}" value="{{ $val }}">
                                        @endforeach
                                    </div>
                                </form>
                                <button
                                    class="btn input-group-text bg-transparent text-primary filter-toggle-btn border-none"
                                    id="filterToggleBtn">
                                    <i class="fa fa-filter"></i>
                                </button>
                            </div>
                        </div>
                    </div>


                    @if($products->count())
                        @foreach($products as $product)
                            <div class="col-lg-4 col-md-6 col-sm-12 pb-1">
                                <div class="card product-item border-0 mb-4">
                                    <span class="badge badge-primary text-white position-absolute"
                                        style="top: 10px; z-index:100; right: 10px; font-size: 0.85rem; padding: 5px 8px;">
                                        {{  round($product->discount_percentage)}} % OFF
                                    </span>
                                    <div
                                        class="card-header product-img position-relative overflow-hidden bg-transparent border p-0 text-center">
                                        <img class="img-fluid" style="width: 200px; height: auto;"
                                            src="{{ asset('storage/' . $product->primary_img_url) }}" alt="{{ $product->name }}">
                                    </div>
                                    <div class="card-body border-left border-right text-center p-0 pt-4 pb-3">
                                        <h6 class="text-truncate mb-3">{{ $product->name }}</h6>
                                        <div class="d-flex justify-content-center">
                                            <h6>${{ $product->original_price }}</h6>
                                            <h6 class="text-muted ml-2"><del>${{ $product->discounted_price}}</del></h6>
                                        </div>
                                    </div>
                                    <div class="card-footer d-flex justify-content-between bg-light border">
                                        <a href="{{ route('store.details', $product->id) }}" class="btn btn-sm text-dark p-0"><i
                                                class="fas fa-eye text-primary mr-1"></i>View Detail</a>
                                        @if($product->stock > 0)
                                            <a href="/cart" class="btn btn-sm text-dark p-0"><i
                                                    class="fas fa-shopping-cart text-primary mr-1"></i>Add To Cart</a>
                                        @else
                                            <button class="btn btn-sm text-dark p-0" disabled style="opacity:0.6;cursor:not-allowed;">
                                                <i class="fas fa-shopping-cart text-secondary mr-1"></i>Out of Stock
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="col-12 text-center py-5 mt-5">
                            <img src="https://cdn-icons-png.flaticon.com/512/4076/4076549.png" alt="No products found" style="width:120px;opacity:0.7;">
                            <h3 class="mt-4 mb-2 text-secondary">No products found</h3>
                            <p class="mb-4">Try adjusting your filters or <a href="{{ route('store.shop') }}">reset all filters</a> to see more products.</p>
                            <a href="{{ url('/shop') }}" class="btn btn-primary px-4 py-2">Back to Shop</a>
                        </div>
                    @endif

                    <!-- Pagination -->
                    <div class="col-12 pb-1">
                        @if ($products->lastPage() > 1)
                            <nav>
                                <ul class="pagination justify-content-center">
                                    <li class="page-item {{ $products->onFirstPage() ? 'disabled' : '' }}">
                                        <a class="page-link" href="{{ $products->previousPageUrl() }}" tabindex="-1">&laquo; Previous</a>
                                    </li>
                                    @for ($i = 1; $i <= $products->lastPage(); $i++)
                                        <li class="page-item {{ $products->currentPage() == $i ? 'active' : '' }}">
                                            <a class="page-link" href="{{ $products->url($i) }}">{{ $i }}</a>
                                        </li>
                                    @endfor
                                    <li class="page-item {{ !$products->hasMorePages() ? 'disabled' : '' }}">
                                        <a class="page-link" href="{{ $products->nextPageUrl() }}">Next &raquo;</a>
                                    </li>
                                </ul>
                            </nav>
                        @endif
                    </div>

                </div>
            </div>
            <!-- Shop Product End -->
        </div>
    </div>
    <!-- Shop End -->

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const filterToggleBtn = document.getElementById('filterToggleBtn');
            const closeSidebar = document.getElementById('closeSidebar');
            const sidebarOverlay = document.getElementById('sidebarOverlay');
            const shopSidebar = document.getElementById('shopSidebar');

            filterToggleBtn.addEventListener('click', function () {
                shopSidebar.classList.add('active');
                sidebarOverlay.classList.add('active');
                document.body.style.overflow = 'hidden';
            });

            function closeFilterSidebar() {
                shopSidebar.classList.remove('active');
                sidebarOverlay.classList.remove('active');
                document.body.style.overflow = 'auto';
            }

            closeSidebar.addEventListener('click', closeFilterSidebar);
            sidebarOverlay.addEventListener('click', closeFilterSidebar);

            // Update button icon based on sidebar state
            const observer = new MutationObserver(function (mutations) {
                mutations.forEach(function (mutation) {
                    if (mutation.attributeName === 'class') {
                        const isActive = shopSidebar.classList.contains('active');
                        filterToggleBtn.innerHTML = isActive ?
                            '<i class="fa fa-times"></i>' :
                            '<i class="fa fa-filter"></i>';
                    }
                });
            });

            observer.observe(shopSidebar, { attributes: true });
        });
    </script>

@endsection