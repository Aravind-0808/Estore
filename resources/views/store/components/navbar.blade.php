{{-- ================= HEADER / NAVBAR ================= --}}
<div class="container-fluid">
    <div class="row border-top px-xl-5">
        <div class="col-lg-12">
            <nav class="navbar navbar-expand-lg bg-light navbar-light p-3">
                <!-- Brand -->
                <a href="{{ url('/') }}" class="navbar-brand text-decoration-none d-flex align-items-center">
                    <h1 class="m-0 display-5 font-weight-semi-bold">
                        <span class="text-primary font-weight-bold border px-3 mr-1">E</span>Shop
                    </h1>
                </a>

                <!-- Toggle -->
                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarCollapse">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <!-- Navbar Content -->
                <div class="collapse navbar-collapse justify-content-between" id="navbarCollapse">
                    <!-- Centered Links -->
                    <ul class="navbar-nav mx-auto text-center">
                        <li class="nav-item">
                            <a href="{{ route('store.index') }}"
                                class="nav-link {{ Request::is('/') ? 'active' : '' }}">Home</a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('store.shop') }}"
                                class="nav-link {{ Request::is('shop') ? 'active' : '' }}">Shop</a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('store.cart') }}"
                                class="nav-link {{ Request::is('cart') ? 'active' : '' }}">My Cart</a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('store.myorders') }}"
                                class="nav-link {{ Request::is('my-orders*') ? 'active' : '' }}">My Orders</a>
                        </li>
                        <li class="nav-item">
                            <a href="mailto:info@example.com" class="nav-link">Contact</a>
                        </li>
                    </ul>

                    <!-- Right Side Buttons -->
                    <div class="navbar-nav ml-auto py-0">
                        @guest
                            <a href="{{ route('login') }}" class="btn btn-outline-primary mr-2">Login</a>
                            <a href="{{ route('register') }}" class="btn btn-primary text-white">Register</a>
                        @else
                            <a href="#" class="btn btn-primary text-white"
                                onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                Logout
                            </a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                @csrf
                            </form>
                        @endguest
                    </div>
                </div>
            </nav>
        </div>
    </div>
</div>
{{-- ================= END HEADER ================= --}}