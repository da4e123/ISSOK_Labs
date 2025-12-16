<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class ServicesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $services = Service::all();
        $totalServices = $this->countTotalServices();
        $totalSumOfService = $this->totalSumOfServices();

        return view('services/index', compact('services', 'totalServices', 'totalSumOfService'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('services/create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        Service::query()->create($request->all());
        return redirect()->route('services.index');
    }

    /**
     * Display the specified resource.
     */
//    public function show(string $id)
//    {
//        //
//        $service = Service::query()->find($id);
//        return view
//    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Service $service)
    {
        return view('services/edit', compact('service'));
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id) : RedirectResponse
    {
        //
        $service = Service::query()->find($id);
        $service->update($request->all());

        return redirect()->route('services.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id) :RedirectResponse
    {
        //
        $service = Service::query()->find($id);
        $service->delete();
        return redirect()->route('services.index');
    }

    public function countTotalServices(){
        $count = Service::query()->count();
        return $count;
    }

    public function totalSumOfServices(){
        $sum = Service::query()->sum('price');
        return $sum;
    }

}
