<div class="d-flex justify-content-center">
    <form style="width: 37rem;" class="form-custom mb-4" wire:submit="save">
        
        <div data-mdb-input-init class="form-outline mb-4">
            <label class="form-label" for="title">{{ __('ui.title') }}:</label>
            <input type="text" id="title" wire:model.blur="title" class="form-control @error('title') is-invalid @enderror" />
            @error('title') 
            <p class="fst-italic text-danger">{{ $message }}</p>
            @enderror
        </div>
        
        <div data-mdb-input-init class="form-outline mb-4">
            <label class="form-label" for="description">{{ __('ui.description') }}</label>
            <textarea class="form-control @error('description') is-invalid @enderror" id="description" wire:model.blur="description" cols="10" rows="10"></textarea>
            @error('description') 
            <p class="fst-italic text-danger">{{ $message }}</p>
            @enderror
        </div>
        
        <div data-mdb-input-init class="form-outline mb-4">
            <label class="form-label" for="price">{{ __('ui.price') }}:</label>
            <input type="text" id="price" class="form-control @error('price') is-invalid @enderror" wire:model.blur="price" />
            @error('price') 
            <p class="fst-italic text-danger">{{ $message }}</p>
            @enderror
        </div>
        
        
        <div class="mb-3">
            
            <label class="form-label" for="category">{{ __('ui.category') }}:</label>
            <select id="category" wire:model.blur="category" class="form-control @error('category') is-invalid @enderror">
                <option label disabled>{{ __('ui.select a category') }}</option>
                @foreach ($categories as $category)
                <option value="{{ $category->id }}">{{ __('ui.' . $category->name) }}</option>
                @endforeach
            </select>
            
            @error('category') 
            <p class="fst-italic text-danger">{{ $message }}</p>
            @enderror
        </div>
        
        <div class="mb-3">
            <input type="file" wire:model.live="temporary_images" multiple
            class="form-control shadow @error('temporary_images.*') is-invalid @enderror" placeholder="Img/">
            @error('temporary_images.*')
            <p class="fst-italic text-danger">{{ $message }}</p>
            @enderror
            @error('temporary_images')
            <p class="fst-italic text-danger">{{ $message }}</p>
            @enderror
        </div>
        @if (!empty($images))
        <div class="row">
            <div class="col-12">
                <p>Photo preview:</p>
                <div class="row border border-4 border-success rounded shadow py-4 mb-4">
                    @foreach ($images as $key => $image)
                    <div class="col d-flex flex-column align-items-center my-3">
                        <div class="img-preview mx-auto shadow rounded" style="background-image: url({{ $image->temporaryUrl() }});"></div>
                        <button type="button" class="btn mt-1 btn-danger"
                        wire:click="removeImage({{ $key }})">X</button>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif

        <div class="d-flex justify-content-center">
            <button data-mdb-ripple-init type="submit" class="btn btn-primary btn-block mb-3">{{ __('ui.post your ad') }}</button>
        </div>
        @if (session()->has('success'))
        <div class="alert alert-success text-center">
            {{ session('success') }}
        </div>
        @endif
    </form>
</div>
