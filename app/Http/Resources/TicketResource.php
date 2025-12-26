<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TicketResource extends JsonResource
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
            'feed' => new FeedResource($this->feed),
            'user' => new UserResource($this->user),
            'code' => $this->code,
            'title' => $this->title,
            'content' => $this->content,
            'media_1' => $this->media_1,
            'media_2' => $this->media_2,
            'media_3' => $this->media_3,
            'status' => $this->status,
            'created_at' => $this->created_at,
            'completed_at' => $this->completed_at,
            'target_institution' => $this->target_institution,
            'target_department' => $this->target_department,
            'ticket_replies' => TicketReplyResource::collection($this->ticketReplies),
        ];
    }
}
