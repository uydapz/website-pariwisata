<x-DashLayout title="Tiket Saya">
    <style>
        .ticket-card {
            border: 2px dashed #ccc;
            border-radius: 12px;
            background: #fff;
            position: relative;
            padding: 20px 30px;
            margin-bottom: 30px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .ticket-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .ticket-header h4 {
            font-weight: 700;
            color: #205781;
        }

        .ticket-body {
            display: grid;
            grid-template-columns: 1fr 1fr;
            row-gap: 10px;
            margin-top: 15px;
        }

        .ticket-label {
            font-size: 14px;
            color: #888;
        }

        .ticket-value {
            font-size: 16px;
            font-weight: 600;
            color: #222;
        }

        .qr-container {
            position: absolute;
            top: 20px;
            right: 30px;
        }

        .badge-status {
            font-size: 12px;
            padding: 4px 10px;
            border-radius: 50px;
        }

        .badge-confirmed {
            background: #0f9d58;
            color: #fff;
        }

        .badge-pending {
            background: #f4b400;
            color: #fff;
        }

        .badge-cancelled {
            background: #db4437;
            color: #fff;
        }

        @media print {
            body *:not(.print-area):not(.print-area *) {
                display: none;
            }

            .print-area {
                display: block;
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
            }
        }
    </style>

    <div class="container py-5">
        <h2 class="m-4">Tiket Saya</h2>

        @forelse ($orders as $order)
            <div class="ticket-card print-area">
                <div class="ticket-header">
                    <h4>{{ strtoupper($order->package->title) }}</h4>
                    <span class="badge-status 
                        {{ $order->status == 'confirmed' ? 'badge-confirmed' : ($order->status == 'pending' ? 'badge-pending' : 'badge-cancelled') }}">
                        {{ ucfirst($order->status) }}
                    </span>
                </div>

                <div class="ticket-body">
                    <div>
                        <div class="ticket-label">Nama Pemesan</div>
                        <div class="ticket-value">{{ auth()->user()->name }}</div>
                    </div>

                    <div>
                        <div class="ticket-label">Tanggal Keberangkatan</div>
                        <div class="ticket-value">{{ $order->booking_date }}</div>
                    </div>

                    <div>
                        <div class="ticket-label">Jumlah Orang</div>
                        <div class="ticket-value">{{ $order->total_person }}</div>
                    </div>

                    <div>
                        <div class="ticket-label">Harga Total</div>
                        <div class="ticket-value">Rp{{ number_format($order->total_price) }}</div>
                    </div>

                    <div>
                        <div class="ticket-label">Kode Tiket</div>
                        <div class="ticket-value">{{ $order->ticket->ticket_code ?? '-' }}</div>
                    </div>

                    <div>
                        <div class="ticket-label">Valid Hingga</div>
                        <div class="ticket-value">{{ $order->ticket->valid_until ?? '-' }}</div>
                    </div>
                </div>

                @if ($order->ticket)
                    <div class="qr-container">
                        {!! QrCode::size(100)->generate($order->ticket->ticket_code) !!}
                    </div>
                @endif
            </div>
        @empty
            <div class="alert alert-info m-3">Belum ada pemesanan tiket.</div>
        @endforelse
    </div>
</x-DashLayout>
