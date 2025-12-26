<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DashboardResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'total_feeds' => $this['total_feeds'],
            'published_feeds' => $this['published_feeds'],
            'pending_feeds' => $this['pending_feeds'],
            'archived_feeds' => $this['archived_feeds'],
            'total_comments' => $this['total_comments'],
            'published_comments' => $this['published_comments'],
            'total_tickets' => $this['total_tickets'],
            'active_tickets' => $this['active_tickets'],
            'resolved_tickets' => $this['resolved_tickets'],
            'avg_resolution_time' => $this['avg_resolution_time'],
            'status_distribution' => [
                'open' => $this['status_distribution']['open'],
                'onprogress' => $this['status_distribution']['onprogress'],
                'resolved' => $this['status_distribution']['resolved'],
                'rejected' => $this['status_distribution']['rejected'],
            ],
        ];
    }
}
