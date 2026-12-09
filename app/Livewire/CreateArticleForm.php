<?php

namespace App\Livewire;

use App\Models\Article;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Validate;
use Livewire\Component;

class CreateArticleForm extends Component
{
#[Validate('required|min:5', message:'Il titolo è obbligatorio')]
public $title;
#[Validate('required|min:10', message:'La descrizione è obbligatoria')]
public $description;
#[Validate('required|numeric', message:'Il prezzo è obbligatorio')]
public $price;
#[Validate('required', message:'La categoria è obbligatoria')]
public $category;
public $article;


// HO DECISO DI LASCIARE LA SAVE. 
// L'errore è scattato perché non mi sono accorto dell'incongruenza presente nella vostra documentazione. 
// Riguardando gli screenshots che avete allegato nel file, ho notato che: prima avete creato una `public funtion save()`,
//  ma poi l'avete richiamata nel wire:submit come store. Adesso dovrebbe funzionare tutto correttamente.

public function save()
{
$this->validate();
$cleanPrice = str_replace('.', '', $this->price);
$cleanPrice = str_replace(',', '.', $cleanPrice);

Article::create([
'title'       => $this->title,
'description' => $this->description,
'price'       => $cleanPrice,
'category_id' => $this->category,
'user_id'     => Auth::id(),
]);
$this->reset();
session()->flash('success', 'Il tuo articolo è stato pubblicato online');
}

public function render()
{
return view('livewire.create-article-form');
}
}
