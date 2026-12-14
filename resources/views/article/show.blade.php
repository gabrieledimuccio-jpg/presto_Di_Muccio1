<x-layout>
    <div class="container-fluid index-custom py-5">
        
        <div class="row justify-content-center text-center mb-4">
            <div class="col-12">
                <h1 class="display-5 font-family fw-bold">{{ __('ui.item details') }}: {{ $article->title }}</h1>
            </div>
        </div>
        
        <div class="row justify-content-center align-items-center g-4 px-3 px-md-5">
            
            <div class="col-12 col-md-6">
                <div id="carouselExampleIndicators" class="carousel slide rounded-4 overflow-hidden shadow">
                    <div class="carousel-indicators">
                        <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                        <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1" aria-label="Slide 2"></button>
                        <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2" aria-label="Slide 3"></button>
                    </div>
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                            <img src="https://picsum.photos/900" class="d-block w-100" style="height: 380px; object-fit: cover;" alt="Immagine 1">
                        </div>
                        <div class="carousel-item">
                            <img src="https://picsum.photos/901" class="d-block w-100" style="height: 380px; object-fit: cover;" alt="Immagine 2">
                        </div>
                        <div class="carousel-item">
                            <img src="https://picsum.photos/902" class="d-block w-100" style="height: 380px; object-fit: cover;" alt="Immagine 3">
                        </div>
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon carousel-arrow" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
                        <span class="carousel-control-next-icon carousel-arrow" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>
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
