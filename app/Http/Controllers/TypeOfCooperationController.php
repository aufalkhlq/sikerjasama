<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTypeOfCooperationRequest;
use App\Http\Requests\UpdateTypeOfCooperationRequest;
use App\Models\TypeOfCooperation;
use Inertia\Inertia;

class TypeOfCooperationController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:view type-of-cooperation')->only(['index','show']);
        $this->middleware('permission:create type-of-cooperation')->only(['create','store']);
        $this->middleware('permission:update type-of-cooperation')->only(['edit','update']);
        $this->middleware('permission:delete type-of-cooperation')->only(['destroy']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $typeOfCooperations = TypeOfCooperation::latest()->paginate(10);
        return Inertia::render('TypeOfCooperation/Index', [
            'typeOfCooperations' => $typeOfCooperations,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('TypeOfCooperation/Create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTypeOfCooperationRequest $request)
    {
        TypeOfCooperation::create($request->validated());
        return redirect()->route('type-of-cooperation.index')->with('success', 'Type of cooperation created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(TypeOfCooperation $typeOfCooperation)
    {
        return Inertia::render('TypeOfCooperation/Show', [
            'typeOfCooperation' => $typeOfCooperation,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(TypeOfCooperation $typeOfCooperation)
    {
        return Inertia::render('TypeOfCooperation/Edit', [
            'typeOfCooperation' => $typeOfCooperation,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTypeOfCooperationRequest $request, TypeOfCooperation $typeOfCooperation)
    {
        $typeOfCooperation->update($request->validated());
        return redirect()->route('type-of-cooperation.index')->with('success', 'Type of cooperation updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(TypeOfCooperation $typeOfCooperation)
    {
        $typeOfCooperation->delete();
        return redirect()->route('type-of-cooperation.index')->with('success', 'Type of cooperation deleted successfully.');
    }
}
