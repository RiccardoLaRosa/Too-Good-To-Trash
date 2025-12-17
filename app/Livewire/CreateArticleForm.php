<?php

namespace App\Livewire;

use App\Models\Article;
use Livewire\Component;
use App\Models\Category;
use Livewire\Attributes\Validate;
use Illuminate\Support\Facades\Auth;

class CreateArticleForm extends Component
{
    #[Validate(rule:'required', message:'Campo richiesto')]
    #[Validate(rule:'min:5', message:'Il titolo deve essere di almeno :min caratteri')]
    public $title;
    
    #[Validate(rule:'required', message:'Campo richiesto')]
    #[Validate(rule:'max:300', message:'La descrizione  non deve superare :max caratteri')]
    public $description;

    #[Validate(rule:'required', message:'Campo richiesto')]
    #[Validate(rule:'numeric', message:'Il prezzo deve essere numerico!')]
    public $price;

    public $category_id;

    public $categories=[];

    public function mount() {
        $this->categories = Category::all();
    }

    public function create() {
        $this->validate();

        Article::create([
            'title'=> $this->title,
            'description'=>$this->description,
            'price'=>$this->price,
            'category_id'=>$this->category_id,
            'user_id'=>Auth::id(),
        ]);

        session()->flash('success','Annuncio creato correttamente');
        $this->reset('title','description','price');

    }

    public function render()
    {
        return view('livewire.create-article-form');
    }
}
