<style>
        .travelgank_footer {
            background: #F6F8D5;
            padding: 60px 0 30px;
            color: #444;
            font-size: 15px;
        }

        .footer_heading {
            color: #205781;
            font-weight: 700;
            margin-bottom: 18px;
        }

        .footer_menu li,
        .footer_info li {
            margin-bottom: 10px;
        }

        .footer_menu a,
        .footer_info {
            color: #555;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .footer_menu a:hover {
            color: #205781;
        }

        .social_icons a {
            display: inline-block;
            margin-right: 12px;
            color: #205781;
            font-size: 18px;
            transition: transform 0.3s ease;
        }

        .social_icons a:hover {
            transform: scale(1.2);
            color: #98D2C0;
        }

        .footer_caption {
            color: #666;
            margin-bottom: 12px;
        }

        hr {
            border-top: 1px solid #ddd;
        }
    </style>
    <div class="footer_section travelgank_footer">
        <div class="container">
            <div class="row gy-4">
                <div class="col-md-4">
                    <h5 class="footer_heading">Menu</h5>
                    <ul class="footer_menu list-unstyled">
                        <li><a href="/">🏠 Beranda</a></li>
                        <li><a href="/tentang">📖 Tentang</a></li>
                        <li><a href="/layanan">🧭 Layanan</a></li>
                        <li><a href="/testimoni">🗣️ Testimoni</a></li>
                        <li><a href="/kontak">✉️ Kontak</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h5 class="footer_heading">Kontak</h5>
                    <ul class="footer_info list-unstyled">
                        <li><i class="fa fa-map-marker"></i> Jl. Wisata No.1, Indonesia</li>
                        <li><i class="fa fa-phone"></i> +62 812-3456-7890</li>
                        <li><i class="fa fa-envelope"></i> travelgank@email.com</li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h5 class="footer_heading">Ikuti Kami</h5>
                    <p class="footer_caption">Temukan inspirasi wisata & promo terbaru</p>
                    <div class="social_icons">
                        <a href="#"><i class="fa fa-facebook-f"></i></a>
                        <a href="#"><i class="fa fa-instagram"></i></a>
                        <a href="#"><i class="fa fa-twitter"></i></a>
                    </div>
                </div>
            </div>
            <hr class="mt-5 mb-3">
            <p class="text-center small">© {{ date('Y') }} TravelGank. Semua hak dilindungi.</p>
        </div>
    </div>