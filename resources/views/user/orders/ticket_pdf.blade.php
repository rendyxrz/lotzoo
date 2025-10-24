<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>E-Ticket</title>
    <style>
        @page { margin: 20px; }
        body {
            font-family: sans-serif;
            margin: 0;
            padding: 0;
        }
        .ticket {
            border: 2px solid #4f46e5;
            padding: 20px;
            max-width: 100%;
        }
        .banner {
            text-align: center;
            margin-bottom: 20px;
        }
        .banner img {
            width: 100%;
            height: auto;
            max-height: 250px;
            object-fit: cover;
            border-radius: 8px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .header h1 {
            color: #4f46e5;
            margin: 0;
        }
        .info {
            margin-bottom: 15px;
            font-size: 14px;
        }
        .info strong {
            display: inline-block;
            width: 150px;
        }
        .ticket-code {
            margin-top: 10px;
            font-size: 14px;
        }
        .ticket-code ul {
            padding-left: 20px;
        }
        .footer {
            margin-top: 30px;
            font-size: 12px;
            color: #666;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="ticket">
        <div class="header">
            <h1>E-TICKET</h1>
            <h3>{{ $order->event->name }}</h3>
        </div>

        <div class="info">
            <strong>Nama Pengguna:</strong> {{ $order->user->name }}<br>
            <strong>Tanggal Event:</strong> {{ \Carbon\Carbon::parse($order->event->date)->format('d M Y') }}<br>
            <strong>Lokasi:</strong> {{ $order->event->location }}
        </div>

        <div class="info">
            <strong>Jumlah Tiket:</strong> {{ $order->quantity }}<br>
            <strong>Total Harga:</strong> Rp{{ number_format($order->total_price, 0, ',', '.') }}
        </div>

        <div class="ticket-code">
            <strong>Kode Tiket:</strong>
            <ul>
                @foreach($order->tickets as $ticket)
                    <li>{{ $ticket->ticket_code }}</li>
                @endforeach
            </ul>
        </div>

        <div class="footer">
            Harap tunjukkan tiket ini saat masuk ke acara. Selamat menikmati event!
        </div>
    </div>
</body>
</html>