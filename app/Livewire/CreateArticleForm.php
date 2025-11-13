<?php

namespace App\Livewire;

use App\Models\Article;
use Livewire\Attributes\Validate;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class CreateArticleForm extends Component
{
    #[Validate('required|min:5')]
    public $title;

    #[Validate('required|min:10')]
    public $description;

    #[Validate('required|numeric')]
    public $price;

    #[Validate('required')]
    public $category;

    public $article;

    public function store()
    {
        $this->validate();

        $this->article = Article::create([
            'title' => $this->title,
            'description' => $this->description,
            'price' => $this->price,
            'category_id' => $this->category,
            'user_id' => Auth::id()
        ]);

        // Svuota le proprietà del form dopo la creazione
        $this->reset();

        // Messaggio di successo e reindirizzamento alla homepage
        return redirect(route('homepage'))->with('articleCreated', 'Articolo pubblicato con successo!');
    }

    public function render()
    {
        return view('livewire.create-article-form');
    }
}
