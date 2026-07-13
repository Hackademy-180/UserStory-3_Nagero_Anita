<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Models\Article;
class Category extends Model
{
    protected $fillable = ['name'];

    // Una categoria ha molti articoli
    public function articles()
    {
        return $this->hasMany(Article::class);
    }
}
