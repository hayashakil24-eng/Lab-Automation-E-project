<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Index - Active Bootstrap Template</title>
  <meta name="description" content="">
  <meta name="keywords" content="">

  <!-- Favicons -->
  <link href="{{ asset('img/favicon.png') }}" rel="icon">
  <link href="{{ asset('img/apple-touch-icon.png') }}" rel="apple-touch-icon">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
  <link href="{{ asset('vendor/aos/aos.css') }}" rel="stylesheet">
  <link href="{{ asset('vendor/swiper/swiper-bundle.min.css') }}" rel="stylesheet">
  <link href="{{ asset('vendor/glightbox/css/glightbox.min.css') }}" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="{{ asset('css/main.css') }}" rel="stylesheet">

      <meta charset="utf-8">
    <title>@yield('title','My App')</title>
    <link rel="stylesheet" href="{{ asset('css/main.css') }}">
     <link rel="stylesheet" href="{{ asset('css/product.css') }}">
      <link rel="stylesheet" href="{{ asset('css/productform.css') }}">
    @stack('styles')


</head>

  <body class="index-page">

<header class="header sticky-top bg-blue">
  <div class="container d-flex align-items-center justify-content-between">
<a href="{{ url('/') }}" class="logo text-decoration-none">
  <img src="{{ asset('img/SRS Quality Track.png') }}" alt="MyApp Logo">
  <span class="logo-text">SRS QualityTrack </span>
</a>


    <!-- Desktop Nav -->
    <nav class="d-none d-xl-flex">
      <ul class="nav">
        <li class="nav-item">
          <a href="{{ url('/') }}" class="nav-link {{ Request::is('/') ? 'active' : '' }}">Home</a>
        </li>
        <li class="nav-item">
          <a href="{{ url('/aboutus') }}" class="nav-link {{ Request::is('aboutus') ? 'active' : '' }}">About</a>
        </li>
        <li class="nav-item">
          <a href="{{ url('/products') }}" class="nav-link {{ Request::is('products') ? 'active' : '' }}">Products</a>
        </li>
        <li class="nav-item">
          <a href="{{ url('/testing') }}" class="nav-link {{ Request::is('testing') ? 'active' : '' }}">Testing</a>
        </li>
        <li class="nav-item">
    <a href="{{ route('employees.index') }}" class="nav-link {{ Request::is('employees') ? 'active' : '' }}">Employees</a>
</li>
    <li class="nav-item">
    <a href="{{ url('/contact') }}" class="nav-link {{ Request::is('contact') ? 'active' : '' }}">
        ContactUs
    </a>
</li>

      </ul>

<div class="d-flex ms-3 auth-buttons align-items-center">
    @auth
        <!-- Profile button with username -->
        <a href="{{ route('profile.show') }}" class="btn btn-light me-2">
            <i class="bi bi-person-circle"></i> {{ Auth::user()->name ?? 'User' }}
        </a>

        <!-- Logout button -->
        <form method="POST" action="{{ route('logout') }}" class="d-inline">
            @csrf
            <button type="submit" class="btn btn-danger">
                <i class="bi bi-box-arrow-right"></i> Logout
            </button>
        </form>
    @endauth
</div>

@guest
  <div class="d-flex gap-2">
    <!-- Login Button -->
    <a href="{{ route('login') }}" class="btn btn-primary">
      <i class="bi bi-box-arrow-in-right"></i> Login
    </a>

    <!-- Register Button -->
    <a href="{{ route('register') }}" class="btn btn-primary">
      <i class="bi bi-person-plus"></i> Register
    </a>
  </div>
@endguest

      </div>
    </nav>

    <!-- Mobile Nav Toggler -->
    <button class="btn btn-primary d-xl-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileNav" aria-controls="mobileNav">
      <i class="bi bi-list"></i> <!-- Hamburger Icon -->
    </button>
  </div>
</header>

<!-- Mobile Offcanvas Menu -->
<div class="offcanvas offcanvas-start" tabindex="-1" id="mobileNav" aria-labelledby="mobileNavLabel">

  <div class="offcanvas-header">
    <h5 class="offcanvas-title" id="mobileNavLabel">Menu</h5>
    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body">
    <ul class="nav flex-column mb-3">
      <li class="nav-item"><a href="{{ url('/') }}" class="nav-link {{ Request::is('/') ? 'active' : '' }}">Home</a></li>
      <li class="nav-item"><a href="{{ url('/aboutus') }}" class="nav-link {{ Request::is('aboutus') ? 'active' : '' }}">About</a></li>
      <li class="nav-item"><a href="{{ url('/products') }}" class="nav-link {{ Request::is('products') ? 'active' : '' }}">Products</a></li>
      <li class="nav-item"><a href="{{ url('/testing') }}" class="nav-link {{ Request::is('testing') ? 'active' : '' }}">Testing</a></li>
<li class="nav-item">
    <a href="{{ route('employees.index') }}" class="nav-link {{ Request::routeIs('employees.*') ? 'active' : '' }}">
        Employees
    </a>
</li>

    <li class="nav-item">
    <a href="{{ url('/contact') }}" class="nav-link {{ Request::is('contact') ? 'active' : '' }}">
        Contact
    </a>
</li>

    </ul>

    <hr>

    <div class="auth-buttons">
      @auth
        <!-- Bootstrap 5 CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

       <div class="auth-buttons d-flex flex-column">
    <!-- Profile button with username -->
    <a href="{{ route('profile.show') }}" class="btn btn-light mb-2 w-100">
        <i class="bi bi-person-circle"></i> {{ Auth::user()->name ?? 'User' }}
    </a>

    <!-- Logout button -->
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn btn-danger w-100">
            <i class="bi bi-box-arrow-right"></i> Logout
        </button>
    </form>
</div>

        <!-- Bootstrap 5 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

      @endauth

 @guest
<!-- Bootstrap 5 CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Login Button -->
<a href="{{ route('login') }}" class="btn btn-outline-primary w-100 mb-2">
  <i class="bi bi-box-arrow-in-right"></i> Login
</a>

<!-- Register Button -->
<a href="{{ route('register') }}" class="btn btn-primary w-100">
  <i class="bi bi-person-plus"></i> Register
</a>


<!-- Bootstrap 5 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

@endguest

    </div>
  </div>
</div>

<!-- Make sure to include Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

        <!-- Mobile Toggler -->
        <i class="bi bi-list d-xl-none mobile-nav-toggle"></i>
    </div>
</header>
