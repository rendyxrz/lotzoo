<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Land Of The Zoo</title>
    <meta name="description" content="Explore the wonderful world of wildlife at Land Of The Zoo" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Pacifico&display=swap">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  </head>
  <style>
          .hero-section {
        background-image: url('/image/tukang.JPEG');
        background-size: cover;
        background-position: center;
        height: 600px;
        position: relative;
        overflow: hidden;
      }

      .hero-title {
        font-family: 'Pacifico', cursive;
        line-height: 1.2;
        font-size: 5rem;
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

      
      .info-bar-container {
        position: relative;
      }
      
      .info-bar-row {
        margin-top: -50px;
      }
      
      .facility-icon {
        width: 80px;
        height: 80px;
        background-color: #f0f0f0;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
      }
      
      .about-section {
        padding: 80px 0;
      }
      
      .facilities-section {
        padding: 80px 0;
        background-color: #f8f9fa;
      }
      
      .destination-section {
        padding: 80px 0;
      }
      
      .destination-title {
        color: #a88c8c;
      }
      
      .destination-card {
        border: none;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        margin-bottom: 20px;
        transition: transform 0.3s ease;
      }
      
      .destination-card:hover {
        transform: scale(1.03);
      }
      
      .destination-image {
        height: 250px;
        background-size: cover;
        background-position: center;
      }
      
      .destination-content {
        position: relative;
        padding: 20px;
      }
      
      .destination-badge {
        position: absolute;
        top: -15px;
        right: 20px;
        background-color: #00BFA5;
        color: white;
        font-size: 12px;
        font-weight: 600;
        padding: 5px 10px;
        border-radius: 30px;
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
    <div class="hero-section">
      <div class="container h-100 d-flex align-items-center">
        <div class="text-white">
          <h1 class="hero-title">
            Temukan<br />
            Satwa Liar <br />
            di LOT ZOO <br />
          </h1>
          <div class="mt-3 w-25 border-3 border-white border-bottom"></div>
        </div>
      </div>
    </div>
    <div class="info-bar-container">
      <div class="container">
        <div class="row info-bar-row">
          <div class="col-md-10 mx-auto">
            <div class="row g-0 rounded-3 overflow-hidden">
              <div class="col-md-4">
                <div class="d-flex align-items-center p-4 info-box">
                  <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-white me-3">
                    <circle cx="12" cy="12" r="10"></circle>
                    <polyline points="12 6 12 12 16 14"></polyline>
                  </svg>
                  <div class="text-white">
                    <h6 class="mb-1">Zoo Hours</h6>
                    <p class="mb-0">9.00 AM - 20.00 PM</p>
                  </div>
                </div>
              </div>
              <div class="col-md-4">
                <div class="d-flex align-items-center p-4 info-box">
                  <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-white me-3">
                    <rect x="3" y="8" width="18" height="12" rx="2" ry="2"></rect>
                    <path d="M8 8V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v3"></path>
                    <line x1="10" y1="12" x2="14" y2="12"></line>
                  </svg>
                  <div class="text-white">
                    <h6 class="mb-1">Informasi Tiket</h6>
                    <p class="mb-0">Dapatkan tiket online</p>
                  </div>
                </div>
              </div>
              <div class="col-md-4">
                <div class="d-flex align-items-center p-4 info-box">
                  <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-white me-3">
                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                    <circle cx="12" cy="10" r="3"></circle>
                  </svg>
                  <div class="text-white">
                    <h6 class="mb-1">Zoo Maps</h6>
                    <p class="mb-0"  >Lihat Peta Kami</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
     <section class="info-bar-container py-5">
      <div class="container d-flex flex-column flex-md-row align-items-start gap-4">
        <div>
          <img src="{{ asset('image/3hewan.png') }}" alt="Foto Land Of The Zoo" style="width: 100%; max-width: 3000px; height: auto; border-radius: 8px;" />
        </div>
        <div>
          <p>
            <strong>Land Of The Zoo</strong> merupakan pelopor dalam pendirian Taman Satwa di Indonesia. Berdiri sejak tahun 1981, kawasan ini memiliki luas sekitar 55 hektar dan diresmikan sebagai objek wisata nasional pada tanggal 16 Maret 1990. Sebagai salah satu taman satwa terkemuka di Indonesia, Land Of The Zoo memiliki lebih dari 8.700 satwa dari sekitar 400 spesies, termasuk sepasang Giant Panda bernama Cai Tao dan Hu Chun yang berasal dari Tiongkok.
          </p>
          <p>
            Tidak hanya menjadi pusat konservasi dan penelitian satwa, Land Of The Zoo juga menyediakan berbagai fasilitas edukatif dan rekreatif. Pengunjung bisa menikmati aktivitas menarik seperti memberi makan singa, safari malam, perjalanan safari, tur di balik layar (behind the scene tour), tracking, berkemah, outbound, serta wisata air ke air terjun Curug Jaksa. Tersedia 25 wahana permainan, 11 restoran, dan lebih dari 20 pertunjukan. Di dalamnya juga terdapat Safari Resort yang menawarkan 106 kamar dalam 6 tipe berbeda: Lodge, Caravan, Bungalow, Tree House, dan Villa Hijau—masing-masing memberikan pengalaman unik.
          </p>
          <p>
            Sebagai pelengkap, Land Of The Zoo juga dilengkapi fasilitas seperti Rumah Sakit Hewan, area konservasi, dan sistem pengelolaan sampah terpadu (Integrated Waste Management/IWM). Selain itu, terdapat area pengelolaan kotoran gajah yang disebut Paper Poo, di mana kotoran gajah diolah menjadi produk kertas ramah lingkungan sebagai bagian dari komitmen terhadap konservasi dan keberlanjutan.
          </p>
        </div>
      </div>
    </section>
    <section class="facilities-section">
      <div class="container">
        <div class="text-center mb-5">
          <h5 class="text-uppercase text-muted">FASILITAS KAMI</h5>
          <h2 class="fw-bold">FASILITAS UMUM</h2>
        </div>
        
        <div class="row">
          <div class="col-md-4 mb-4 mb-md-0 text-center">
            <div class="facility-icon">
              <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                <line x1="3" y1="6" x2="21" y2="6"></line>
                <path d="M16 10a4 4 0 0 1-8 0"></path>
              </svg>
            </div>
            <h4 class="mb-3">Gerai Zoovenir</h4>
            <p class="text-secondary">
              Lengkapi kunjungan sobat satwa dengan koleksi souvenir yang tersedia di Gerai Zoovenir 
            </p>
          </div>
          
          <div class="col-md-4 mb-4 mb-md-0 text-center">
            <div class="facility-icon">
              <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                <circle cx="12" cy="10" r="3"></circle>
              </svg>
            </div>
            <h4 class="mb-3">Pemeliharaan Mamalia</h4>
            <p class="text-secondary">
              Presentasi dan Edukasi Satwa (PES) Mamalia adalah satwa yang hidup ditempat berbeda perilaku satwa memiliki perbedaan dan jadwal Interaksi Satwa: Jumat 11:00, Sabtu, Minggu & Libur nasional 11:00, 14:00
            </p>
          </div>
          
          <div class="col-md-4 text-center">
            <div class="facility-icon">
              <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 3h18v18H3z"></path>
                <path d="M8 6h13"></path>
                <path d="M8 12h13"></path>
                <path d="M8 18h13"></path>
                <path d="M3 6h3"></path>
                <path d="M3 12h3"></path>
                <path d="M3 18h3"></path>
              </svg>
            </div>
            <h4 class="mb-3">Resto/Kantin</h4>
            <p class="text-secondary">
              KANTIN LOTZ Menyediakan aneka olahan buah seperti jus, salad buah, sup buah, kopi, serta sandwich, dan sosis
            </p>
          </div>
        </div>
      </div>
    </section>
    <section class="destination-section">
      <div class="container">
        <div class="text-center mb-5">
          <h5 class="text-uppercase text-muted">DESTINASI</h5>
          <h2 class="fw-bold destination-title">WAHANA LOT ZOO</h2>
        </div>
        
        <div class="row">
          <div class="col-md-4">
            <div class="destination-card">
              <div class="destination-image" style="background-image: url('image/interaksi.jpg');"></div>
              <div class="destination-content">
                <span class="destination-badge">Populer</span>
                <h4 class="fw-bold">Interaksi Gajah</h4>
                <p class="text-muted">                                                                                           </p>
              </div>
            </div>
          </div>
          
          <div class="col-md-4">
            <div class="destination-card">
              <div class="destination-image" style="background-image: url('image/bebek.jpg'); "></div>
              <div class="destination-content">
                <span class="destination-badge">Baru</span>
                <h4 class="fw-bold">Bebek Kayuh</h4>
                <p class="text-muted">      </p>
              </div>
            </div>
          </div>
          
          <div class="col-md-4">
            <div class="destination-card">
              <div class="destination-image" style="background-image: url('image/pertunjukan.jpg');"></div>
              <div class="destination-content">
                <span class="destination-badge">Favorit</span>
                <h4 class="fw-bold">Pertunjukan Berbagai Satwa</h4>
                <p class="text-muted">                        </p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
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
    <script src="https://cdn.gpteng.co/gptengineer.js" type="module"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>