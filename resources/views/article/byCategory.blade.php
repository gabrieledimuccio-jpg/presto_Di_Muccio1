<x-layout>
    <div class="container-fluid index-custom">
        <div class="row py-5 justify-content-center align-items-center text-center">
            <div class="col-12 pt-2">
                <h1 class="display-4">
                    {{ __('ui.articles in the category') }}: 
                    <span class="fst-italic fw-bold">{{ __('ui.' . $category->name) }}</span>
                </h1>
            </div>
        </div>
        <div class="row justify-content-center align-items-center py-3">
            @forelse ($articles as $article)
            <div class="col-12 col-md-3">
                <x-card :article="$article" />
            </div>
            @empty
            <div class="col-12 text-center">
                <h3>{{ __('ui.i did not present an announcement regarding this category') }}</h3>
                @auth
                <a href="{{ route('article.create') }}" class="btn-custom font-family mt-2">
                    {{ __('ui.post your ad') }}
                </a>
                @endauth
            </div>
            @endforelse
        </div>
    </div>
</x-layout>