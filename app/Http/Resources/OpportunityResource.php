<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OpportunityResource extends JsonResource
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
            'opportunity_code' => $this->opportunity_code,
            'product_name' => $this->product_name,
            'buying_plan' => $this->buying_plan,
            'order_value' => $this->order_value,
            'status' => $this->status,
            'customer' => new CustomerResource($this->whenLoaded('customer')),
            'products' => ProductResource::collection($this->whenLoaded('products')),
            'decision_makers' => DecisionMakerResource::collection($this->whenLoaded('decisionMakers')),
            'activity_reports' => ActivityReportResource::collection($this->whenLoaded('activityReports')),
            'tasks' => TaskResource::collection($this->whenLoaded('tasks')),
        ];
    }
}
