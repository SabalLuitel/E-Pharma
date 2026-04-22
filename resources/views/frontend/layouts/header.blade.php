<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>DigiPharma</title>
    <meta content="" name="description">
    <meta content="" name="keywords">

    <!-- Favicons -->
    <link href="frontend/assets/img/favicon.png" rel="icon">
    <link href="frontend/assets/img/apple-touch-icon.png" rel="apple-touch-icon">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="{{ asset('frontend/assets/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
    <link href="{{ asset('frontend/assets/vendor/animate.css/animate.min.css') }}" rel="stylesheet">
    <link href="{{ asset('frontend/assets/vendor/aos/aos.css') }}" rel="stylesheet">
    <link href="{{ asset('frontend/assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('frontend/assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('frontend/assets/vendor/boxicons/css/boxicons.min.css') }}" rel="stylesheet">
    <link href="{{ asset('frontend/assets/vendor/glightbox/css/glightbox.min.css') }}" rel="stylesheet">
    <link href="{{ asset('frontend/assets/vendor/swiper/swiper-bundle.min.css') }}" rel="stylesheet">

    <!-- Template Main CSS File -->
    <link href="{{ asset('frontend/assets/css/style.css') }}" rel="stylesheet">
    {{-- Toaster --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.css"
        integrity="sha512-3pIirOrwegjM6erE5gPSwkUzO+3cTjpnV9lexlNZqvupR64iZBnOOTiiLPb9M36zpMScbmUNIcHUqKD47M719g=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <style>
        body { font-family: 'Inter', 'Poppins', sans-serif; }
        #header { box-shadow: 0 2px 15px rgba(0,0,0,0.08); }
        #header .logo h2 { font-family: 'Poppins', sans-serif; font-weight: 700; letter-spacing: -0.5px; }
        .navbar a { font-weight: 500; font-size: 0.95rem; }
        .appointment-btn { border-radius: 25px; font-weight: 600; letter-spacing: 0.3px; padding: 8px 22px; transition: all 0.3s; }
        .appointment-btn:hover { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(25, 119, 204, 0.3); }
        .dropdown-menu { border: none; box-shadow: 0 4px 20px rgba(0,0,0,0.1); border-radius: 10px; padding: 8px; }
        .dropdown-item { border-radius: 6px; padding: 8px 14px; font-size: 0.9rem; transition: background 0.2s; }
        .dropdown-item:hover { background: #e3f2fd; }
        .login-links a { font-weight: 600; text-decoration: none; transition: color 0.2s; }
        .login-links a:hover { color: #1977cc !important; }
        .cart-badge { position: relative; }
        .cart-badge .fa-cart-arrow-down { font-size: 1rem; }
    </style>
</head>

<body>

    <!-- ======= Header ======= -->
    <header id="header" class="fixed-top">
        <div class="container d-flex align-items-center">

            <a href="{{ url('/home') }}" class="logo me-auto">
                <h2>DigiPharma<span></span></h2>
            </a>

            <nav id="navbar" class="navbar order-last order-lg-0">
                <ul>
                    <li><a class="nav-link scrollto" href="{{ url('/') }}">Home</a></li>
                    <li><a class="nav-link scrollto" href="{{ url('/about') }}">About</a></li>
                    <li><a class="nav-link scrollto" href="{{ url('/shop') }}">Shop</a></li>
                    <li><a class="nav-link scrollto" href="{{ url('/department') }}">Departments</a></li>
                    <li><a class="nav-link scrollto" href="{{ url('/doctor') }}">Doctors</a></li>
                    <li><a class="nav-link scrollto" href="{{ url('/contact') }}">Contact</a></li>
                    <li><a class="nav-link scrollto cart-badge" href="{{ url('/cart') }}">
                        <i class="fa fa-cart-arrow-down" aria-hidden="true"></i> Cart
                    </a></li>
                </ul>
                <i class="bi bi-list mobile-nav-toggle"></i>
            </nav>

            <a href="{{ url('/appointment') }}" class="appointment-btn scrollto"><span class="d-none d-md-inline">Make
                    an</span> Appointment</a>

            @if (Auth::check())
                <div class="user-info">
                    <div class="nav-item dropdown ms-2">
                        <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button"
                            data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                            <i class="fa-solid fa-circle-user me-1"></i> {{ Auth::user()->name }}
                        </a>
                        <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                            @if (auth()->user()->role == 'admin')
                                <a class="dropdown-item" href="{{ route('admin.dashboard.index') }}">
                                    <i class="fa-solid fa-gauge me-2"></i> Dashboard
                                </a>
                            @elseif (auth()->user()->role == 'doctor')
                                <a class="dropdown-item" href="{{ route('doctor.dashboard') }}">
                                    <i class="fa-solid fa-gauge me-2"></i> Dashboard
                                </a>
                            @elseif (auth()->user()->role == 'medic')
                                <a class="dropdown-item" href="{{ route('medic.dashboard') }}">
                                    <i class="fa-solid fa-gauge me-2"></i> Dashboard
                                </a>
                            @elseif (auth()->user()->role == 'user')
                                <a class="dropdown-item" href="/profile/accountDetails">
                                    <i class="fa-solid fa-user me-2"></i> Profile
                                </a>
                            @endif
                            <hr class="dropdown-divider mx-2 my-1">
                            <a class="dropdown-item text-danger" href="{{ route('logout') }}"
                                onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="fa-solid fa-right-from-bracket me-2"></i> Logout
                            </a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST"
                                style="display: none;">
                                @csrf
                            </form>
                        </div>
                    </div>
                </div>
            @else
                <div class="login-links ms-3">
                    <a class="text-dark px-2" href="{{ route('login') }}">Login</a>
                    <a class="btn btn-sm btn-outline-primary rounded-pill px-3" href="{{ route('register') }}">Register</a>
                </div>
            @endif

        </div>
    </header><!-- End Header -->
