<x-DashLayout :title="'Pesan Tiket'">
    <div class="container py-5 m-3">
        <h2 class="mb-4">Pesan Tiket Wisata</h2>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <form action="/beli-tiket" method="POST">
            @csrf
            <div class="mb-3">
                <label for="package_id">Pilih Paket</label>
                <select name="package_id" class="form-select" required>
                    <option disabled selected>-- Pilih Paket --</option>
                    @foreach($packages as $p)
                        <option value="{{ $p->id }}">{{ $p->title }} - Rp{{ number_format($p->price) }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="booking_date">Tanggal Berangkat</label>
                <input type="date" name="booking_date" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="total_person">Jumlah Orang</label>
                <input type="number" name="total_person" class="form-control" min="1" required>
            </div>

            <button type="submit" class="btn btn-primary">Pesan Tiket</button>
        </form>
    </div>
</x-DashLayout>