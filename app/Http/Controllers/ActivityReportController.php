<?php

namespace App\Http\Controllers;

use App\Models\Opportunity;
use Illuminate\Http\Request;

class ActivityReportController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Opportunity $Opportunity)
    {
        return $Opportunity->activityReports;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Opportunity $Opportunity)
    {
        $validated = $request->validate([
            'date'   => 'required|date',
            'status' => 'required|in:Qualified,Clarity Pending,Disqualified',
            'reason' => 'nullable|string',
        ]);

        return $Opportunity->activityReports()->create($validated);   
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
