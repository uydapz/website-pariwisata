<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css" />
<script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>

<style>
    .swiper-slide {
        width: 280px;
        transition: all 0.5s ease;
        transform: scale(0.85) rotateY(6deg);
        filter: blur(1.5px);
        opacity: 0.4;
        pointer-events: none;
    }

    .swiper-slide-active {
        transform: scale(1.05) rotateY(0);
        filter: none;
        opacity: 1;
        pointer-events: auto;
        z-index: 10;
    }

    .pricing_box {
        background: rgba(255, 255, 255, 0.7);
        backdrop-filter: blur(10px);
        border-radius: 20px;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
        transition: 0.3s ease;
    }

    .pricing_box:hover {
        box-shadow: 0 12px 30px rgba(139, 39, 145, 0.3);
        transform: scale(1.03);
    }

    .number_text {
        font-size: 22px;
        color: #8b2791;
        font-weight: bold;
    }

    .cloud_text {
        font-size: 18px;
        font-weight: 600;
        margin-top: 10px;
        color: #333;
    }

    .dolor_text {
        font-size: 28px;
        color: #000000;
        margin: 15px 0;
    }

    .monthly_text,
    .band_text {
        color: #555;
        font-size: 14px;
    }

    .signup_bt a {
        display: inline-block;
        margin-top: 15px;
        background-color: #bebebe;
        color: rgb(0, 0, 0);
        padding: 8px 20px;
        border-radius: 20px;
        font-size: 14px;
        text-decoration: none;
        transition: 0.3s;
    }

    .signup_bt a:hover {
        background-color: #bebebe;
    }

    .swiper-button-prev,
    .swiper-button-next {
        color: #bebebe;
        top: 45%;
    }
</style>
<div class="pricing_section layout_padding bg-light" id="paket">
    <div class="container">
        <h1 class="pricing_taital text-center mb-3">🌴 Paket Liburan Kami</h1>
        <p class="pricing_text text-center mb-5">Temukan pilihan paket liburan terbaik dengan harga terjangkau!</p>

        <div class="swiper packageSwiper position-relative">
            <div class="swiper-button-prev package-prev"></div>
            <div class="swiper-button-next package-next"></div>

            <div class="swiper-wrapper">
                @foreach ($packages as $index => $package)
                    <div class="swiper-slide">
                        <div class="pricing_box text-center p-4">
                            <h3 class="number_text">{{ $index + 1 }}</h3>
                            <h5 class="cloud_text">{{ $package->title }}</h5>
                            <h1 class="dolor_text">Rp {{ number_format($package->price, 0, ',', '.') }}</h1>
                            <h3 class="monthly_text">Harga per Paket</h3>
                            <p class="band_text">{{ $package->details }}</p>
                            <div class="signup_bt"><a href="/beli-tiket">Pesan Sekarang</a></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
<script>
    new Swiper(".packageSwiper", {
        grabCursor: true,
        effect: 'coverflow',
        coverflowEffect: {
            rotate: 0,
            stretch: 0,
            depth: 120,
            modifier: 2,
            slideShadows: true,
        },

        centeredSlides: true,
        slidesPerView: 'auto',
        spaceBetween: 30,
        initialSlide: 0, // mulai dari index pertama
        loop: false,
        slideToClickedSlide: true,
        navigation: {
            nextEl: '.package-next',
            prevEl: '.package-prev',
        },
        breakpoints: {
            576: {
                spaceBetween: 10
            },
            768: {
                spaceBetween: 20
            },
            1024: {
                spaceBetween: 40
            },
        },
    });
</script>
