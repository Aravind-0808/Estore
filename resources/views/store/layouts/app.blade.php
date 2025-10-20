<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <title>@yield('title', 'EShop')</title>
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <!-- Favicon -->
  <link href="{{ asset('store/img/favicon.ico') }}" rel="icon">

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.gstatic.com">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap"
    rel="stylesheet">

  <!-- Font Awesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">

  <!-- Libraries Stylesheet -->
  <link href="{{ asset('lib/owlcarousel/assets/owl.carousel.min.css') }}" rel="stylesheet">
  
  <!-- SweetAlert2 -->
  <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.32/dist/sweetalert2.min.css" rel="stylesheet">

  <!-- Bootstrap & Custom Styles -->
  <link href="{{ asset('store/css/style.css') }}" rel="stylesheet">

  @stack('styles')
</head>

<body>

  {{-- ================= HEADER / NAVBAR ================= --}}
  <div class="container-fluid">
    <div class="row border-top px-xl-5">
      <div class="col-lg-12">
        <nav class="navbar navbar-expand-lg bg-light navbar-light p-3">
          <!-- Brand / Logo -->
          <a href="{{ url('/') }}" class="navbar-brand text-decoration-none">
            <h1 class="m-0 display-5 font-weight-semi-bold">
              <span class="text-primary font-weight-bold border px-3 mr-1">E</span>Shop
            </h1>
          </a>

          <!-- Mobile Toggle -->
          <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarCollapse">
            <span class="navbar-toggler-icon"></span>
          </button>

          <!-- Navbar Links -->
          <div class="collapse navbar-collapse justify-content-center" id="navbarCollapse">
            <ul class="navbar-nav mx-auto">
              <li class="nav-item">
                <a href="{{ route('store.index') }}" class="nav-link {{ Request::is('/') ? 'active' : '' }}">Home</a>
              </li>
              <li class="nav-item">
                <a href="{{ route('store.shop') }}" class="nav-link {{ Request::is('shop') ? 'active' : '' }}">Shop</a>
              </li>
              <li class="nav-item">
                <a href="{{ route('store.cart') }}" class="nav-link {{ Request::is('cart') ? 'active' : '' }}">My Cart</a>
              </li>
              <li class="nav-item">
                <a href="{{ route('store.myorders') }}" class="nav-link {{ Request::is('my-orders*') ? 'active' : '' }}">My Orders</a>
              </li>
              <li class="nav-item">
                <a href="mailto:info@example.com" class="nav-link">Contact</a>
              </li>
            </ul>

            <!-- Login/Register Tab -->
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

  {{-- ================= MAIN CONTENT ================= --}}
  <main>
    @yield('content')
  </main>
  {{-- ================= END MAIN ================= --}}

  {{-- ================= FOOTER ================= --}}
  <div class="container-fluid bg-secondary text-dark mt-5 pt-5">
    <div class="row px-xl-5 pt-5">
      <div class="col-lg-4 col-md-12 mb-5 pr-3 pr-xl-5">
        <a href="{{ url('/') }}" class="text-decoration-none">
          <h1 class="mb-4 display-5 font-weight-semi-bold">
            <span class="text-primary font-weight-bold border border-white px-3 mr-1">E</span>Shop
          </h1>
        </a>
        <p>Dolore erat dolor sit lorem vero amet. Sed sit lorem magna, ipsum no sit erat lorem et magna ipsum dolore
          amet erat.</p>
        <p class="mb-2"><i class="fa fa-map-marker-alt text-primary mr-3"></i>123 Street, New York, USA</p>
        <p class="mb-2"><i class="fa fa-envelope text-primary mr-3"></i>info@example.com</p>
        <p class="mb-0"><i class="fa fa-phone-alt text-primary mr-3"></i>+012 345 67890</p>
      </div>
      <div class="col-lg-8 col-md-12">
        <div class="row">
          <div class="col-md-4 mb-5">
            <h5 class="font-weight-bold text-dark mb-4">Quick Links</h5>
            <div class="d-flex flex-column justify-content-start">
              <a class="text-dark mb-2" href="{{ url('/') }}"><i class="fa fa-angle-right mr-2"></i>Home</a>
              <a class="text-dark mb-2" href="{{ url('/shop') }}"><i class="fa fa-angle-right mr-2"></i>Our Shop</a>
              <a class="text-dark mb-2" href="{{ url('/detail') }}"><i class="fa fa-angle-right mr-2"></i>Shop
                Detail</a>
              <a class="text-dark mb-2" href="{{ url('/cart') }}"><i class="fa fa-angle-right mr-2"></i>Shopping
                Cart</a>
              <a class="text-dark mb-2" href="{{ url('/checkout') }}"><i class="fa fa-angle-right mr-2"></i>Checkout</a>
              <a class="text-dark" href="{{ url('/contact') }}"><i class="fa fa-angle-right mr-2"></i>Contact Us</a>
            </div>
          </div>
          <div class="col-md-4 mb-5">
            <h5 class="font-weight-bold text-dark mb-4">Quick Links</h5>
            <div class="d-flex flex-column justify-content-start">
              <a class="text-dark mb-2" href="{{ url('/') }}"><i class="fa fa-angle-right mr-2"></i>Home</a>
              <a class="text-dark mb-2" href="{{ url('/shop') }}"><i class="fa fa-angle-right mr-2"></i>Our Shop</a>
              <a class="text-dark mb-2" href="{{ url('/detail') }}"><i class="fa fa-angle-right mr-2"></i>Shop
                Detail</a>
              <a class="text-dark mb-2" href="{{ url('/cart') }}"><i class="fa fa-angle-right mr-2"></i>Shopping
                Cart</a>
              <a class="text-dark mb-2" href="{{ url('/checkout') }}"><i class="fa fa-angle-right mr-2"></i>Checkout</a>
              <a class="text-dark" href="{{ url('/contact') }}"><i class="fa fa-angle-right mr-2"></i>Contact Us</a>
            </div>
          </div>
          <div class="col-md-4 mb-5">
            <h5 class="font-weight-bold text-dark mb-4">Newsletter</h5>
            <form action="">
              <div class="form-group">
                <input type="text" class="form-control border-0 py-4" placeholder="Your Name" required="required" />
              </div>
              <div class="form-group">
                <input type="email" class="form-control border-0 py-4" placeholder="Your Email" required="required" />
              </div>
              <div>
                <button class="btn btn-primary btn-block border-0 py-3" type="submit">Subscribe Now</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
    <div class="row border-top border-light mx-xl-5 py-4">
      <div class="col-md-6 px-xl-0">
        <p class="mb-md-0 text-center text-md-left text-dark">
          &copy; All Rights Reserved.
          Designed by Aravind M
        </p>
      </div>
      <div class="col-md-6 px-xl-0 text-center text-md-right">
        <img class="img-fluid" src="{{ asset('store/img/payments.png') }}" alt="">
      </div>
    </div>
  </div>
  {{-- ================= END FOOTER ================= --}}

  <!-- Back to Top -->
  <a href="#" class="btn btn-primary back-to-top"><i class="fa fa-angle-double-up"></i></a>

  <!-- Scripts -->
  <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.bundle.min.js"></script>
  <!-- SweetAlert2 -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.32/dist/sweetalert2.all.min.js"></script>
  <script src="{{ asset('js/main.js') }}"></script>
  
  <!-- SweetAlert Notifications -->
  <script>
    $(document).ready(function() {
      // SweetAlert Toast Configuration
      const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
        didOpen: (toast) => {
          toast.addEventListener('mouseenter', Swal.stopTimer)
          toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
      });
      
      @if(session('success'))
        Toast.fire({
          icon: 'success',
          title: '{{ session('success') }}'
        });
      @endif
      
      @if(session('error'))
        Toast.fire({
          icon: 'error',
          title: '{{ session('error') }}'
        });
      @endif
      
      @if(session('info'))
        Toast.fire({
          icon: 'info',
          title: '{{ session('info') }}'
        });
      @endif
      
      @if(session('warning'))
        Toast.fire({
          icon: 'warning',
          title: '{{ session('warning') }}'
        });
      @endif
    });
  </script>

  @stack('scripts')
</body>

</html>