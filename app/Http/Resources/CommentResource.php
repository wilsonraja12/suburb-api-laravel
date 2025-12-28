<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CommentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return[
            'id' => $this->id,
            'user' => new UserResource($this->user),
            'feed' => [
                'id' => $this->feed->id,
                'code' => $this->feed->code,
                'target_institution' => $this->feed->target_institution,
                'target_department' => $this->feed->target_department,
            ],
            'content' => $this->content,
            'status' => $this->status,
            'created_at' => $this->created_at,
        ];
    }
}
