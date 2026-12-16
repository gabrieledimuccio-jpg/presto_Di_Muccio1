<x-layout>
    <div class="container-fluid index-custom py-5">
        
        <div class="row justify-content-center text-center">
            <div class="col-12">
                <h1 class="display-5 mb-5 font-family">{{ __('ui.allArticles') }}</h1>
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
                        {{ __('ui.there are no ads') }}
                    </h3>
                </div>
            @endforelse
        </div>

        <div class="d-flex justify-content-center mt-5">
            {{ $articles->links() }}
        </div>

    </div>
</x-layout>
