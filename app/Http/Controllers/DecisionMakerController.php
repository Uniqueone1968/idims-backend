<?php

namespace App\Http\Controllers;

use App\Models\Opportunity;
use Illuminate\Http\Request;

class DecisionMakerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Opportunity $Opportunity)
    {
        return $Opportunity->decisionMakers;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Opportunity $Opportunity)
    {
        $validated = $request->validate([
            'name'   => 'required|string|max:255',
            'email'  => 'nullable|email',
            'mobile' => 'nullable|string|max:20',
        ]);

        return $Opportunity->decisionMakers()->create($validated);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
