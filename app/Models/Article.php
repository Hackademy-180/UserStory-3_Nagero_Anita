<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Models\User;
use App\Models\Category;



//use App\Models\Article;
class Article extends Model
{
    protected $fillable = [
        'title',
        'price',
        'description',
        'category_id',
        'user_id', 'is_accepted'
    ];

    // Un articolo appartiene a un utente
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Un articolo appartiene a una categoria
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Accetta o rifiuta l'articolo
    public function setAccepted($value)
    {
        $this->is_accepted = $value;
        $this->save();
        return true;
    }

    // Conta articoli in attesa di revisione
    public static function toBeRevisedCount()
    {
        return Article::where('is_accepted', null)->count();
    }
}
