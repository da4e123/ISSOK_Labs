<?php

namespace App\Repositories;

use \Illuminate\Database\Eloquent\Collection;
use \App\Models\Recipe;

class RecipeRepository implements RecipeRepositoryInterface
{

    public function all(): Collection
    {
        // TODO: Implement all() method.
        return Recipe::all();
    }

    public function find(int $id): Recipe
    {
        // TODO: Implement find() method.
        return Recipe::query()->findOrFail($id);
    }

    public function create(array $data): Recipe
    {
        // TODO: Implement create() method.
        return Recipe::query()->create($data);
    }

    public function update(Recipe $recipe, array $data): Recipe
    {
        // TODO: Implement update() method.
        $recipe->update($data);
        return $recipe;
    }

    public function delete(Recipe $recipe): bool
    {
        // TODO: Implement delete() method.
        return $recipe->delete();
    }
}
