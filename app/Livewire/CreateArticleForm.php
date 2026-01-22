<?php

namespace App\Livewire;

use App\Jobs\GoogleVisionLabelImage;
use App\Jobs\GoogleVisionSafeSearch;
use App\Jobs\RemoveFaces;
use App\Models\Image;
use App\Models\Article;
use Livewire\Component;
use App\Models\Category;
use App\Jobs\ResizeImage;
use Livewire\WithFileUploads;
use ReflectionFunctionAbstract;
use Livewire\Attributes\Validate;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;


class CreateArticleForm extends Component
{
    use WithFileUploads;

    #[Validate(rule:'required', message:'Campo richiesto')]
    #[Validate(rule:'min:5', message:'Il titolo deve essere di almeno :min caratteri')]
    public $title;

    #[Validate(rule:'required', message:'Campo richiesto')]
    #[Validate(rule:'max:300', message:'La descrizione  non deve superare :max caratteri')]
    public $description;

    #[Validate(rule:'required', message:'Campo richiesto')]
    #[Validate(rule:'numeric', message:'Il prezzo deve essere numerico!')]
    public $price;

    public $article;
    public $category_id;

    public $categories=[];

    public $images = [];

    public $temporary_images;

    public function mount() {
        $this->categories = Category::all();
    }

       protected function cleanForm() {
        $this->title='';
        $this->description='';
        $this->price='';
        $this->images=[];
        $this->temporary_images='';
    }

    public function create() {
        $this->validate();



        $this->article = Article::create([
                'title'=> $this->title,
                'description'=>$this->description,
                'price'=>$this->price,
                'category_id'=>$this->category_id,
                'user_id'=>Auth::id(),
            ]);

            if(count($this->images) > 0){
                foreach($this->images as $image){
                    $newFileName = "articles/{$this->article->id}";
                    $newImage = $this->article->images()->create(['path' => $image->store($newFileName, 'public')]);
                    // vecchio cod
                    // dispatch(new ResizeImage($newImage->path, 1000, 1000));
                    // dispatch(new GoogleVisionSafeSearch($newImage->id));
                    // dispatch(new GoogleVisionLabelImage($newImage->id));
                    // nuova parte modificata
                    RemoveFaces::withChain([
                        new ResizeImage($newImage->path, 1000, 1000),
                        new GoogleVisionSafeSearch($newImage->id),
                        new GoogleVisionLabelImage($newImage->id),
                    ])->dispatch($newImage->id);
                }
                File::deleteDirectory(storage_path('/app/livewire-tmp'));
            }



            $this->cleanForm();
            session()->flash('success','Annuncio creato correttamente');

    }




    public function updatedTemporaryImages(){
        if($this->validate([
            'temporary_images.*' => 'image|max:1024',
            'temporary_images' => 'max:6'
        ])){
            foreach($this->temporary_images as $image){
                $this->images[] = $image;
            }
        }
    }

    public function removeImage($key)
    {
        if(in_array($key, array_keys($this->images))){
            unset($this->images[$key]);
        }
    }



    public function render()
    {
        return view('livewire.create-article-form');
    }
}
