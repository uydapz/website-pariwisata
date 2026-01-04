<x-HomeLayout :title="$title ?? ''" :banners="$banners ?? ''">
    .article-detail h1 {
    transition: all 0.3s ease-in-out;
}
.article-detail h1:hover {
    color: #143b58;
    text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.1);
}

    <div class="container py-5">
        <div class="article-detail mx-auto" style="max-width: 850px;">
            <h1 class="fw-bold mb-3" style="font-size: 2.5rem; color: #205781;">
                {{ $article->title }}
            </h1>

            <div class="d-flex align-items-center mb-4 text-muted" style="font-size: 0.95rem;">
                <i class="fa fa-user me-2 p-2 text-primary"></i>
                <span>Ditulis oleh <strong>{{ $article->user->name ?? 'Admin' }}</strong></span>
                <span class="mx-2">|</span>
                <span>{{ $article->created_at->translatedFormat('d F Y') }}</span>
            </div>

            @if ($article->thumbnail)
                <img src="{{ asset('storage/' . $article->thumbnail) }}"
                    class="img-fluid rounded-3 shadow mb-4 w-100" style="max-height: 450px; object-fit: cover;">
            @endif

            <div class="article-body" style="color: #333; font-size: 1.05rem; line-height: 1.8;">
                {!! $article->content !!}
            </div>

            <div class="mt-5">
                <a href="{{ route('articles.index') }}" class="btn btn-outline-primary rounded-pill px-4">
                    ← Kembali ke Artikel Lainnya
                </a>
            </div>
        </div>
    </div>
</x-HomeLayout>
