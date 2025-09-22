<?php

namespace App\Http\Controllers;

use App\Models\Opportunity;
use Illuminate\Http\Request;

class OpportunityController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Opportunity::with(['customer', 'products', 'decisionMakers', 'tasks', 'activityReports'])->get();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'opportunity_code' => 'required|unique:opportunity',
            'product_name' => 'required|string',
            'buying_plan' => 'nullable|date',
            'order_value' => 'nullable|numeric',
            'status' => 'nullable|string',
        ]);

        return Opportunity::create($validated);
    }

    /**
     * Display the specified resource.
     */
    public function show(Opportunity $opportunity)
    {
        return $opportunity->load(['customer', 'products', 'decisionMakers', 'tasks', 'activityReports']);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Opportunity $opportunity)
    {
        $validated = $request->validate([
            'customer_id' => 'sometimes|required|exists:customers,id',
            'opportunity_code' => 'sometimes|required|unique:opportunity,opportunity_code,'.$opportunity->id,
            'product_name' => 'sometimes|required|string',
            'buying_plan' => 'sometimes|nullable|date',
            'order_value' => 'sometimes|nullable|numeric',
            'status' => 'sometimes|nullable|string',
        ]);

        $opportunity->update($validated);
        return $opportunity;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Opportunity $opportunity)
    {
        $opportunity->delete();
        return response()->json(['message' => 'Opportunity deleted successfully']);
    }
}
