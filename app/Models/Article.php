<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Laravel\Scout\Searchable;

// Se modifichi questo modello lancia
// php artisan scout:flush "Article"
// php artisan scout:import "Article"

class Article extends Model
{
    use Searchable;  // Abilita Laravel Scout per la ricerca full-text

    protected $fillable = ['title', 'description', 'price', 'image', 'user_id', 'category_id', 'is_accepted']; //Campi assegnabili

    /* Relazione: un articolo appartiene a una categoria */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /* Relazione: un articolo appartiene a un utente */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    /* Relazione: un articolo appartiene a un tag */
    public function tags() {
        return $this->belongsToMany(Tag::class);
    }

    /* Imposta lo stato di accettazione dell’articolo */
    public function setAccepted($value)
    {
        $this->is_accepted = $value;
        $this->save();

        return true;
    }

    /* Restituisce il numero di articoli ancora da revisionare */
    public static function toBeRevisedCount()
    {
        return Article::where('is_accepted', null)->count();
    }

    /* Definisce quali campi dell’articolo vengono indicizzati dal motore di ricerca. */
    public function toSearchableArray()
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'category' => $this->category,
            /* 'is_accepted' => $this->is_accepted, */
        ];
    }
}
