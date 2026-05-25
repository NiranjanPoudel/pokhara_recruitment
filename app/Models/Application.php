<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Category;

class Application extends Model
{
    protected $table = 'application';

    protected $fillable = [
        'app_title',
        'description',
        'specification',
        'category_id',
        'tag',
        'image',
        'app_logo',
        'slug',
    ];

    public function categories() {
        return $this->belongsTo(Category::class,'category_id');
    }
}
