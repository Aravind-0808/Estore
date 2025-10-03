@extends('store/layouts.app')
@section('title', 'Store - Shop')
@section('content')

    @php
        $filters = [
            'price' => [
                ["label" => "All Price"],
                ["label" => "$0 - $100"],
                ["label" => "$100 - $200"],
                ["label" => "$200 - $300"],
                ["label" => "$300 - $400"],
                ["label" => "$400 - $500"],
            ],

            'brand' => array_merge(
                [
                    ["label" => "All Brands"]
                ],
                $brands->map(function ($brand) {
                    return ["label" => $brand->name];
                })->toArray()
            ),

            'category' => array_merge(
                [
                    ["label" => "All Categories"]
                ],
                $categories->map(function ($category) {
                    return ["label" => $category->name];
                })->toArray()
            ),
        ];

    @endphp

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

                @foreach(['price' => 'Filter by price', 'brand' => 'Filter by brand', 'category' => 'Filter by category'] as $key => $title)
                    <div class="border-bottom mb-4 pb-4">
                        <h5 class="font-weight-semi-bold mb-4">{{ $title }}</h5>
                        <form>
                            @foreach($filters[$key] as $index => $filter)
                                <div class="custom-control custom-checkbox d-flex align-items-center justify-content-between mb-3">
                                    <input type="checkbox" class="custom-control-input" {{ $index === 0 ? 'checked' : '' }}
                                        id="{{ $key . '-' . $index }}">
                                    <label class="custom-control-label"
                                        for="{{ $key . '-' . $index }}">{{ $filter['label'] }}</label>
                                </div>
                            @endforeach
                        </form>
                    </div>
                @endforeach

            </div>
            <!-- Shop Sidebar End -->

            <!-- Shop Product Start -->
            <div class="col-lg-9 col-md-12">
                <div class="row pb-3">
                    <div class="col-12 pb-1">
                        <div class="d-flex align-items-center justify-content-between mb-4">
                            <div class="search-filter-container w-100">
                                <form action="" class="w-100">
                                    <div class="input-group">
                                        <input type="text" class="form-control" placeholder="Search by name">
                                        <div class="input-group-append">
                                            <span class="input-group-text bg-transparent text-primary">
                                                <i class="fa fa-search"></i>
                                            </span>
                                        </div>
                                    </div>
                                </form>
                                <button
                                    class="btt input-group-text bg-transparent text-primary filter-toggle-btn border-none"
                                    id="filterToggleBtn">
                                    <i class="fa fa-filter"></i>
                                </button>
                            </div>
                            <div class="dropdown ml-4 d-none d-md-block">
                                <button class="btn border dropdown-toggle" type="button" id="triggerId"
                                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    Sort by
                                </button>
                                <div class="dropdown-menu dropdown-menu-right" aria-labelledby="triggerId">
                                    <a class="dropdown-item" href="#">Latest</a>
                                    <a class="dropdown-item" href="#">Popularity</a>
                                    <a class="dropdown-item" href="#">Best Rating</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    @foreach($products as $product)
                        <div class="col-lg-4 col-md-6 col-sm-12 pb-1">
                            <div class="card product-item border-0 mb-4">
                                <span class="badge badge-primary text-white position-absolute"
                                    style="top: 10px; z-index:100; right: 10px; font-size: 0.85rem; padding: 5px 8px;">
                                    10% OFF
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
                                    <a href="/cart" class="btn btn-sm text-dark p-0"><i
                                            class="fas fa-shopping-cart text-primary mr-1"></i>Add To Cart</a>
                                </div>
                            </div>
                        </div>
                    @endforeach

                    <!-- Pagination -->
                    <div class="col-12 pb-1">
                        <nav aria-label="Page navigation">
                            <ul class="pagination justify-content-center mb-3">
                                <li class="page-item disabled">
                                    <a class="page-link" href="#" aria-label="Previous">
                                        <span aria-hidden="true">&laquo;</span>
                                        <span class="sr-only">Previous</span>
                                    </a>
                                </li>
                                <li class="page-item active"><a class="page-link" href="#">1</a></li>
                                <li class="page-item"><a class="page-link" href="#">2</a></li>
                                <li class="page-item"><a class="page-link" href="#">3</a></li>
                                <li class="page-item">
                                    <a class="page-link" href="#" aria-label="Next">
                                        <span aria-hidden="true">&raquo;</span>
                                        <span class="sr-only">Next</span>
                                    </a>
                                </li>
                            </ul>
                        </nav>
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