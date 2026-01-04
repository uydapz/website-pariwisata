<x-DashLayout :title="$title ?? 'Discounts'">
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
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addDiscountModal">
                + Tambah Diskon
            </button>
            <button class="btn btn-outline-secondary" onclick="printTable()">🖨️ Print Semua</button>
        </div>

        <div class="table-responsive">
            <table id="TableFire" class="table table-bordered table-striped align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Kode</th>
                        <th>Tipe</th>
                        <th>Nilai</th>
                        <th>Mulai</th>
                        <th>Berakhir</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($discounts as $discount)
                        <tr id="row-{{ $discount->id }}">
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $discount->code }}</td>
                            <td>{{ ucfirst($discount->type) }}</td>
                            <td>
                                @if ($discount->type == 'percent')
                                    {{ $discount->value }}%
                                @else
                                    Rp{{ number_format($discount->value, 0, ',', '.') }}
                                @endif
                            </td>
                            <td>{{ \Carbon\Carbon::parse($discount->valid_from)->format('d/m/Y') }}</td>
                            <td>{{ \Carbon\Carbon::parse($discount->valid_until)->format('d/m/Y') }}</td>
                            <td class="no-print">
                                <button class="btn btn-warning btn-sm" data-bs-toggle="modal"
                                    data-bs-target="#editDiscountModal{{ $discount->id }}">
                                    <i class="ni ni-ruler-pencil"></i>
                                </button>

                                <form action="{{ route('discounts.destroy', $discount->id) }}" method="POST"
                                    class="d-inline">
                                    @csrf @method('DELETE')
                                    <button type="button" onclick="confirmDelete(this.form)"
                                        class="btn btn-danger btn-sm">
                                        <i class="ni ni-fat-remove"></i>
                                    </button>
                                </form>

                                <button onclick="printRow('row-{{ $discount->id }}')"
                                    class="btn btn-outline-secondary btn-sm">
                                    <i class="ni ni-single-copy-04"></i>
                                </button>
                            </td>
                        </tr>

                        <!-- Modal Edit -->
                        <div class="modal fade" id="editDiscountModal{{ $discount->id }}" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form action="{{ route('discounts.update', $discount->id) }}" method="POST">
                                        @csrf @method('PUT')
                                        <div class="modal-header">
                                            <h5 class="modal-title">Edit Diskon</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <input type="text" name="code" class="form-control mb-3"
                                                value="{{ $discount->code }}" required>

                                            <select name="type" class="form-select mb-3" required>
                                                <option value="percent"
                                                    {{ $discount->type == 'percent' ? 'selected' : '' }}>Persentase
                                                </option>
                                                <option value="fixed"
                                                    {{ $discount->type == 'fixed' ? 'selected' : '' }}>Nominal</option>
                                            </select>

                                            <input type="number" step="0.01" name="value"
                                                class="form-control mb-3" value="{{ $discount->value }}" required>

                                            <input type="date" name="valid_from" class="form-control mb-3"
                                                value="{{ $discount->valid_from }}" required>

                                            <input type="date" name="valid_until" class="form-control mb-3"
                                                value="{{ $discount->valid_until }}" required>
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
    <div class="modal fade" id="addDiscountModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('discounts.store') }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">Tambah Diskon</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="text" name="code" class="form-control mb-3" placeholder="Kode Diskon"
                            required>

                        <select name="type" class="form-select mb-3" required>
                            <option disabled selected>Pilih Tipe</option>
                            <option value="percent">Persentase</option>
                            <option value="fixed">Nominal</option>
                        </select>

                        <input type="number" step="0.01" name="value" class="form-control mb-3"
                            placeholder="Nilai" required>

                        <input type="date" name="valid_from" class="form-control mb-3" placeholder="Berlaku Dari"
                            required>

                        <input type="date" name="valid_until" class="form-control mb-3" placeholder="Berlaku Sampai"
                            required>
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
            win.document.write('<html><head><title>Daftar Diskon</title>');
            win.document.write(
                '<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" />'
                );
            win.document.write('</head><body><h4 class="text-center my-3">Daftar Diskon</h4>');
            win.document.write(table.outerHTML);
            win.document.write('</body></html>');
            win.document.close();
            win.print();
        }

        function printRow(rowId) {
            const row = document.getElementById(rowId).cloneNode(true);
            row.deleteCell(-1);
            const win = window.open('', '', 'width=600,height=400');
            win.document.write('<html><head><title>Detail Diskon</title>');
            win.document.write(
                '<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" />'
                );
            win.document.write('</head><body><h4 class="text-center my-3">Detail Diskon</h4>');
            win.document.write('<table class="table table-bordered"><tbody>' + row.outerHTML + '</tbody></table>');
            win.document.write('</body></html>');
            win.document.close();
            win.print();
        }
    </script>
</x-DashLayout>
