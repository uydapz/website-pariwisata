<style>
    .article_section {
        background-color: #F6F8D5;
        padding: 80px 0;
        font-family: 'Poppins', sans-serif;
    }

    .article_section h2 {
        color: #222;
        font-size: 36px;
        font-weight: 700;
        margin-bottom: 50px;
        position: relative;
    }

    .article_card {
        background: #fff;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .article_card:hover {
        transform: translateY(-6px);
        box-shadow: 0 14px 35px rgba(0, 0, 0, 0.12);
    }

    .article_card img {
        width: 100%;
        height: 200px;
        object-fit: cover;
    }

    .article_card .card-body {
        padding: 20px;
    }

    .article_card .card-title {
        font-size: 20px;
        font-weight: 600;
        color: #333;
        margin-bottom: 10px;
    }

    .article_card .card-text {
        font-size: 14px;
        color: #666;
        line-height: 1.6;
    }

    .article_card .btn-readmore {
        display: inline-block;
        margin-top: 15px;
        font-size: 14px;
        font-weight: 600;
        padding: 8px 18px;
        border: 2px solid #8b2791;
        border-radius: 25px;
        color: #8b2791;
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .article_card .btn-readmore:hover {
        background: #8b2791;
        color: #fff;
    }
</style>

<div class="article_section">
    <div class="container">
        <h1 class="pricing_taital text-center mb-3">Articles</h1>
        <p class="pricing_text text-center mb-5">Temukan pilihan paket liburan terbaik dengan harga terjangkau!</p>

        <div class="row">
            @foreach ($articles as $a)
                <div class="col-md-4 mb-4">
                    <div class="article_card h-100">
                        @if($a->thumbnail)
                            <img src="{{ asset('storage/' . $a->thumbnail) }}" alt="{{ $a->title }}">
                        @endif
                        <div class="card-body">
                            <h5 class="card-title">{{ Str::limit($a->title, 60) }}</h5>
                            <p class="card-text">{{ Str::limit(strip_tags($a->content), 100) }}</p>
                            <a href="/articlesall/{{ $a->slug }}" class="btn-readmore">Baca Selengkapnya</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
