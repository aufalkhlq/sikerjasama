<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreFieldOfCooperationRequest;
use App\Http\Requests\UpdateFieldOfCooperationRequest;
use App\Models\FieldOfCooperation;
use Illuminate\Http\Request;
use Inertia\Inertia;

class FieldOfCooperationController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:view field-of-cooperation')->only(['index','show']);
        $this->middleware('permission:create field-of-cooperation')->only(['create','store']);
        $this->middleware('permission:update field-of-cooperation')->only(['edit','update']);
        $this->middleware('permission:delete field-of-cooperation')->only(['destroy']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $fieldOfCooperations = FieldOfCooperation::query()
            ->when($request->input('search'), function ($query, $search) {
                $query->where('name', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('FieldOfCooperation/Index', [
            'fieldOfCooperations' => $fieldOfCooperations,
            'filters' => $request->only(['search']),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('FieldOfCooperation/Create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreFieldOfCooperationRequest $request)
    {
        FieldOfCooperation::create($request->validated());
        return redirect()->route('field-of-cooperation.index')->with('success', 'Field of cooperation created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(FieldOfCooperation $fieldOfCooperation)
    {
        return Inertia::render('FieldOfCooperation/Show', [
            'fieldOfCooperation' => $fieldOfCooperation,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(FieldOfCooperation $fieldOfCooperation)
    {
        return Inertia::render('FieldOfCooperation/Edit', [
            'fieldOfCooperation' => $fieldOfCooperation,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateFieldOfCooperationRequest $request, FieldOfCooperation $fieldOfCooperation)
    {
        $fieldOfCooperation->update($request->validated());
        return redirect()->route('field-of-cooperation.index')->with('success', 'Field of cooperation updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(FieldOfCooperation $fieldOfCooperation)
    {
        $fieldOfCooperation->delete();
        return redirect()->route('field-of-cooperation.index')->with('success', 'Field of cooperation deleted successfully.');
    }
}
