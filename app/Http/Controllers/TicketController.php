<?php

namespace App\Http\Controllers;

use App\Http\Requests\TicketReplyStoreRequest;
use App\Http\Requests\TicketStoreRequest;
use App\Http\Resources\TicketReplyResource;
use App\Http\Resources\TicketResource;
use App\Models\Ticket;
use App\Models\TicketReply;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TicketController extends Controller
{
    public function store(TicketStoreRequest $request, $id)
    {
        $data = $request->validated();

        DB::beginTransaction();

        try
        {
            $ticket = new Ticket;
            $ticket->feed_id = $id;
            $ticket->user_Id = auth()->user()->id;
            $ticket->code = 'TICKET-' . rand(160000, 300000);
            $ticket->title = $data['title'];
            $ticket->content = $data['content'];
            $ticket->media_1 = $data['media_1'];
            $ticket->media_2 = $data['media_2'];
            $ticket->media_3 = $data['media_3'];
            $ticket->save();

            DB::commit();

            return response()->json([
                'message' => 'Ticket Succesful Added',
                'data' => new TicketResource($ticket),
            ], 201);
        }
        catch (Exception $e)
        {
            DB::rollBack();

            return response()->json([
                'message' => 'Something wrong when added ticket',
                'data' => 'There is error' . $e,
            ], 500);
        }
    }

    public function storeReply(TicketReplyStoreRequest $request, $code)
    {
        $data = $request->validated();

        DB::beginTransaction();

        try
        {
            $ticket = Ticket::where('code', $code)->first();

            if(!$ticket)
            {
                return response()->json([
                    'message' => 'Ticket Not Found!',
                ], 404);
            }

            if(auth()->user()->role == 'user' && $ticket->user_id != auth()->user()->id)
            {
                return response()->json([
                    'message' => 'Cannot reply this ticket.',
                ], 403);
            }

            $ticketReply = new TicketReply();
            $ticketReply->ticket_id = $ticket->id;
            $ticketReply->user_id = auth()->user()->id;
            $ticketReply->content = $data['content'];
            $ticketReply->save();

            if(auth()->user()->role == 'admin')
            {
                $ticket->status = $data['status'];
                if($data['status'] == 'resolved')
                {
                    $ticket->completed_at = now();
                }

                $ticket->save();
            }

            DB::commit();

            return response()->json([
                'message' => 'Reply just added',
                'data' => new TicketReplyResource($ticketReply),
                ], 200);
        }
        catch(Exception $e)
        {
            DB::rollBack();

            return response()->json([
                'message' => 'Something wrong when added ticket',
                'data' => 'There is error' . $e,
            ], 500);
        }
    }
}
