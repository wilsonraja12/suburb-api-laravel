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
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TicketController extends Controller
{
    public function store(TicketStoreRequest $request)
    {
        $data = $request->validated();

        DB::beginTransaction();

        try
        {   
            for ($i = 1; $i <= 3; $i++) {
                if ($request->hasFile("media_$i")) {
                    $data["media_$i"] = $request
                        ->file("media_$i")
                        ->store('tickets/media', 'public');
                } else {
                    $data["media_$i"] = null;
                }
            }

            $ticket = new Ticket;
            $ticket->feed_id = $data['feed_id'];
            $ticket->user_Id = auth()->user()->id;
            $ticket->code = 'ticket-' . rand(160000, 300000);
            $ticket->title = $data['title'];
            $ticket->content = $data['content'];
            $ticket->media_1 = $data['media_1'];
            $ticket->media_2 = $data['media_2'];
            $ticket->media_3 = $data['media_3'];
            $ticket->target_institution = $data['target_institution'];
            $ticket->target_department = $data['target_department'];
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
            $ticketReply->user_id = null;
            $ticketReply->admin_id = null;

            $auth = auth()->user();

            if ($auth instanceof \App\Models\Admin) {
                $ticketReply->admin_id = $auth->id;
                $ticketReply->user_id = null;
            } else {
                $ticketReply->user_id = $auth->id;
                $ticketReply->admin_id = null;
            }
            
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

    public function index(Request $request)
    {
        try
        {
            $query = Ticket::query();

            $query->orderBy('created_at', 'desc');

            if($request->search)
            {
                $query->where('code', 'like', '%' . $request->search . '%')
                ->orWhere('content','like', '%' . $request->search . '%');
            }

            if($request->status)
            {
                $query->where('status', $request->status);
            }

            if(auth()->user()->role == 'user')
            {
                $query->where('user_id', auth()->user()->id);
            }

            $tickets = $query->get();

            return response()->json([
                'message' => 'Success Getted The Tickets',
                'data' => TicketResource::collection($tickets),
            ]);
        }
        catch (Exception $e)
        {
            return response()->json([
                'message' => 'Something wrong when search ticket',
                'data' => 'There is error' . $e,
            ], 500);
        }
    }

    public function show($code)
    {
         try{
            $ticket = Ticket::where('code', $code)->first();

            if(!$ticket)
            {
                return response()->json([
                    'message' => 'Your Ticket Not Found!',   
                ],404);
            }
            
            if(auth()->user()->role == 'user' && $ticket->user_id != auth()->user()->id)
            {
                return response()->json([
                    'message' => 'Unable To Access Other Tickets!',   
                ],403);
            }

            return response()->json([
                'message' => 'Ticket Shown!',
                'data' => new TicketResource($ticket),
            ], 200);
        }
        catch (Exception $e){
            return response()->json([
                'message' => "Something went wrong?",
                'data' => $e->getMessage(),
            ],500);
        }
    }

    public function indexDepartment(Request $request)
    {
        try
        {
            $query = Ticket::query();

            $query->orderBy('created_at', 'desc')->where('target_institution', auth()->user()->institution)->where('target_department', auth()->user()->department);

            if($request->search)
            {
                $query->where('code', 'like', '%' . $request->search . '%')
                ->orWhere('content','like', '%' . $request->search . '%');
            }

            if($request->status)
            {
                $query->where('status', $request->status);
            }

            if(auth()->user()->role == 'user')
            {
                $query->where('user_id', auth()->user()->id);
            }

            $tickets = $query->get();

            return response()->json([
                'message' => 'Success Getted The Tickets',
                'data' => TicketResource::collection($tickets),
            ]);
        }
        catch (Exception $e)
        {
            return response()->json([
                'message' => 'Something wrong when search ticket',
                'data' => 'There is error' . $e,
            ], 500);
        }
    }
}
