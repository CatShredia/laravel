<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PostResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'describe' => $this->body,
            'deleted_at' => $this->deleted_at != null ? $this->toDateTimeString(): null,
            'created_at' => $this->created_at != null ? $this->toDateTimeString(): null,
            'updated_at' => $this->updated_at != null ? $this->toDateTimeString(): null,
        ];
    }
}
