<x-layout>
    <div class="container-fluid index-custom-2 py-5">
        
        <div class="row justify-content-center">
            <div class="col-3">
                <div class="rounded shadow bg-body-secondary">
                    <h1 class="display-5 text-center mb-5 font-family">{{ __('ui.revisor dashboard') }}</h1>
                </div>
            </div>
        </div>
        
        @if ($article_to_check)
        <div class="row justify-content-center pt-5">
            <div class="col-md-8">
                <div class="row justify-content-center">
                    @if ($article_to_check->images->count())
                    @foreach ($article_to_check->images as $key => $image)
                    <div class="col-6 col-md-4 mb-4">
                        <img src="{{ Storage::url($image->path) }}" class="img-fluid rounded shadow"
                        alt="Immagine {{ $key + 1 }} dell'articolo {{ $article_to_check->title }}">
                    </div>
                    @endforeach
                    @else
                    @for ($i = 0; $i < 6; $i++)
                    <div class="col-6 col-md-4 mb-4 text-center">
                        <img src="https://picsum.photos/600" alt="immagine segnaposto"
                        class="img-fluid rounded shadow">
                    </div>
                    @endfor
                    @endif
                </div>
            </div>
            
            <div class="col-12 col-md-4">
                <div class="card-show-custom d-flex flex-column justify-content-between h-100">
                    <div>
                        <h1 class="fw-bold">{{ $article_to_check->title }}</h1>
                        <h4 class="text-muted">{{ __('ui.author') }}: {{ $article_to_check->user->name }}</h4>
                        <h5 class="fst-italic text-primary mb-3"># {{ $article_to_check->category->name }}</h5>
                        <p class="revisor-desc">{{ $article_to_check->description }}</p>
                    </div>
                    
                    <div class="d-flex pb-4 justify-content-around">
                        <form action="{{ route('accept', ['article' => $article_to_check]) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button class="btn btn-danger py-2 px-5 fw-bold">{{ __('ui.accept') }}</button>
                        </form>
                        
                        <form action="{{ route('reject', ['article' => $article_to_check]) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button class="btn btn-danger py-2 px-5 fw-bold">{{ __('ui.reject') }}</button>
                        </form>
                    </div>
                    
                    @if (session()->has('message'))
                    <div class="row justify-content-center">
                        <div class="col-5 alert alert-success text-center shadow rounded">
                            {{ session('message') }}
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        @else
        <div class="row justify-content-center align-items-center text-center">
            <div class="col-12">
                <h1 class="fst-italic display-4">{{ __('ui.no ads to review') }}</h1>
                <a href="{{ route('homepage') }}" class="mt-5 btn btn-success">{{ __('ui.return to the homepage') }}</a>
            </div>
        </div>
        @endif
        
    </div>
</x-layout>
