<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CourseResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'price' => $this->price,
            'level' => $this->level,
            'specialization' => $this->specialization,
            'duration_hours' => $this->duration_hours,
            'lectures_count' => $this->lectures_count,
            'status' => $this->status,
            'tutor' => $this->tutor ? [
                'id' => $this->tutor->id,
                'name' => $this->tutor->user->first_name . ' ' . $this->tutor->user->last_name,
                'specialization' => $this->tutor->medical_specialization,
            ] : null,
        ];
    }
}