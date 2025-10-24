<?php
namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Order;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use PDF;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'event_id' => 'required|exists:events,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $event      = Event::findOrFail($request->event_id);
        $totalPrice = $event->ticket_price * $request->quantity;

        $order = Order::create([
            'user_id'     => Auth::id(),
            'event_id'    => $event->id,
            'quantity'    => $request->quantity,
            'total_price' => $totalPrice,
            'status'      => 'success',
        ]);

        for ($i = 0; $i < $request->quantity; $i++) {
            Ticket::create([
                'order_id'    => $order->id,
                'ticket_code' => strtoupper(Str::random(10)),
            ]);
        }

        return redirect()->route('user.orders.success', $order->id);
    }

    public function success(Order $order)
    {
        return view('user.orders.success', compact('order'));
    }

    public function downloadTicket(Order $order)
    {
        $pdf = PDF::loadView('user.orders.ticket_pdf', compact('order'));
        return $pdf->download('e-ticket-' . $order->id . '.pdf');
    }
}