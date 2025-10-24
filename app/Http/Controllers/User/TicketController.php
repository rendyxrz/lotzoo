<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class TicketController extends Controller
{
    public function index()
    {
        $orders = Order::with(['event', 'tickets'])
                    ->where('user_id', Auth::id())
                    ->orderBy('created_at', 'desc')
                    ->get();

        return view('user.tickets.index', compact('orders'));
    }

    public function download(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        $pdf = Pdf::loadView('user.orders.ticket_pdf', ['order' => $order])->setPaper('a4', 'portrait');
        return $pdf->download('e-ticket-'.$order->id.'.pdf');
    }
}