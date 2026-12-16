<div class="card card-custom w-100" style="max-width: 18rem;">
    <div class="bg-image hover-overlay" data-mdb-ripple-init data-mdb-ripple-color="light">
        <img src="{{ $article->images->isNotEmpty() ? Storage::url($article->images->first()->path) : 'https://picsum.photos/600' }}"
            class="img-fluid rounded-top" alt="Immagine dell'articolo {{ $article->title }}" />
        <a href="#!">
            <div class="mask" style="background-color: rgba(251, 251, 251, 0.15);"></div>
        </a>
    </div>
    <div class="card-body text-center">
        <h5 class="card-title">{{ $article->title }}</h5>
        <h6 class="card-subtitle mb-3 text-muted">{{ number_format($article->price, 2, ',', '.') }} €</h6>
        <div class="d-flex justify-content-center gap-2">
            <a href="{{ route('article.show', compact('article')) }}" class="btn btn-primary"
                data-mdb-ripple-init>{{ __('ui.details') }}</a>
            <a href="{{ route('byCategory', ['category' => $article->category]) }}" class="btn btn-outline-info"
                data-mdb-ripple-init>{{ __('ui.' . $article->category->name) }}</a>
        </div>
    </div>
</div>
