<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'EShop – Account')</title>

    <link rel="icon" href="{{ asset('store/img/favicon.ico') }}">
    <!-- Font Awesome (icons used in forms) -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <!-- Store base styles (for variables/colors) -->
    <link rel="stylesheet" href="{{ asset('store/css/style.css') }}">
    <!-- Auth page custom styles -->
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
    @stack('styles')
    <style>
      body{font-family:'Poppins',sans-serif}
    </style>
  </head>
  <body>
 

    @yield('content')

  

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
