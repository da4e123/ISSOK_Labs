<?php

namespace App\Http\Controllers;

use App\Http\Requests\Category\CategoryStoreRequest;
use App\Http\Requests\Category\CategoryUpdateRequest;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use App\Repositories\CategoryRepositoryInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CategoryController extends Controller
{
    protected CategoryRepositoryInterface $categoryRepository;

    public function __construct(CategoryRepositoryInterface $categoryRepository){
        $this->categoryRepository = $categoryRepository;
    }


    /**
     * Display a listing of the resource.
     */
    public function index() : AnonymousResourceCollection
    {
        //
//        $categories = $this->categoryRepository->all();
        $categories = Category::query()->paginate(10);
        return CategoryResource::collection($categories);

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CategoryStoreRequest $request) : CategoryResource
    {
        //
        $data = $request->all();

        $category = $this->categoryRepository->create($data);
        return CategoryResource::make($category);

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id) : CategoryResource
    {
        //
        $category = $this->categoryRepository->find($id);
        return CategoryResource::make($category);
    }



    /**
     * Update the specified resource in storage.
     */
    public function update(CategoryUpdateRequest $request, string $id) : CategoryResource
    {
        //
        $data = $request->all();
        $category = $this->categoryRepository->find($id);
        $category = $this->categoryRepository->update($category, $data);
        return CategoryResource::make($category);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id) : JsonResponse
    {
        //
        $category = $this->categoryRepository->find($id);
        $this->categoryRepository->delete($category);

        return response()->json(null, 204);


    }
}
