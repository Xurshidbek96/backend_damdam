<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FaqsResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id ,
            'question_uz' => $this->question_uz,
            'question_ru' => $this->question_ru,
            'question_en' => $this->question_en,
            'answer_uz' => $this->answer_uz,
            'answer_ru' => $this->answer_ru,
            'answer_en' => $this->answer_en,
        ];
    }
}
