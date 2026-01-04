<div class="about_section layout_padding bg-light" id="destinasi">
    <div class="container">
        <h1 class="pricing_taital text-center mb-3">🌴 Destinasi Wisata</h1>
        <p class="pricing_text text-center mb-5">Lorem ipsum dolor sit amet consectetur adipisicing elit. Laboriosam perspiciatis ipsum iure unde, cupiditate exercitationem! Quia reiciendis provident voluptatibus similique cumque quod, sunt eius cum.</p>

        <div class="swiper myDestinationSwiper">
            <div class="swiper-wrapper">
                @foreach ($destinations as $d)
                    <div class="swiper-slide">
                        <div class="destination-card card h-100 mx-2">
                            <div class="position-relative">
                                <img src="{{ asset('storage/' . $d->main_image) }}" class="card-img-top"
                                    alt="{{ $d->name }}">
                                <span
                                    class="badge position-absolute top-0 start-0 m-2">{{ $d->category->name ?? 'Tanpa Kategori' }}</span>
                            </div>
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title">{{ $d->name }}</h5>
                                <p class="card-text" style="color:#000;">{{ \Illuminate\Support\Str::limit($d->description, 90) }}</p>
                                <div class="mt-auto" style="color:#000;">
                                    <div class="location"><i class="fa fa-map-marker-alt text-danger me-1"></i>
                                        📍{{ $d->location }}</div>
                                    @if ($d->price)
                                        <div class="price">Mulai dari Rp {{ number_format($d->price, 0, ',', '.') }}
                                        </div>
                                    @endif
                                    {{-- <a href="/detail-destination/{{ $d->slug }}" class="btn mt-3">Lihat Detail</a> --}}
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Navigasi -->
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
        </div>
    </div>
</div>
<script>
    const swiper = new Swiper('.myDestinationSwiper', {
        effect: 'creative',
        grabCursor: true,
        loop: true,
        centeredSlides: true,
        slidesPerView: 'auto',
        creativeEffect: {
            prev: {
                shadow: true,
                translate: ['-120%', 0, -500],
                rotate: [0, 0, -15],
            },
            next: {
                shadow: true,
                translate: ['120%', 0, -500],
                rotate: [0, 0, 15],
            },
        },
        navigation: {
            nextEl: '.swiper-button-next',
            prevEl: '.swiper-button-prev',
        },
    });
</script>
