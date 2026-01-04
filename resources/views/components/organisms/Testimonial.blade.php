<style>
    .testimonial_section {
        background: #F6F8D5;
        padding: 80px 0;
    }

    .testimonial_taital {
        font-size: 36px;
        font-weight: 700;
        color: #333;
    }

    .testimonial_text {
        font-size: 16px;
        color: #555;
        margin-bottom: 30px;
    }

    .testimonial_section_2 {
        background: #fff;
        border-radius: 12px;
        padding: 30px;
        max-width: 700px;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
    }

    .ipsum_text {
        color: #444;
        font-size: 15px;
    }

    .client_img img {
        border: 4px solid #fff;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }
</style>
<div class="testimonial_section layout_padding text-center" id="testimoni">
    <div class="container">
        <div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel">
            <ol class="carousel-indicators">
                @foreach ($testimonials as $index => $t)
                    <li data-target="#carouselExampleIndicators" data-slide-to="{{ $index }}"
                        class="{{ $index == 0 ? 'active' : '' }}"></li>
                @endforeach
            </ol>
            <div class="carousel-inner">
                @foreach ($testimonials as $index => $t)
                    <div class="carousel-item {{ $index == 0 ? 'active' : '' }}">
                        <h1 class="testimonial_taital">Testimonials</h1>
                        <p class="testimonial_text">Apa kata pelanggan kami?</p>
                        <div class="testimonial_section_2 mx-auto">
                            <p class="ipsum_text">{{ $t->pesan }}</p>
                            <div class="quick_img mt-3"><img src="{{ asset('images/quick-icon.png') }}"></div>
                        </div>
                        <div class="client_img mx-auto mt-4 mb-2">
                            <img src="{{ asset('storage/' . $t->gambar) }}" alt="{{ $t->nama }}"
                                class="rounded-circle" style="width: 80px; height: 80px; object-fit: cover;">
                        </div>
                        <h4 class="client_name">{{ $t->nama }}</h4>
                        <p class="client_job">{{ $t->pekerjaan }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
