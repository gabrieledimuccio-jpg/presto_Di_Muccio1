<x-layout>
    <div class="container-fluid index-custom py-5">

        <div class="row justify-content-center text-center mb-4">
            <div class="col-12">
                <h1 class="display-5 font-family fw-bold">{{ __('ui.item details') }}: {{ $article->title }}</h1>
            </div>
        </div>

        <div class="row justify-content-center align-items-center g-4 px-3 px-md-5">

            <div class="col-12 col-md-6">
                @if ($article->images->count() > 0)
                    <div id="carouselExampleIndicators" class="carousel slide rounded-4 overflow-hidden shadow">
                        <div class="carousel-indicators">
                            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0"
                                class="active" aria-current="true" aria-label="Slide 1"></button>
                            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1"
                                aria-label="Slide 2"></button>
                            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2"
                                aria-label="Slide 3"></button>
                        </div>
                        <div class="carousel-inner">
                            @foreach ($article->images as $key => $image)
                                <div class="carousel-item @if ($loop->first) active @endif">
                                    <img src="{{ Storage::url($image->path) }}" class="d-block w-100"
                                        style="height: 380px; object-fit: cover;"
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
                    <img src="https://picsum.photos/600" alt="Nessuna foto inserita dall'utente">
                @endif
            </div>

            <div class="col-12 col-md-5">
                <div class="card-show-custom text-center">
                    <h2 class="fw-bold mb-3">{{ $article->title }}</h2>
                    <h4 class="fw-bold text-primary mb-4">
                        {{ __('ui.price') }}: {{ number_format($article->price, 2, ',', '.') }} €
                    </h4>
                    <h5 class="fw-semibold">{{ __('ui.description') }}:</h5>
                    <p class="mb-4">{{ $article->description }}</p>

                    <a href="{{ route('article.index') }}" class="btn btn-outline-dark px-4">
                        {{ __('ui.back to listings') }}
                    </a>
                </div>
            </div>

        </div>
    </div>
</x-layout>
