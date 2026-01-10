<?php

namespace App\Models;

use App\Models\Article;
use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    /* Relazione: un tag può avere tanti articoli */
    public function articles() {
        return $this->belongsToMany(Article::class);
    }
}
