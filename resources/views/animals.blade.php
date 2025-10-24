<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Land Of The Zoo</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/kategori.css">
</head>
<style>
      .hero-title {
        font-family: 'Pacifico', cursive;
        line-height: 1.2;
        font-size: 5rem;
      }
        .navbar-brand {
            font-weight: bold;
        }
        .hero-section {
            background-image: url('image/latar1.JPG');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 100px 0;
            text-align: center;
        }
        .hero-section h1 {
            font-size: 3rem;
            letter-spacing: 2px;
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
         .hero-section {
            background-image: url('image/latar1.JPG');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 100px 0;
            text-align: center;
        }
        .hero-section h1 {
            font-size: 3rem;
            letter-spacing: 2px;
        }
        .category-section {
            margin-top: -50px;
        }
        .category-card {
            border-radius: 50%;
            overflow: hidden;
            width: 150px;
            height: 150px;
            object-fit: cover;
            transition: transform 0.3s ease;
            cursor: pointer;
            border: 5px solid white;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            display: inline-block;
        }
        .category-card:hover {
            transform: scale(1.1);
        }
        .category-container {
            display: flex;
            justify-content: center;
            gap: 50px;
            flex-wrap: wrap;
        }
        .category-text {
            margin-top: 10px;
            font-weight: bold;
            text-align: center;
        }
        footer {
            background-color: #2d2d2d;
            color: white;
            padding: 20px 0;
            text-align: center;
        }
        .navbar-brand img {
            border: 2px solid #ccc;
        }
 
      .nav-item.me-4 {
        margin-right: 2rem !important;
    }
    .masonry-grid {
  column-count: 4;
  column-gap: 1rem;
  max-width: 1000px;
  margin: 0 auto;
}

@media (max-width: 992px) {
  .masonry-grid {
    column-count: 3;
  }
}

@media (max-width: 768px) {
  .masonry-grid {
    column-count: 2;
  }
}

@media (max-width: 576px) {
  .masonry-grid {
    column-count: 1;
  }
}

.zone-card {
  break-inside: avoid;
  /* merapikan bagian card bawahnya */
  margin-bottom: 1rem;

  position: relative;
  overflow: hidden;
  border-radius: 12px;
  cursor: pointer;
  transition: transform 0.3s ease;
  width: 100%;
  max-width: 250px;
}

/* melebarkan gambar */
.zone-img {
  width: 100%;
  display: block;
  border-radius: 12px;
  transition: transform 0.3s ease;
  object-fit: cover;
}

/*  animasi ketika scroll bagian gambar */
.zone-label {
  position: absolute;
  bottom: 10px;
  left: 50%;
  transform: translateX(-50%);
  background: rgba(0, 0, 0, 0.6);
  color: #fff;
  padding: 6px 12px;
  border-radius: 15px;
  font-size: 0.9rem;
  font-weight: 600;
  opacity: 0;
  transition: opacity 0.3s ease;
}

.zone-card:hover .zone-img {
  transform: scale(1.05);
}

/*  memunculkan teks di dalam card */
.zone-card:hover .zone-label {
  opacity: 1;
}
</style>
<body>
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

    
    <section class="hero-section">
        <h1>KATEGORI <strong>SATWA</strong></h1>
    </section>
        <section class="container category-section mt-5">
 <div class="masonry-grid">
  <!-- Ulangi untuk setiap zona -->
  <div class="zone-card">
    <img src="{{ asset('image/cendrawasih.jpeg') }}" alt="Cendrawasih" class="zone-img">
    <div class="zone-label">Cendrawasih</div>
  </div>
  <div class="zone-card">
    <img src="{{ asset('image/harimau.jpeg') }}" alt="Harimau" class="zone-img">
    <div class="zone-label">Harimau</div>
  </div>
  <div class="zone-card">
    <img src="{{ asset('image/gajah.jpeg') }}" alt="Gajah" class="zone-img">
    <div class="zone-label">Gajah</div>
  </div>
  <div class="zone-card">
    <img src="{{ asset('image/bekantan.JPG') }}" alt="Monyet" class="zone-img">
    <div class="zone-label">Bekantan</div>
  </div>
  <div class="zone-card">
    <img src="{{ asset('image/ular.JPG') }}" alt="Ular" class="zone-img">
    <div class="zone-label">Ular</div>
  </div>
  <div class="zone-card">
    <img src="{{ asset('image/kelinci.jpeg') }}" alt="Kelinci" class="zone-img">
    <div class="zone-label">Kelinci</div>
  </div>
  <div class="zone-card">
    <img src="{{ asset('image/singa.jpeg') }}" alt="Singa" class="zone-img">
    <div class="zone-label">Singa</div>
  </div>
  <div class="zone-card">
    <img src="{{ asset('image/rusa.jpeg') }}" alt="Rusa" class="zone-img">
    <div class="zone-label">Rusa</div>
  </div>
  <div class="zone-card">
    <img src="{{ asset('image/kangguru.jpeg') }}" alt="Kangguru" class="zone-img">
    <div class="zone-label">Kangguru</div>
  </div>
  <div class="zone-card">
    <img src="{{ asset('image/jerapah.jpeg') }}" alt="Jerapah" class="zone-img">
    <div class="zone-label">Jerapah</div>
  </div>
  <div class="zone-card">
    <img src="{{ asset('image/harimau putih.jpeg') }}" alt="Harimau Putih" class="zone-img">
    <div class="zone-label">Harimau Putih</div>
  </div>
  <div class="zone-card">
    <img src="{{ asset('image/merak1.JPG') }}" alt="Merak" class="zone-img">
    <div class="zone-label">Merak</div>
  </div>
  <div class="zone-card">
    <img src="{{ asset('image/elang1.JPG') }}" alt="Elang" class="zone-img">
    <div class="zone-label">Elang</div>
  </div>
  <div class="zone-card">
    <img src="{{ asset('image/Burung makaw1.JPG') }}" alt="Makaw" class="zone-img">
    <div class="zone-label">Makaw</div>
  </div>
  <div class="zone-card">
    <img src="{{ asset('image/Orangutan Cub.jpeg') }}" alt="Orangutan" class="zone-img">
    <div class="zone-label">Orangutan</div>
  </div>
  <div class="zone-card">
    <img src="{{ asset('image/Owa.jpeg') }}" alt="Owa" class="zone-img">
    <div class="zone-label">Owa</div>
  </div>
  <div class="zone-card">
    <img src="{{ asset('image/monyet ekor panjang.jpeg') }}" alt="Monyet Ekor Panjang" class="zone-img">
    <div class="zone-label">Monyet Ekor Panjang</div>
  </div>
  <div class="zone-card">
    <img src="{{ asset('image/buaya.jpeg') }}" alt="Buaya" class="zone-img">
    <div class="zone-label">Buaya</div>
  </div>
  <div class="zone-card">
    <img src="{{ asset('image/burung pelikan.jpeg') }}" alt="Burung Pelikan" class="zone-img">
    <div class="zone-label">Burung Pelikan</div>
  </div>
  <div class="zone-card">
    <img src="{{ asset('image/flamingo.jpeg') }}" alt="flamingo" class="zone-img">
    <div class="zone-label">Flamingo</div>
  </div>
  <div class="zone-card">
    <img src="{{ asset('image/kaka tua.jpeg') }}" alt="Kakatua" class="zone-img">
    <div class="zone-label">Kakatua</div>
  </div>
  <div class="zone-card">
    <img src="{{ asset('image/kudanil.jpeg') }}" alt="Kudanil" class="zone-img">
    <div class="zone-label">Kudanil</div>
  </div>
  <div class="zone-card">
    <img src="{{ asset('image/macan tutul.jpeg') }}" alt="Macan Tutul" class="zone-img">
    <div class="zone-label">Macan Tutul</div>
  </div>
  <div class="zone-card">
    <img src="{{ asset('image/panda.jpeg') }}" alt="Panda" class="zone-img">
    <div class="zone-label">Panda</div>
  </div>
  <div class="zone-card">
    <img src="{{ asset('image/toucan.jpeg') }}" alt="Taucan" class="zone-img">
    <div class="zone-label">Taucan</div>
  </div>
  <div class="zone-card">
    <img src="{{ asset('image/rangkong badak.jpeg') }}" alt="Rangkong Badak" class="zone-img">
    <div class="zone-label">Rangkong Badak</div>
  </div>
  <div class="zone-card">
    <img src="{{ asset('image/kasuari.jpg') }}" alt="Kasuari" class="zone-img">
    <div class="zone-label">Kasuari</div>
  </div>
  <div class="zone-card">
    <img src="{{ asset('image/gorila.jpeg') }}" alt="Gorila" class="zone-img">
    <div class="zone-label">Gorila</div>
  </div>
</div>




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