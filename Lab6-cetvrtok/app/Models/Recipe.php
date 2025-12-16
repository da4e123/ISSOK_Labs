<?php

namespace App\Models;

use App\Observers\RecipeObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[ObservedBy(RecipeObserver::class)]
class Recipe extends Model
{
    use HasFactory;
    //
    protected $fillable = [
        'name',
        'description',
        'ingredients',
    ];
}
