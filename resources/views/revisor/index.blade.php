<x-layout>
    <div class="container-fluid index-custom-2 py-5">
        
        <div class="row">
            <div class="col-3">
                <div class="rounded shadow bg-body-secondary">
                    
                    <h1 class="display-5 text-center mb-5 font-family">Revisor dashboard</h1>
                    
                </div>
            </div>
        </div>
        
        
        @if ($article_to_check)
        <div class="row justify-content-center pt-5">
            <div class="col-md-8">
                <div class="row justify-content-center">
                    @for ($i = 0; $i < 6; $i++)
                    <div class="col-6 col-md-4 mb-4 text-center"><img src="https://picsum.photos/300" alt="immagine segnaposto" class="img-fluid rounded shadow"></div>
                    @endfor
                </div>
            </div>
        </div>
        <div class="row g-4 justify-content-center px-3 px-md-5">
            @forelse ($articles as $article)
            <div class="col-12 col-sm-6 col-md-4 d-flex justify-content-center">
                <x-card :article="$article" />
            </div>
            @empty
            <div class="col-12">
                <h3 class="text-center">
                    Non sono presenti annunci
                </h3>
            </div>
            @endforelse
        </div>
        
        <div class="d-flex justify-content-center mt-5">
            {{ $articles->links() }}
        </div>
        
    </div>
</x-layout>
