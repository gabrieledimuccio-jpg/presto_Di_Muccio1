<x-layout>
    <div class="container-fluid index-custom py-5">
        
        <div class="row justify-content-center text-center mb-4">
            <div class="col-12">
                <h1 class="display-5 font-family fw-bold">{{ __('ui.item details') }}: {{ $article->title }}</h1>
            </div>
        </div>
        
        <div class="row justify-content-center align-items-stretch g-4 px-3 px-md-5">
            
            <div class="col-12 col-md-6">
                @if ($article->images->count() > 0)
                <div id="carouselExampleIndicators" class="carousel slide rounded-4 overflow-hidden shadow h-100 bg-light d-flex align-items-center">
                    <div class="carousel-indicators">
                        @foreach ($article->images as $key => $image)
                        <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="{{ $key }}"
                        class="@if ($loop->first) active @endif"
                        aria-current="@if ($loop->first) true @endif"
                        aria-label="Slide {{ $key + 1 }}"></button>
                        @endforeach
                    </div>
                    <div class="carousel-inner w-100">
                        @foreach ($article->images as $key => $image)
                        <div class="carousel-item @if ($loop->first) active @endif">
                            <img src="{{ Storage::url($image->path) }}" class="d-block w-100"
                            style="height: 450px; object-fit: contain;"
                            alt="Immagine {{ $key + 1 }} dell'articolo {{ $article->title }}">
                        </div>
                        @endforeach
                    </div>
                    @if ($article->images->count() > 1)
                    <button class="carousel-control-prev" type="button"
                    data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon carousel-arrow" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button"
                data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
                <span class="carousel-control-next-icon carousel-arrow" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
            @endif
        </div>
        @else
        <div class="rounded-4 overflow-hidden shadow h-100 bg-dark d-flex align-items-center justify-content-center">
            <img src="https://picsum.photos/600" class="img-fluid" style="max-height: 450px; object-fit: contain;" alt="Nessuna foto inserita dall'utente">
        </div>
        @endif
    </div>
    
    <div class="col-12 col-md-5">
        <div class="card-show-custom text-center h-100 d-flex flex-column justify-content-center">
            <h2 class="fw-bold mb-3">{{ $article->title }}</h2>
            <h4 class="fw-bold text-primary mb-4">
                {{ __('ui.price') }}: {{ number_format($article->price, 2, ',', '.') }} €
            </h4>
            <h5 class="fw-semibold">{{ __('ui.description') }}:</h5>
            <p class="mb-4">{{ $article->description }}</p>
            
            <div>
                <a href="{{ route('article.index') }}" class="btn btn-outline-dark px-4">
                    {{ __('ui.back to listings') }}
                </a>
            </div>
        </div>
    </div>
    
</div>
</div>
</x-layout>
