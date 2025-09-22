<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTaskRequest extends FormRequest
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
            'opportunity_id' => 'sometimes|required|exists:opportunities,id',
            'sales_person_name' => 'sometimes|required|string|max:255',
            'order_value' => 'nullable|numeric|min:0',
            'buying_plan' => 'nullable|date',
            'decision_maker_name' => 'nullable|string|max:255',
            'mobile' => 'nullable|string|max:15',
            'email' => 'nullable|email',
            'lead_status' => 'nullable|in:Qualified,Pending,Disqualified',
            'file_path' => 'nullable|string|max:255',
        ];
    }
}
