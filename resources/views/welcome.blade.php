<x-layout>
    <div class="container-fluid c-custom">
        <div class="row h-100 justify-content-start align-items-start">
            <div class="col-12 col-md-6 d-flex flex-column align-items-center">
                
                <img src="/media/title.png" alt="immagine con logo e titolo pagina" class="img-custom">
                
                <!-- CAROSELLO ANNUNCI (2 CARD PER SLIDE) -->
                <div class="w-100 py-3">
                    @if ($articles->isNotEmpty())
                        <div id="articlesCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="4000">
                            <div class="carousel-inner px-4">
                                @foreach ($articles->chunk(2) as $chunk)
                                    <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
                                        <div class="row g-3 justify-content-center">
                                            @foreach ($chunk as $article)
                                                <div class="col-12 col-sm-6 d-flex justify-content-center">
                                                    <x-card :article="$article" />
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            @if ($articles->count() > 2)
                                <button class="carousel-control-prev presto-control-prev" type="button" data-bs-target="#articlesCarousel" data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon presto-carousel-arrow" aria-hidden="true"></span>
                                    <span class="visually-hidden">Precedente</span>
                                </button>
                                <button class="carousel-control-next presto-control-next" type="button" data-bs-target="#articlesCarousel" data-bs-slide="next">
                                    <span class="carousel-control-next-icon presto-carousel-arrow" aria-hidden="true"></span>
                                    <span class="visually-hidden">Successivo</span>
                                </button>
                            @endif

                        </div>
                    @else
                        <h3 class="text-center text-white my-4">
                            Non sono presenti annunci
                        </h3>
                    @endif
                </div>
                
                @auth
                <a href="{{ route('article.create') }}" class="btn-custom font-family mt-2">
                    Pubblica il tuo annuncio
                </a>
                @endauth
                
            </div>
        </div>
    </div>
</x-layout>
