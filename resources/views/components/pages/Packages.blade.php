<x-DashLayout :title="$title ?? 'Packages'">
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
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addPackageModal">
                + Tambah Package
            </button>
            <button class="btn btn-outline-secondary" onclick="printTable()">🖨️ Print Semua</button>
        </div>

        <div class="table-responsive">
            <table id="TableFire" class="table table-bordered table-striped table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Judul</th>
                        <th>Destinasi</th>
                        <th>Detail</th>
                        <th>Harga</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($packages as $package)
                        <tr id="row-{{ $package->id }}">
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $package->title }}</td>
                            <td>{{ $package->destination->name ?? '-' }}</td>
                            <td>{{ Str::limit($package->details, 50) }}</td>
                            <td>Rp{{ number_format($package->price, 2, ',', '.') }}</td>
                            <td>
                                <button class="btn btn-warning btn-sm" data-bs-toggle="modal"
                                    data-bs-target="#editPackageModal{{ $package->id }}">
                                    <i class="ni ni-ruler-pencil"></i>
                                </button>

                                <form action="{{ route('packages.destroy', $package->id) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button type="button" onclick="confirmDelete(this.form)"
                                        class="btn btn-danger btn-sm">
                                        <i class="ni ni-fat-remove"></i>
                                    </button>
                                </form>

                                <button onclick="printRow('row-{{ $package->id }}')"
                                    class="btn btn-outline-secondary btn-sm no-print">
                                    <i class="ni ni-single-copy-04"></i>
                                </button>
                            </td>
                        </tr>

                        <!-- Modal Edit -->
                        <div class="modal fade" id="editPackageModal{{ $package->id }}" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form action="{{ route('packages.update', $package->id) }}" method="POST">
                                        @csrf @method('PUT')
                                        <div class="modal-header">
                                            <h5 class="modal-title">Edit Package</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <input type="text" name="title" class="form-control mb-3"
                                                value="{{ $package->title }}" required>

                                            <select name="destination_id" class="form-select mb-3" required>
                                                @foreach ($destinations as $destination)
                                                    <option value="{{ $destination->id }}"
                                                        {{ $package->destination_id == $destination->id ? 'selected' : '' }}>
                                                        {{ $destination->name }}
                                                    </option>
                                                @endforeach
                                            </select>

                                            <textarea name="details" class="form-control mb-3" rows="3" required>{{ $package->details }}</textarea>
                                            <input type="number" step="0.01" name="price" class="form-control mb-3"
                                                value="{{ $package->price }}" required>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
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
    <div class="modal fade" id="addPackageModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('packages.store') }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">Tambah Package</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="text" name="title" class="form-control mb-3" placeholder="Judul" required>

                        <select name="destination_id" class="form-select mb-3" required>
                            <option disabled selected>Pilih Destinasi</option>
                            @foreach ($destinations as $destination)
                                <option value="{{ $destination->id }}">{{ $destination->name }}</option>
                            @endforeach
                        </select>

                        <textarea name="details" class="form-control mb-3" rows="3" placeholder="Detail" required></textarea>

                        <input type="number" step="0.01" name="price" class="form-control mb-3"
                            placeholder="Harga" required>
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
            win.document.write('<html><head><title>Daftar Paket</title>');
            win.document.write('<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" />');
            win.document.write('</head><body><h4 class="text-center my-3">Daftar Paket</h4>');
            win.document.write(table.outerHTML);
            win.document.write('</body></html>');
            win.document.close();
            win.print();
        }

        function printRow(rowId) {
            const row = document.getElementById(rowId).cloneNode(true);
            row.deleteCell(-1);
            const win = window.open('', '', 'width=600,height=400');
            win.document.write('<html><head><title>Detail Paket</title>');
            win.document.write('<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" />');
            win.document.write('</head><body><h4 class="text-center my-3">Detail Paket</h4>');
            win.document.write('<table class="table table-bordered"><tbody>' + row.outerHTML + '</tbody></table>');
            win.document.write('</body></html>');
            win.document.close();
            win.print();
        }
    </script>
</x-DashLayout>
