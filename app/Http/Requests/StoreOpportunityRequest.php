<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreOpportunityRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'customer_id' => 'required|exists:customers,id',
            'opportunity_code' => 'required|string|unique:opportunities,opportunity_code',
            'product_name' => 'required|string|max:255',
            'buying_plan' => 'nullable|date',
            'order_value' => 'nullable|numeric|min:0',
            'status' => 'nullable|in:Inquiry Received,Lead Acknowledgment,Product Sourcing,Price Shared,Quotation Shared,Follow Up,Victory Stage',
        ];
    }
}
