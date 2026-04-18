<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kendaraan Masuk</title>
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

        <div class="container-fluid px-4 mt-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 class="fw-bold mb-1 text-dark" style="font-size: 28px;">Data Parkir Masuk</h4>
                    <p class="text-muted mb-0">Kelola riwayat kendaraan yang masuk lahan parkir</p>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('kendaraanmasuk.create') }}" class="btn btn-primary shadow-sm px-4">
                        <i class="bx bx-plus me-1"></i> Tambah
                    </a>
                    <div class="dropdown">
                        <button class="btn btn-outline-secondary dropdown-toggle shadow-sm px-4" type="button" data-bs-toggle="dropdown">
                            <i class="bx bx-export me-1"></i> Export
                        </button>
                        <ul class="dropdown-menu shadow border-0">
                            <li>
                                <a class="dropdown-item py-2" href="{{ route('kendaraanmasuk.export.pdf', request()->query()) }}">
                                    <i class="bx bxs-file-pdf text-danger me-2"></i> Export PDF
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item py-2" href="{{ route('kendaraanmasuk.export.excel', request()->query()) }}">
                                    <i class="bx bxs-file-export text-success me-2"></i> Export Excel
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-4 bg-white rounded-4">
                <div class="card-body p-4">
                    <form method="GET" action="{{ route('kendaraanmasuk.index') }}" class="row g-3 align-items-end">
                        <div class="col-md-3">
                            <label class="form-label fw-bold text-secondary text-uppercase small">Tanggal</label>
                            <input type="date" name="tanggal" class="form-control"
                                value="{{ request('tanggal', date('Y-m-d')) }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold text-secondary text-uppercase small">Status Parkir</label>
                            <select name="status" class="form-select">
                                <option value="">Semua Status</option>
                                <option value="sedang parkir" {{ request('status') == 'sedang parkir' ? 'selected' : '' }}>Sedang Parkir</option>
                                <option value="sudah keluar" {{ request('status') == 'sudah keluar' ? 'selected' : '' }}>Sudah Keluar</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold text-secondary text-uppercase small">Jenis Kendaraan</label>
                            <select name="jenis_kendaraan" class="form-select">
                                <option value="">Semua Jenis</option>
                                <option value="motor" {{ request('jenis_kendaraan') == 'motor' ? 'selected' : '' }}>Motor</option>
                                <option value="mobil" {{ request('jenis_kendaraan') == 'mobil' ? 'selected' : '' }}>Mobil</option>
                            </select>
                        </div>
                        <div class="col-md-3 d-flex gap-2">
                            <button type="submit" class="btn btn-dark w-100 py-2">
                                <i class="bx bx-filter me-1"></i> Filter
                            </button>
                            <a href="{{ route('kendaraanmasuk.index') }}" class="btn btn-light border w-100 py-2 text-secondary">
                                <i class="bx bx-refresh me-1"></i> Reset
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-body p-0">
                    <div class="table-responsive p-4">
                        <table id="tableMasuk" class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr class="text-secondary text-uppercase small fw-bold">
                                    <th class="border-0 py-3">Waktu Masuk</th>
                                    <th class="border-0 py-3">Status</th>
                                    <th class="border-0 py-3">Plat Nomor</th>
                                    <th class="border-0 py-3">Jenis</th>
                                    <th class="border-0 py-3 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($data as $row)
                                    <tr>
                                        <td>
                                            <div class="fw-bold">{{ \Carbon\Carbon::parse($row->waktu_masuk)->format('d-m-Y') }}</div>
                                            <small class="text-muted">{{ \Carbon\Carbon::parse($row->waktu_masuk)->format('H:i') }}</small>
                                        </td>
                                        <td>
                                            @if($row->status_parkir === 'sedang parkir')
                                                <span class="badge bg-label-warning text-warning px-3 py-2 rounded-pill" style="background-color: #fff4e1;">
                                                    <i class="bx bxs-circle me-1 small"></i> Sedang Parkir
                                                </span>
                                            @else
                                                <span class="badge bg-label-success text-success px-3 py-2 rounded-pill" style="background-color: #e8fadf;">
                                                    <i class="bx bxs-circle me-1 small"></i> Sudah Keluar
                                                </span>
                                            @endif
                                        </td>
                                        <td class="fw-bold text-dark">{{ $row->dataKendaraan->no_polisi ?? '-' }}</td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                @if(strtolower($row->dataKendaraan->jenis_kendaraan ?? '') == 'motor')
                                                    <i class="bx bx-cycling fs-4 me-2 text-primary"></i>
                                                @else
                                                    <i class="bx bx-car fs-4 me-2 text-primary"></i>
                                                @endif
                                                {{ ucfirst($row->dataKendaraan->jenis_kendaraan ?? '-') }}
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex justify-content-center">
                                                <form action="{{ route('kendaraanmasuk.destroy', $row->id) }}"
                                                    method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                                    @csrf @method('DELETE')
                                                    <button class="btn btn-icon btn-outline-danger btn-sm rounded-circle shadow-sm" title="Hapus">
                                                        <i class="bx bx-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <!-- Handled by DataTable -->
                                @endforelse
                            </tbody>
                        </table>
                    </div>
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
            $('#tableMasuk').DataTable({
                "language": {
                    "url": "//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json"
                },
                "order": [[0, "desc"]]
            });
        });
    </script>
</body>

</html>
