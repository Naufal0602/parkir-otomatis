<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kendaraan Keluar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <style>
        .badge-status {
            font-size: 0.75rem;
            padding: 0.4em 0.6em;
            border-radius: 0.375rem;
            font-weight: 500;
        }
    </style>
</head>

<body>
    @include('layouts.part.sidebar')

    <section id="content">
        @include('layouts.part.navbar')

        <div class="container mt-5 pt-5">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="fw-semibold mb-3 ms-2" style="font-size:30px;">Data Parkir Keluar</h4>
                <div class="d-flex flex-wrap gap-2 me-2">
                    <a href="{{ route('kendaraankeluar.create') }}" class="btn btn-primary">
                        <i class="bx bx-plus"></i> Tambah
                    </a>
                    <a href="{{ route('kendaraankeluar.export.pdf', request()->query()) }}" class="btn btn-danger">
                        <i class="bx bxs-file-pdf"></i> Export PDF
                    </a>
                    <a href="{{ route('kendaraankeluar.export.excel', request()->query()) }}" class="btn btn-success">
                        <i class="bx bxs-file-export"></i> Export Excel
                    </a>
                </div>
            </div>

            <form method="GET" action="{{ route('kendaraankeluar.index') }}" class="d-flex flex-wrap gap-2 mb-4">
                <input type="date" name="tanggal" class="form-control" style="max-width: 200px;" value="{{ request('tanggal', date('Y-m-d')) }}">

                <select name="jenis_kendaraan" class="form-select" style="max-width: 200px;">
                    <option value="">Semua Jenis</option>
                    <option value="mobil" {{ request('jenis_kendaraan') == 'mobil' ? 'selected' : '' }}>Mobil</option>
                    <option value="motor" {{ request('jenis_kendaraan') == 'motor' ? 'selected' : '' }}>Motor</option>
                </select>

                <select name="status_keluar" class="form-select" style="max-width: 200px;">
                    <option value="">Semua Status</option>
                    <option value="baik" {{ request('status_keluar') == 'baik' ? 'selected' : '' }}>Baik</option>
                    <option value="karcis hilang" {{ request('status_keluar') == 'karcis hilang' ? 'selected' : '' }}>Karcis Hilang</option>
                    <option value="kerusakan" {{ request('status_keluar') == 'kerusakan' ? 'selected' : '' }}>Kerusakan</option>
                    <option value="kehilangan" {{ request('status_keluar') == 'kehilangan' ? 'selected' : '' }}>Kehilangan</option>
                    <option value="merusak" {{ request('status_keluar') == 'merusak' ? 'selected' : '' }}>Merusak</option>
                </select>

                <button type="submit" class="btn btn-dark"><i class="bx bx-filter"></i> Filter</button>
                <a href="{{ route('kendaraankeluar.index') }}" class="btn btn-outline-secondary">Reset</a>
            </form>

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="card shadow-sm border-0 p-3">
                <div class="table-responsive">
                    <table id="tableKeluar" class="table table-bordered table-hover align-middle text-center mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Waktu Keluar</th>
                                <th>Status Kondisi</th>
                                <th>Plat Nomor</th>
                                <th>Jenis</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($data as $row)
                                <tr>
                                    <td>{{ \Carbon\Carbon::parse($row->waktu_keluar)->format('d-m-Y H:i') }}</td>
                                    <td>
                                        <span class="badge badge-status {{ $row->status_kondisi === 'baik' ? 'bg-success' : 'bg-danger' }}">
                                            {{ ucfirst($row->status_kondisi) }}
                                        </span>
                                    </td>
                                    <td>{{ $row->kendaraanMasuk->dataKendaraan->no_polisi ?? '-' }}</td>
                                    <td>{{ ucfirst($row->kendaraanMasuk->dataKendaraan->jenis_kendaraan ?? '-') }}</td>
                                    <td>
                                        <form action="{{ route('kendaraankeluar.destroy', $row->id) }}" method="POST" onsubmit="return confirm('Yakin ingin hapus?')" class="d-inline">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger"><i class="bx bx-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-muted text-center">Belum ada data</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </section>

    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#tableKeluar').DataTable({
                "language": {
                    "url": "//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json"
                },
                "order": [[0, "desc"]]
            });
        });
    </script>
</body>

</html>
