<?php

namespace App\Repositories;
use App\Models\Recipe;
use Illuminate\Database\Eloquent\Collection;

interface RecipeRepositoryInterface {

    public function all() : Collection;

    public function find(int $id) : Recipe;

    public function create(array $data) : Recipe;

    public function update(Recipe $recipe, array $data) : Recipe;

    public function delete(Recipe $recipe) : bool;

}
