<?php

namespace App\Livewire;

use App\Models\Article;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithFileUploads;

class CreateArticleForm extends Component
{
    #[Validate('required', message: 'Il titolo è obbligatorio')]
    #[Validate('min:5', message: 'Il titolo deve essere di almeno 5 caratteri')]
    public $title;
    #[Validate('required', message: 'La descrizione è obbligatoria')]
    #[Validate('min:10', message: 'La descrizione deve essere di almeno 10 caratteri')]
    public $description;
    #[Validate('required', message: 'Il prezzo è obbligatorio')]
    #[Validate('numeric', message: 'Il prezzo deve essere un numero')]
    public $price;
    #[Validate('required', message: 'La categoria è obbligatoria')]
    public $category;
    public $article;

    use WithFileUploads;

    public $images = [];
    public $temporary_images;

    public function updatedTemporaryImages()
    {
        if (
            $this->validate(
                [
                    'temporary_images.*' => 'image|max:1024',
                    'temporary_images' => 'max:6',
                ],
                [
                    'temporary_images.max' => 'Puoi caricare massimo 6 immagini',
                ],
            )
        ) {
            foreach ($this->temporary_images as $image) {
                $this->images[] = $image;
            }
        }
    }

    public function removeImage($key)
    {
        if (in_array($key, array_keys($this->images))) {
            unset($this->images[$key]);
        }
    }

    // HO DECISO DI LASCIARE LA SAVE.
    // L'errore è scattato perché non mi sono accorto dell'incongruenza presente nella vostra documentazione.
    // Riguardando gli screenshots che avete allegato nel file, ho notato che: prima avete creato una `public funtion save()`,
    //  ma poi l'avete richiamata nel wire:submit come store. Adesso dovrebbe funzionare tutto correttamente.

    public function save()
    {
        $this->validate();
        $cleanPrice = str_replace('.', '', $this->price);
        $cleanPrice = str_replace(',', '.', $cleanPrice);

        $this->article = Article::create([
            'title' => $this->title,
            'description' => $this->description,
            'price' => $cleanPrice,
            'category_id' => $this->category,
            'user_id' => Auth::id(),
        ]);

        if (count($this->images) > 0) {
            foreach ($this->images as $image) {
                $this->article->images()->create(['path' => $image->store('images', 'public')]);
            }
        }

        session()->flash('success', 'Il tuo articolo è stato pubblicato online');
        $this->reset();
    }

    public function render()
    {
        return view('livewire.create-article-form');
    }
}
