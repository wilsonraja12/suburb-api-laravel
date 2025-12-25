<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FeedResource extends JsonResource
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
            'code' => $this->code,
            'content' => $this->content,
            'media_1' => $this->media_1,
            'media_2' => $this->media_2,
            'media_3' => $this->media_3,
            'media_4' => $this->media_4,
            'media_5' => $this->media_5,
            'status' => $this->status,
            'target_institution' => $this->target_institution,
            'target_department' => $this->target_department,
            'created_at' => $this->created_at,
            'comments' => CommentResource::collection($this->comments),
        ];
    }
}
