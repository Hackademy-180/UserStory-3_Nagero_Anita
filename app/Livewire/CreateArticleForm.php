<?php

namespace App\Livewire;

use App\Models\Article;
use App\Models\Category;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class CreateArticleForm extends Component
{
    // Definiamo le proprietà del form
    public $title;
    public $price;
    public $description;
    public $category_id;

    // Regole di validazione (Traccia: obbligatori)
    protected $rules = [
        'title' => 'required|min:5',
        'price' => 'required|numeric',
        'description' => 'required|min:10',
        'category_id' => 'required',
    ];

    // Metodo per salvare l'annuncio
    public function store()
    {
        $this->validate();

        // Creazione dell'articolo collegato all'utente loggato
        Article::create([
            'title' => $this->title,
            'price' => $this->price,
            'description' => $this->description,
            'category_id' => $this->category_id,
            'user_id' => Auth::user()->id,
        ]);

        // Messaggio di successo e reset dei campi
        session()->flash('message', 'Annuncio inserito con successo!');
        $this->reset();
    }

    public function render()
    {
        return view('livewire.create-article-form', [
            'categories' => Category::all()
        ]);
    }
}
