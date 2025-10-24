<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Land Of The Zoo Maps</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link rel="stylesheet" href="assets/maps.css">
</head>
<style>
    .hero-title {
        font-family: 'Pacifico', cursive;
        line-height: 1.2;
        font-size: 5rem;
      }
    .navbar {
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }
    .info-box {
        background-color: #00BFA5;
      }
      
      .login-btn, .register-btn {
        background-color: #00a3a9;
        border-radius: 5px;
        color: white;
      }
      .login-btn:hover, .login-btn:active,
      .register-btn:hover, .register-btn:active {
        background-color: #276760 !important;
        color: white !important;
        box-shadow: none !important;
        outline: none !important;
      }
    .map-section {
      padding: 60px 0;
      text-align: center;
    }
    .map-section img {
      max-width: 100%;
      height: auto;
      border-radius: 8px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    .facility-icon {
        max-height: 70px;
        margin-bottom: 10px;
    }

    .facility-label {
        font-size: 16px;
        font-weight: 500;
    }
     footer {
            background-color: #1e2f23;
            color: white;
            padding: 40px 0;
        }
      .navbar-brand img {
        border: 2px solid #ccc;
      }
      .nav-item.me-4 {
        margin-right: 2rem !important;
      }
</style>
<body>

  <!-- Navbar -->
 <nav class="navbar navbar-expand-lg navbar-light bg-white py-3">
      <div class="container">
        <a href="{{ url('/home') }}" class="navbar-brand d-flex align-items-center">
          <img src="{{ asset('image/Logo Lotz.jpg') }}" alt="Logo" class="rounded-circle" style="width: 40px; height: 40px; object-fit: cover;">
          <span class="ms-2 fw-bold text-secondary">Land Of The Zoo</span>
        </a>
        
        <button 
          class="navbar-toggler" 
          type="button" 
          data-bs-toggle="collapse" 
          data-bs-target="#navbarNav"
        >
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
          <ul class="navbar-nav ms-auto">
            <li class="nav-item px-2"><a href="{{ url('/home') }}" class="nav-link text-primary fw-medium">HOME</a></li>
            <li class="nav-item px-2"><a href="{{ url('/animals') }}" class="nav-link text-primary fw-medium">ANIMALS</a></li>
            <li class="nav-item px-2"><a href="{{ url('/maps') }}" class="nav-link text-primary fw-medium">ZOO MAPS</a></li>
            <li class="nav-item px-2"><a href="{{ url('/events') }}" class="nav-link text-primary fw-medium">TICKETS</a></li>
          </ul>
      <div class="d-flex ps-4">
        {{-- TAMBAHAN LOGIKA UNTUK TOMBOL AUTH --}}
         @guest
         <div class="d-flex ps-4">
            <a href="{{ route('login') }}" class="btn text-white px-4 login-btn">Login</a>
            <a href="{{ route('register') }}" class="btn text-white ms-3 px-4 register-btn">Register</a>
        </div>
        @endguest

         @auth
         <div class="d-flex align-items-center ps-4">
            <span class="me-3 text-secondary fw-medium">Hi, {{ Auth::user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                 <button type="submit" class="btn btn-outline-secondary">Logout</button>

                </form>
            </div>
            @endauth
      </div>
          </ul>
        </div>
      </div>
    </nav>
  <!-- Zoo Map Section -->
  <section class="map-section">
    <div class="container">
      <h2 class="fw-bold mb-4">Land Of The Zoo Maps</h2>
      <img src="{{ asset('image/image24.png') }}" alt="Zoo Map">
    </div>
  </section>
  <!-- Fasilitas Umum Zoo - Ikon Besar -->
<section class="py-5">
  <div class="container text-center">
    <div class="row justify-content-center g-4">
      <div class="col-6 col-md-2">
        <img src="{{ asset('image/toilet.jpeg') }}" alt="Toilet" class="img-fluid facility-icon">
        <div class="facility-label">Toilet</div>
      </div>
      <div class="col-6 col-md-2">
        <img src="{{ asset('image/wifi.jpeg') }}" alt="Free Wifi" class="img-fluid facility-icon">
        <div class="facility-label">Free Wifi</div>
      </div>
      <div class="col-6 col-md-2">
        <img src="{{ asset('image/sendok.jpeg') }}" alt="Restaurant" class="img-fluid facility-icon">
        <div class="facility-label">Restaurant</div>
      </div>
      <div class="col-6 col-md-2">
        <img src="{{ asset('image/feeding.jpeg') }}" alt="Feeding Station" class="img-fluid facility-icon">
        <div class="facility-label">Feeding Station</div>
      </div>
      <div class="col-6 col-md-2">
        <img src="{{ asset('image/hand sanitizing.jpeg') }}" alt="Hand Sanitizing Station" class="img-fluid facility-icon">
        <div class="facility-label">Hand Sanitizing<br/>Station</div>
      </div>
      <div class="col-6 col-md-2">
        <img src="{{ asset('image/drink snack.jpeg') }}" alt="Drink & Snack" class="img-fluid facility-icon">
        <div class="facility-label">Drink & Snack</div>
      </div>
    </div>
  </div>
</section>

  <!-- Footer -->
 <footer>
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h5>Land Of The Zoo</h5>
                    <p>Nikmati satwa liar dan ciptakan kenangan tak terlupakan bersama keluarga dan teman-teman Anda.</p>
                </div>
                <div class="col-md-2">
                    <h6>Quick Links</h6>
                    <ul class="list-unstyled">
                        <li><a href="#" class="text-white text-decoration-none">Home</a></li>
                        <li><a href="#" class="text-white text-decoration-none">Animals</a></li>
                        <li><a href="#" class="text-white text-decoration-none">Zoo Maps</a></li>
                        <li><a href="#" class="text-white text-decoration-none">Tickets</a></li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h6>Visitor Info</h6>
                    <ul class="list-unstyled">
                        <li>Opening Hours</li>
                        <li>Facilities</li>
                        <li>Directions</li>
                        <li>Accessibility</li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h6>Contact</h6>
                    <p>123 Zoo Avenue<br>Wildlife City, WC 12345<br>Phone: (62) 821-3433-6341<br>Email: info@landofthezoo.com</p>
                </div> <center>  
                <p class="mb-0"> Copyright © 2025 Developed by Land Of The Zoo</p>
            </div>
        </div>
    </footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>