<style>
    .hover-gallery {
        padding: 60px 0;
        background: #F6F8D5;
    }

    .hover-gallery h2 {
        text-align: center;
        font-weight: 700;
        font-size: 2.5rem;
        color: #000000;
        margin-bottom: 50px;
    }

    .gallery-grid {
        display: flex;
        flex-wrap: wrap;
        gap: 25px;
        justify-content: center;
    }

    .gallery-box {
        position: relative;
        width: 280px;
        height: 220px;
        overflow: hidden;
        border-radius: 20px;
        backdrop-filter: blur(8px);
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease;
    }

    .gallery-box img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .gallery-box:hover img {
        transform: scale(1.1);
    }

    .gallery-info {
        position: absolute;
        bottom: -100%;
        left: 0;
        right: 0;
        background: linear-gradient(to top, #205781, transparent);
        color: white;
        padding: 20px;
        text-align: center;
        transition: bottom 0.4s ease;
    }

    .gallery-box:hover .gallery-info {
        bottom: 0;
    }

    .gallery-info h5 {
        margin: 0;
        color: #f4f1f8;
        font-size: 1.2rem;
        font-weight: bold;
    }

    .gallery-info small {
        font-size: 0.9rem;
        opacity: 0.9;
    }

    @media (max-width: 768px) {
        .gallery-box {
            width: 90%;
            height: 200px;
        }
    }
</style>

<div class="gallery-section" id="galeri">
    <div class="hover-gallery">
        <h2>🖼️ Galeri Liburan</h2>
        <div class="gallery-grid">
            @foreach ($galleries as $g)
                <div class="gallery-box">
                    <img src="{{ asset('storage/' . $g->image) }}" alt="Image">
                    <div class="gallery-info">
                        <h5>{{ $g->destination->name ?? 'Destinasi Rahasia' }}</h5>
                        <small>{{ $g->destination->location ?? 'Lokasi Tidak Diketahui' }}</small>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
