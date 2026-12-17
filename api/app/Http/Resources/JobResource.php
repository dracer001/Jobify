<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\CategoryResource;
use App\Http\Resources\SkillResource;
use App\Http\Resources\UserSummaryResource;

class JobResource extends JsonResource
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
            'title' => $this->title,
            'description' => $this->description,
            'budget_minor' => $this->budget_minor,
            'currency' => $this->currency,
            'deadline_on' => $this->deadline_on?->toDateString(),
            'status' => $this->status,
            'created_at' => $this->created_at,
            'client' => UserSummaryResource::make($this->whenLoaded('client')),
            'category' => CategoryResource::make($this->whenLoaded('category')),
            'skills' => SkillResource::collection($this->whenLoaded('skills')),
        ];
    }
}
