<x-layout>
    <div class="container-fluid div2-custom">
        <div class="row justify-content-center">
            <div class="col-12 text-center">
                <h1 class="display-4 pt-2">
                    {{ __('ui.create your ad') }}
                </h1>
            </div>
        </div>
        <div class="row justify-content-center align-items-center mb-5">
            <div class="col-12 col-md-6">
                @livewire('create-article-form') 
            </div>
        </div>
    </div>
</x-layout>