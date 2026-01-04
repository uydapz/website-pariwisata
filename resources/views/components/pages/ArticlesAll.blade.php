<x-HomeLayout :title="$title ?? ''" :banners="$banners ?? ''">
    <style>
        .input-group .form-control.search-input {
            border-top-left-radius: 30px;
            border-bottom-left-radius: 30px;
            border-right: none;
        }

        .input-group .btn.search-btn {
            border-top-right-radius: 30px;
            border-bottom-right-radius: 30px;
        }

        .article_section {
            background-color: #F6F8D5;
            padding: 80px 0;
            font-family: 'Poppins', sans-serif;
        }

        .search-box {
            max-width: 500px;
            margin: 0 auto 40px;
        }

        .search-input {
            border-radius: 30px 0 0 30px;
            border: 2px solid #4F959D;
            padding: 12px 20px;
        }

        .search-btn {
            border-radius: 0 30px 30px 0;
            border: 2px solid #4F959D;
            background: #4F959D;
            color: white;
            padding: 12px 24px;
        }

        .search-btn:hover {
            background: #3a7e86;
            border-color: #3a7e86;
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
            border: 2px solid #4F959D;
            border-radius: 25px;
            color: #4F959D;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .article_card .btn-readmore:hover {
            background: #4F959D;
            color: #fff;
        }

        .pagination {
            justify-content: center;
        }

        .pagination .page-link {
            color: #4F959D;
            border: 1px solid #4F959D;
            border-radius: 8px;
            margin: 0 3px;
        }

        .pagination .page-link:hover {
            background-color: #4F959D;
            color: white;
        }

        .pagination .active .page-link {
            background-color: #4F959D;
            border-color: #4F959D;
            color: #fff;
        }
    </style>

    <div class="article_section">
        <div class="container">
            <h1 class="pricing_taital text-center mb-3">Articles</h1>
            <p class="pricing_text text-center mb-4">Temukan artikel bermanfaat dan inspiratif untuk perjalananmu!</p>

            <!-- Search -->
            <div class="search-box mb-5">
                <form action="{{ route('articles.index') }}" method="GET">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control search-input"
                            placeholder="Cari artikel..." value="{{ request('search') }}">
                        <button class="btn search-btn" type="submit">Cari</button>
                    </div>
                </form>
            </div>

            <!-- Articles -->
            <div class="row">
                @forelse ($articles as $a)
                    <div class="col-md-4 mb-4">
                        <div class="article_card h-100">
                            @if ($a->thumbnail)
                                <img src="{{ asset('storage/' . $a->thumbnail) }}" alt="{{ $a->title }}">
                            @endif
                            <div class="card-body">
                                <h5 class="card-title">{{ Str::limit($a->title, 60) }}</h5>
                                <p class="card-text">{{ Str::limit(strip_tags($a->content), 100) }}</p>
                                <a href="{{ route('articles.show', $a->slug) }}" class="btn-readmore">Baca
                                    Selengkapnya</a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center">
                        <p class="text-muted">Tidak ditemukan artikel dengan kata kunci tersebut.</p>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-4">
                {{ $articles->withQueryString()->links() }}
            </div>
        </div>
    </div>
</x-HomeLayout>
