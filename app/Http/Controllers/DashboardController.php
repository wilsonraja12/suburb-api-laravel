<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use App\Http\Resources\DashboardResource;
use App\Models\Ticket;
use App\Models\Feed;
use App\Models\Comment;

class DashboardController extends Controller
{
    public function getStatistics()
    {
        $currentMonth = Carbon::now()->startOfMonth();
        $endMonth = Carbon::now()->endOfMonth();

        // FOR FEEDS
        $totalFeeds = Feed::whereBetween('created_at', [$currentMonth, $endMonth])->count();

        $publishedFeeds = Feed::where('status', 'published')->count();
        $pendingFeeds = Feed::where('status', 'pending')->count();
        $archivedFeeds = Feed::where('status', 'archived')->count();
            
        // FOR COMMENTS
        $totalComments = Comment::whereBetween('created_at', [$currentMonth, $endMonth])->count();

        $publishedComments = Comment::where('status', 'published')->count();

        // FOR TICKETS
        $totalTickets = Ticket::whereBetween('created_at', [$currentMonth, $endMonth])->count();

        $activeTickets = Ticket::whereBetween('created_at', [$currentMonth, $endMonth])
            ->where('status', '!=', 'resolved')
            ->count();

        $resolvedTickets = Ticket::where('created_at', [$currentMonth, $endMonth])
            ->where('status', 'resolved')
            ->count();

        $avgResolutionTime = Ticket::whereBetween('created_at', [$currentMonth, $endMonth])
            ->where('status', 'resolved')
            ->whereNotNull('completed_at')
            ->select(DB::raw('AVG(TIMESTAMPDIFF(HOUR, created_at, completed_at)) as avg_time'))
            ->value('avg_time') ?? 0;

        $statusDistribution = [
            'open' => Ticket::whereBetween('created_at', [$currentMonth, $endMonth])->where('status', 'open')->count(),
            'onprogress' => Ticket::whereBetween('created_at', [$currentMonth, $endMonth])->where('status', 'onprogress')->count(),
            'resolved' => Ticket::whereBetween('created_at', [$currentMonth, $endMonth])->where('status', 'resolved')->count(),
            'rejected' => Ticket::whereBetween('created_at', [$currentMonth, $endMonth])->where('status', 'rejected')->count(),
        ];

        $dashboardData = [
            'total_tickets' => $totalTickets,
            'total_feeds' => $totalFeeds,
            'published_feeds' => $publishedFeeds,
            'pending_feeds' => $pendingFeeds,
            'archived_feeds' => $archivedFeeds,
            'published_comments' => $publishedComments,
            'total_comments' => $totalComments,
            'active_tickets' => $activeTickets,
            'resolved_tickets' => $resolvedTickets,
            'avg_resolution_time' => round($avgResolutionTime, 1),
            'status_distribution' => $statusDistribution,
        ];

        return response()->json([
            'message' => 'Dashboard Statistics Success Fetched All Data',
            'data' => new DashboardResource($dashboardData),
        ], 201);
    }

    public function getInstitutionStatistics()
    {
        $currentMonth = Carbon::now()->startOfMonth();
        $endMonth = Carbon::now()->endOfMonth();

        // FOR FEEDS
        $totalFeeds = Feed::where('target_institution', auth()->user()->institution)->count();

        $publishedFeeds = Feed::where('status', 'published')->where('target_institution', auth()->user()->institution)->count();
        $pendingFeeds = Feed::where('status', 'pending')->where('target_institution', auth()->user()->institution)->count();
        $archivedFeeds = Feed::where('status', 'archived')->where('target_institution', auth()->user()->institution)->count();
            
        // FOR COMMENTS
        $totalComments = Comment::whereBetween('created_at', [$currentMonth, $endMonth])->count();

        $publishedComments = Comment::where('status', 'published')->count();

        // FOR TICKETS
        $totalTickets = Ticket::whereBetween('created_at', [$currentMonth, $endMonth])->where('target_institution', auth()->user()->institution)->where('target_department', auth()->user()->department)->count();

        $activeTickets = Ticket::whereBetween('created_at', [$currentMonth, $endMonth])
            ->where('status', '!=', 'resolved')
            ->count();

        $resolvedTickets = Ticket::where('created_at', [$currentMonth, $endMonth])
            ->where('status', 'resolved')
            ->count();

        $avgResolutionTime = Ticket::whereBetween('created_at', [$currentMonth, $endMonth])
            ->where('status', 'resolved')
            ->whereNotNull('completed_at')
            ->select(DB::raw('AVG(TIMESTAMPDIFF(HOUR, created_at, completed_at)) as avg_time'))
            ->value('avg_time') ?? 0;

        $statusDistribution = [
            'open' => Ticket::whereBetween('created_at', [$currentMonth, $endMonth])->where('status', 'open')->count(),
            'onprogress' => Ticket::whereBetween('created_at', [$currentMonth, $endMonth])->where('status', 'onprogress')->count(),
            'resolved' => Ticket::whereBetween('created_at', [$currentMonth, $endMonth])->where('status', 'resolved')->count(),
            'rejected' => Ticket::whereBetween('created_at', [$currentMonth, $endMonth])->where('status', 'rejected')->count(),
        ];

        $dashboardData = [
            'total_tickets' => $totalTickets,
            'total_feeds' => $totalFeeds,
            'published_feeds' => $publishedFeeds,
            'pending_feeds' => $pendingFeeds,
            'archived_feeds' => $archivedFeeds,
            'published_comments' => $publishedComments,
            'total_comments' => $totalComments,
            'active_tickets' => $activeTickets,
            'resolved_tickets' => $resolvedTickets,
            'avg_resolution_time' => round($avgResolutionTime, 1),
            'status_distribution' => $statusDistribution,
        ];

        return response()->json([
            'message' => 'Dashboard Statistics Success Fetched All Data',
            'data' => new DashboardResource($dashboardData),
        ], 201);
    }
}
