<?php

namespace App\Http\Controllers;

use App\Http\Requests\Recipe\RecipeStoreRequest;
use App\Http\Requests\Recipe\RecipeUpdateRequest;
use App\Http\Resources\RecipeResource;
use App\Models\Recipe;
use App\Repositories\RecipeRepositoryInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;


class RecipeController extends Controller
{
    protected RecipeRepositoryInterface $recipeRepository;

    public function __construct(RecipeRepositoryInterface $recipeRepository){
        $this->recipeRepository = $recipeRepository;
    }
    /**
     * Display a listing of the resource.
     */
    public function index() : AnonymousResourceCollection
    {
        //
        $recipes = Recipe::query()->paginate(10);
        return RecipeResource::collection($recipes);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(RecipeStoreRequest $request) : RecipeResource
    {
        //
        $data = $request->all();
        $recipe = $this->recipeRepository->create($data);

        return RecipeResource::make($recipe);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $recipe = $this->recipeRepository->find($id);
        return RecipeResource::make($recipe);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(RecipeUpdateRequest $request, string $id)
    {
        //
        $data = $request->all();
        $recipe = $this->recipeRepository->find($id);

        $recipe->update($data);
        return RecipeResource::make($recipe);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id) : JsonResponse
    {
        //
        $recipe = $this->recipeRepository->find($id);
        $recipe->delete();

        return response()->json(null, 204);


    }
}
