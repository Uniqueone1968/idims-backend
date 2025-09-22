<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TaskResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'sales_person_name' => $this->sales_person_name,
            'order_value' => $this->order_value,
            'buying_plan' => $this->buying_plan,
            'decision_maker_name' => $this->decision_maker_name,
            'mobile' => $this->mobile,
            'email' => $this->email,
            'lead_status' => $this->lead_status,
            'file_path' => $this->file_path,
        ];
    }
}
