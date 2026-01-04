<x-DashLayout :title="$title ?? 'Orders'">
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
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addOrderModal">
                + Tambah Order
            </button>
            <button class="btn btn-outline-secondary" onclick="printTable()">🖨️ Print Semua</button>
        </div>

        <div class="table-responsive">
            <table id="TableFire" class="table table-bordered table-striped table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Nama User</th>
                        <th>Paket</th>
                        <th>Tanggal Booking</th>
                        <th>Jumlah Orang</th>
                        <th>Total Harga</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($orders as $order)
                        <tr id="row-{{ $order->id }}">
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $order->user->name ?? '-' }}</td>
                            <td>{{ $order->package->title ?? '-' }}</td>
                            <td>{{ \Carbon\Carbon::parse($order->booking_date)->format('d M Y') }}</td>
                            <td>{{ $order->total_person }}</td>
                            <td>Rp{{ number_format($order->total_price, 0, ',', '.') }}</td>
                            <td><span
                                    class="badge bg-{{ $order->status === 'confirmed' ? 'success' : ($order->status === 'cancelled' ? 'danger' : 'warning') }}">{{ ucfirst($order->status) }}</span>
                            </td>
                            <td>
                                <button class="btn btn-warning btn-sm" data-bs-toggle="modal"
                                    data-bs-target="#editOrderModal{{ $order->id }}">
                                    <i class="ni ni-ruler-pencil"></i>
                                </button>

                                <form action="{{ route('orders.destroy', $order->id) }}" method="POST"
                                    class="d-inline">
                                    @csrf @method('DELETE')
                                    <button type="button" onclick="confirmDelete(this.form)"
                                        class="btn btn-danger btn-sm">
                                        <i class="ni ni-fat-remove"></i>
                                    </button>
                                </form>

                                <button onclick="printRow('row-{{ $order->id }}')"
                                    class="btn btn-outline-secondary btn-sm no-print">
                                    <i class="ni ni-single-copy-04"></i>
                                </button>
                            </td>
                        </tr>

                        <!-- Modal Edit Order -->
                        <div class="modal fade" id="editOrderModal{{ $order->id }}" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form action="{{ route('orders.update', $order->id) }}" method="POST">
                                        @csrf @method('PUT')
                                        <div class="modal-header">
                                            <h5 class="modal-title">Edit Order</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <select name="package_id" class="form-select mb-3" required>
                                                @foreach ($packages as $package)
                                                    <option value="{{ $package->id }}"
                                                        {{ $package->id == $order->package_id ? 'selected' : '' }}>
                                                        {{ $package->title }}
                                                    </option>
                                                @endforeach
                                            </select>

                                            <input type="date" name="booking_date" class="form-control mb-3"
                                                value="{{ $order->booking_date }}" required>
                                            <input type="number" name="total_person" class="form-control mb-3"
                                                value="{{ $order->total_person }}" required>
                                            <input type="number" name="total_price" class="form-control mb-3"
                                                value="{{ $order->total_price }}" required>
                                            <select name="status" class="form-select mb-3">
                                                <option value="pending"
                                                    {{ $order->status == 'pending' ? 'selected' : '' }}>Pending
                                                </option>
                                                <option value="confirmed"
                                                    {{ $order->status == 'confirmed' ? 'selected' : '' }}>Confirmed
                                                </option>
                                                <option value="cancelled"
                                                    {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled
                                                </option>
                                            </select>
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

    <!-- Modal Tambah Order -->
    <div class="modal fade" id="addOrderModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('orders.store') }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">Tambah Order</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <select name="user_id" class="form-select mb-3" required>
                            <option value="" disabled selected>Pilih User</option>
                            @foreach ($users as $user)
                                <option value="{{ $user->id }}">{{ $user->name }}</option>
                            @endforeach
                        </select>

                        <select name="package_id" class="form-select mb-3" required>
                            <option value="" disabled selected>Pilih Paket</option>
                            @foreach ($packages as $package)
                                <option value="{{ $package->id }}">{{ $package->title }}</option>
                            @endforeach
                        </select>

                        <input type="date" name="booking_date" class="form-control mb-3" required>
                        <input type="number" name="total_person" class="form-control mb-3" placeholder="Jumlah Orang"
                            required>
                        <input type="number" name="total_price" class="form-control mb-3" placeholder="Total Harga"
                            required>

                        <select name="status" class="form-select mb-3">
                            <option value="pending">Pending</option>
                            <option value="confirmed">Confirmed</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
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
            const printWindow = window.open('', '', 'height=600,width=800');
            printWindow.document.write('<html><head><title>Daftar Orders</title>');
            printWindow.document.write(
                '<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" />'
            );
            printWindow.document.write('</head><body><h4 class="text-center my-3">Daftar Orders</h4>');
            printWindow.document.write(table.outerHTML);
            printWindow.document.write('</body></html>');
            printWindow.document.close();
            printWindow.print();
        }

        function printRow(rowId) {
            const row = document.getElementById(rowId).cloneNode(true);
            row.deleteCell(-1);
            const win = window.open('', '', 'width=600,height=400');
            win.document.write('<html><head><title>Detail Order</title>');
            win.document.write(
                '<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" />'
            );
            win.document.write('</head><body><h4 class="text-center my-3">Detail Order</h4>');
            win.document.write('<table class="table table-bordered"><tbody>' + row.outerHTML + '</tbody></table>');
            win.document.write('</body></html>');
            win.document.close();
            win.print();
        }
    </script>
</x-DashLayout>
