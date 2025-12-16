<?php

namespace App\Repositories;

use \Illuminate\Database\Eloquent\Collection;
use \App\Models\Category;


class CategoryRepository implements CategoryRepositoryInterface
{

    public function all(): Collection
    {
        // TODO: Implement all() method.
        return Category::all();
    }

    public function find(int $id): Category
    {
        // TODO: Implement find() method.
        return Category::query()->findOrFail($id);
    }

    public function create(array $data): Category
    {
        // TODO: Implement create() method.
        return Category::query()->create($data);
    }

    public function update(Category $category, array $data): Category
    {
        // TODO: Implement update() method.
        $category->update($data);
        return $category;
    }

    public function delete(Category $category): bool
    {
        // TODO: Implement delete() method.
        return $category->delete();
    }
}
