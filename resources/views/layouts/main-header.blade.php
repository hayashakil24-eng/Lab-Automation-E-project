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
        <a href="{{ url('/') }}" class="logo">MyApp</a>

    <nav class="d-none d-xl-flex">
    <ul class="nav">
        <li class="nav-item">
            <a href="{{ url('/') }}" 
               class="nav-link {{ Request::is('/') ? 'active' : '' }}">Home</a>
        </li>
        <li class="nav-item">
            <a href="{{ url('/aboutus') }}" 
               class="nav-link {{ Request::is('aboutus') ? 'active' : '' }}">About</a>
        </li>
        <li class="nav-item">
            <a href="{{ url('/services') }}" 
               class="nav-link {{ Request::is('services') ? 'active' : '' }}">Services</a>
        </li>
        <li class="nav-item">
            <a href="{{ url('/products') }}" 
               class="nav-link {{ Request::is('products') ? 'active' : '' }}">Products</a>
        </li>
        <li class="nav-item">
    <a href="{{ url('/testing') }}" 
       class="nav-link {{ Request::is('testing') ? 'active' : '' }}">
        Testing
    </a>
</li>

        
    </ul>
</nav>
{{-- Right Side Auth Links --}}
<div class="d-flex auth-buttons">
    @auth
        {{-- Sirf logged-in user ke liye --}}
        <div class="dropdown">
            <a class="btn btn-light dropdown-toggle" href="#" id="userMenu" data-bs-toggle="dropdown">
                {{ Auth::user()->name }}
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="{{ route('profile.show') }}">Profile</a></li>
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item">Logout</button>
                    </form>
                </li>
            </ul>
        </div>
    @endauth

    @guest
        {{-- Sirf jab user login na ho --}}
        <a href="{{ route('login') }}" class="btn btn-outline-primary me-2">Login</a>
        <a href="{{ route('register') }}" class="btn btn-success">Register</a>
    @endguest
</div>



        <!-- Mobile Toggler -->
        <i class="bi bi-list d-xl-none mobile-nav-toggle"></i>
    </div>
</header>
