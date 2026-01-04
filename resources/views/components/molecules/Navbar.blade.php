 <style>
     .navbar {
         background-color: #ffffff;
         box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
     }

     .navbar-brand {
         font-weight: bold;
         font-size: 1.5rem;
         color: #205781;
     }

     .nav-link {
         font-weight: 500;
         color: #333;
         transition: all 0.3s ease;
     }

     .nav-link:hover {
         color: #205781;
     }

     .navbar-toggler {
         border: none;
     }

     .navbar {
         background-color: #ffffff;
         box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
     }

     .navbar-brand {
         font-weight: bold;
         font-size: 1.5rem;
         color: #205781;
     }

     .nav-link {
         font-weight: 500;
         color: #333;
         transition: all 0.3s ease;
     }

     .nav-link:hover {
         color: #205781;
     }

     .navbar-toggler {
         border: none;
     }

     .navbar-toggler-icon {
         background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%280, 0, 0, 0.5%29' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
     }

     .navbar .btn {
         font-size: 14px;
         transition: all 0.3s ease;
         box-shadow: none;
     }

     .navbar .btn-outline-primary:hover {
         background-color: #205781;
         color: #fff;
         border-color: #205781;
     }

     .navbar .btn-primary:hover {
         background-color: #143b58;
         color: #fff;
     }

     @media (max-width: 991.98px) {
         .navbar-collapse {
             margin: 0 1rem;
             padding: 1rem;
             border-radius: 0.5rem;
             box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
         }

         .navbar-nav .nav-item {
             margin-bottom: 0.5rem;
         }

         .navbar .d-flex {
             flex-direction: column;
             gap: 10px;
             align-items: stretch;
         }
     }
 </style>
 </head>

 <body>

     <!-- Navbar -->
     <nav class="navbar navbar-expand-lg fixed-top">
         <div class="container px-2 px-md-4">
             <a class="navbar-brand" href="{{ url('/') }}">TRAVELGANK</a>

             <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar"
                 aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
                 <span class="navbar-toggler-icon"></span>
             </button>

             <div class="collapse navbar-collapse justify-content-between" id="mainNavbar">
                 <!-- Menu kiri -->
                 <ul class="navbar-nav mb-2 mb-lg-0">
                     <li class="nav-item"><a class="nav-link" href="{{ url('/') }}">Beranda</a></li>
                     <li class="nav-item"><a class="nav-link" href="{{ url('/#destinasi') }}">Destinasi</a></li>
                     <li class="nav-item"><a class="nav-link" href="{{ url('/#paket') }}">Paket</a></li>
                     <li class="nav-item"><a class="nav-link" href="{{ url('/#testimoni') }}">Testimoni</a></li>
                     <li class="nav-item"><a class="nav-link" href="{{ url('/articlesall') }}">Article</a></li>
                     <li class="nav-item"><a class="nav-link" href="{{ url('/#kontak') }}">Kontak</a></li>
                 </ul>

                 <!-- Tombol kanan -->
                 <div class="d-flex align-items-center gap-3 mt-3 mt-lg-0 ps-lg-2">
                     <a href="{{ route('login') }}"
                         class="btn btn-outline-primary rounded-pill px-4 py-2 fw-semibold">Join Us</a>
                 </div>
             </div>
         </div>
     </nav>

     <!-- Bootstrap JS -->
     <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
