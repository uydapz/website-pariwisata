<x-DashLayout :title="$title ?? 'Payments'">
    <style>
        @media print {

            th:last-child,
            td:last-child,
            .no-print {
                display: none !important;
            }
        }
    </style>

    <div class="p-4 rounded shadow-sm">
        @if (session('success'))
            <script>
                Swal.fire('Berhasil!', '{{ session('success') }}', 'success');
            </script>
        @endif

        <div class="d-flex justify-content-between mb-3">
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addPaymentModal">
                + Tambah Payment
            </button>
            <button class="btn btn-outline-secondary" onclick="printTable()">🖨️ Print Semua</button>
        </div>

        <div class="table-responsive">
            <table id="TableFire" class="table table-bordered table-striped table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Order</th>
                        <th>Client</th>
                        <th>Jumlah</th>
                        <th>Metode</th>
                        <th>Status</th>
                        <th>Bukti</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($payments as $payment)
                        <tr id="row-{{ $payment->id }}">
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $payment->order->id ?? '-' }}</td>
                            <td>{{ $payment->order->user->name ?? '-' }}</td>
                            <td>Rp{{ number_format($payment->amount, 2, ',', '.') }}</td>
                            <td>{{ ucfirst(str_replace('_', ' ', $payment->method)) }}</td>
                            <td>
                                <span
                                    class="badge bg-{{ $payment->status === 'paid' ? 'success' : ($payment->status === 'failed' ? 'danger' : 'warning') }}">
                                    {{ ucfirst($payment->status) }}
                                </span>
                            </td>
                            <td>
                                @if ($payment->proof)
                                    <a href="{{ asset('storage/' . $payment->proof) }}" target="_blank">
                                        <img src="{{ asset('storage/' . $payment->proof) }}" alt="Bukti"
                                            width="60">
                                    </a>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>


                            <td>
                                <button class="btn btn-warning btn-sm" data-bs-toggle="modal"
                                    data-bs-target="#editPaymentModal{{ $payment->id }}">
                                    <i class="ni ni-ruler-pencil"></i>
                                </button>

                                <form action="{{ route('payments.destroy', $payment->id) }}" method="POST"
                                    class="d-inline">
                                    @csrf @method('DELETE')
                                    <button type="button" onclick="confirmDelete(this.form)"
                                        class="btn btn-danger btn-sm">
                                        <i class="ni ni-fat-remove"></i>
                                    </button>
                                </form>

                                <button onclick="printRow('row-{{ $payment->id }}')"
                                    class="btn btn-outline-secondary btn-sm no-print">
                                    <i class="ni ni-single-copy-04"></i>
                                </button>
                            </td>
                        </tr>

                        <!-- Modal Edit -->
                        <div class="modal fade" id="editPaymentModal{{ $payment->id }}" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form action="{{ route('payments.update', $payment->id) }}" method="POST"
                                        enctype="multipart/form-data">
                                        @csrf @method('PUT')
                                        <div class="modal-header">
                                            <h5 class="modal-title">Edit Payment</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <select name="order_id" class="form-select mb-3" required>
                                                @foreach ($orders as $order)
                                                    <option value="{{ $order->id }}"
                                                        {{ $order->id == $payment->order_id ? 'selected' : '' }}>
                                                        Order #{{ $order->id }}
                                                    </option>
                                                @endforeach
                                            </select>

                                            <input type="number" name="amount" class="form-control mb-3"
                                                value="{{ $payment->amount }}" required>

                                            <select name="method" class="form-select mb-3">
                                                @foreach (['transfer', 'qris', 'credit_card', 'cash'] as $method)
                                                    <option value="{{ $method }}"
                                                        {{ $payment->method == $method ? 'selected' : '' }}>
                                                        {{ ucfirst(str_replace('_', ' ', $method)) }}
                                                    </option>
                                                @endforeach
                                            </select>

                                            <select name="status" class="form-select mb-3">
                                                @foreach (['pending', 'paid', 'failed'] as $status)
                                                    <option value="{{ $status }}"
                                                        {{ $payment->status == $status ? 'selected' : '' }}>
                                                        {{ ucfirst($status) }}
                                                    </option>
                                                @endforeach
                                            </select>

                                            <input type="file" name="proof" class="form-control mb-3"
                                                accept="image/*">
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary"
                                                data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-primary">Simpan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Tambah -->
    <div class="modal fade" id="addPaymentModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('payments.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">Tambah Payment</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <select name="order_id" class="form-select mb-3" required>
                            <option disabled selected>Pilih Order</option>
                            @foreach ($orders as $order)
                                <option value="{{ $order->id }}">Order #{{ $order->id }}</option>
                            @endforeach
                        </select>

                        <input type="number" name="amount" class="form-control mb-3" placeholder="Jumlah" required>

                        <select name="method" class="form-select mb-3">
                            <option value="transfer">Transfer</option>
                            <option value="qris">QRIS</option>
                            <option value="credit_card">Kartu Kredit</option>
                            <option value="cash">Tunai</option>
                        </select>

                        <select name="status" class="form-select mb-3">
                            <option value="pending">Pending</option>
                            <option value="paid">Paid</option>
                            <option value="failed">Failed</option>
                        </select>

                        <input type="file" name="proof" class="form-control mb-3" accept="image/*">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <x-Scriptadm />
    <script>
        function printTable() {
            const table = document.getElementById('TableFire').cloneNode(true);
            Array.from(table.rows).forEach(row => row.deleteCell(-1));
            const win = window.open('', '', 'height=600,width=800');
            win.document.write('<html><head><title>Daftar Pembayaran</title>');
            win.document.write(
                '<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" />'
            );
            win.document.write('</head><body><h4 class="text-center my-3">Daftar Pembayaran</h4>');
            win.document.write(table.outerHTML);
            win.document.write('</body></html>');
            win.document.close();
            win.print();
        }

        function printRow(rowId) {
            const row = document.getElementById(rowId).cloneNode(true);
            row.deleteCell(-1);
            const win = window.open('', '', 'width=600,height=400');
            win.document.write('<html><head><title>Detail Pembayaran</title>');
            win.document.write(
                '<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" />'
            );
            win.document.write('</head><body><h4 class="text-center my-3">Detail Pembayaran</h4>');
            win.document.write('<table class="table table-bordered"><tbody>' + row.outerHTML + '</tbody></table>');
            win.document.write('</body></html>');
            win.document.close();
            win.print();
        }
    </script>
</x-DashLayout>
