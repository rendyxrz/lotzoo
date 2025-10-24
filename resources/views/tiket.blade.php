<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Land Of The Zoo - Tiket</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
      .hero-title {
        font-family: 'Pacifico', cursive;
        line-height: 1.2;
        font-size: 5rem;
      }

        .hero-section {
            background-color: #2f5d37;
            color: white;
            padding: 60px 0;
            text-align: center;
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
        .ticket-card img {
            height: 200px;
            object-fit: cover;
        }
        footer {
            background-color: #1e2f23;
            color: white;
            padding: 40px 0;
        }
        .card-title, .card-text {
            color: #000;
        }
    </style>
</head>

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
            <li class="nav-item px-2"><a href="{{ url('/tiket') }}" class="nav-link text-primary fw-medium">TICKETS</a></li>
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

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <h1 class="display-5 fw-bold">Jelajahi Tiket Kami</h1>
            <p>Temukan opsi tiket sempurna untuk kunjungan Anda ke Land Of The Zoo. Dari tiket reguler hingga pengalaman spesial, ada untuk semua orang.</p>
        </div>
    </section>

    <!-- Search and Sort -->
    <div class="container py-4">
        <div class="row mb-4">
            <div class="col-md-8">
                <input type="text" id="searchInput" class="form-control" placeholder="Search">
            </div>
            <div class="col-md-4">
                <select id="sortSelect" class="form-select">
                    <option value="default">Default</option>
                    <option value="asc">Harga Terendah</option>
                    <option value="desc">Harga Tertinggi</option>
                </select>
            </div>
        </div>

        <!-- Ticket Cards -->
        <div class="row" id="ticketContainer">
            <!-- Card example -->
            <div class="col-md-4 mb-4 ticket-card" data-name="Regular Zoo Admission" data-price="150000">
                <div class="card h-100">
                    <img src="{{ asset('image/regular.png') }}" class="card-img-top" alt="regular">
                    <div class="card-body">
                        <h5 class="card-title">Tiket Masuk Kebun Binatang Reguler</h5>
                        <p class="card-text">Tiket masuk standar untuk menjelajahi kebun binatang dan melihat semua hewan menarik.</p>
                        <p class="fw-bold">Rp 150.000</p>
                        <a href="#" class="btn btn-success">Lihat Detail</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4 ticket-card" data-name="Safari Adventure Tour" data-price="250000">
                <div class="card h-100">
                    <img src="{{ asset('image/premium.png') }}" class="card-img-top" alt="premium">
                    <div class="card-body">
                        <h5 class="card-title">Tiket Masuk Kebun Binatang Premuim</h5>
                        <p class="card-text">Tur safari menakjubkan dengan kendaraan terbuka dan pemandu ahli.</p>
                        <p class="fw-bold">Rp 250.000</p>
                        <a href="#" class="btn btn-success">Lihat Detail</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4 ticket-card" data-name="Night Zoo Experience" data-price="180000">
                <div class="card h-100">
                    <img src="{{ asset('image/pertunjukanmalam.jpg') }}" class="card-img-top" alt="pertunjukan">
                    <div class="card-body">
                        <h5 class="card-title">Tiket Pertunjukan Kebun Binatang Malam Hari</h5>
                        <p class="card-text">Rasakan keajaiban kebun binatang di malam hari dengan pertunjukan spesial.</p>
                        <p class="fw-bold">Rp 110.000</p>
                        <a href="#" class="btn btn-success">Lihat Detail</a>
                    </div>
                </div>
            </div>
            <!-- Tambah kartu lainnya sesuai kebutuhan -->
        </div>
    </div>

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

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const searchInput = document.getElementById('searchInput');
        const sortSelect = document.getElementById('sortSelect');
        const ticketContainer = document.getElementById('ticketContainer');

        function filterTickets() {
            const keyword = searchInput.value.toLowerCase();
            const cards = document.querySelectorAll('.ticket-card');

            cards.forEach(card => {
                const name = card.getAttribute('data-name').toLowerCase();
                card.style.display = name.includes(keyword) ? 'block' : 'none';
            });
        }

        function sortTickets() {
            const order = sortSelect.value;
            const cards = Array.from(document.querySelectorAll('.ticket-card'));

            cards.sort((a, b) => {
                const priceA = parseInt(a.getAttribute('data-price'));
                const priceB = parseInt(b.getAttribute('data-price'));
                return order === 'asc' ? priceA - priceB : order === 'desc' ? priceB - priceA : 0;
            });

            cards.forEach(card => ticketContainer.appendChild(card));
        }

        searchInput.addEventListener('input', filterTickets);
        sortSelect.addEventListener('change', sortTickets);
    </script>
</body>

</html>
