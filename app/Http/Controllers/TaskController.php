<?php

namespace App\Http\Controllers;

use App\Models\Opportunity;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Opportunity $Opportunity)
    {
        return $Opportunity->tasks;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Opportunity $Opportunity)
    {
        $validated = $request->validate([
            'sales_person_name' => 'required|string|max:255',
            'order_value' => 'nullable|numeric',
            'buying_plan' => 'nullable|date',
            'decision_maker_name' => 'nullable|string|max:255',
            'mobile' => 'nullable|string|max:20',
            'email' => 'nullable|email',
            'lead_status' => 'nullable|in:Qualified,Pending,Disqualified',
            'file_path' => 'nullable|string',
        ]);

        return $Opportunity->tasks()->create($validated);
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
