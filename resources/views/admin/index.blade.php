<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Dashboard Admin - Pengaduan Sarana</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f0f2f5; padding-top: 80px; }
        .navbar { background-color: #49535c; }
        .card { border: none; border-radius: 12px; }
        .table thead { background-color: #343a40; color: white; }
        .badge-kategori { background-color: #f8f9fa; color: #495057; border: 1px solid #dee2e6; transition: all 0.2s; }
        .badge-kategori:hover { background-color: #e9ecef; }
        .img-preview { width: 80px; height: 60px; object-fit: cover; border-radius: 8px; cursor: pointer; transition: transform 0.2s; }
        .img-preview:hover { transform: scale(1.05); }

        /* --- CSS UNTUK TABEL SCROLL --- */
        .table-responsive {
            max-height: 500px; /* Tinggi maksimal tabel */
            overflow-y: auto; /* Memunculkan scroll bar vertikal jika data panjang */
        }
        
        .table thead th {
            position: sticky;
            top: 0;
            z-index: 10;
            background-color: #88919b; /* Menahan warna header saat di-scroll */
        }
        /* --------------------------------------- */
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark fixed-top shadow">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">ADMIN PANEL</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="{{ route('admin.index') }}">Daftar Aspirasi</a>
                    </li>
                </ul>
                <div class="navbar-nav align-items-lg-center">
                    <span class="navbar-text me-3 text-white">
                        Halo, <strong>{{ Auth::user()->name }}</strong>
                    </span>
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-danger px-3">Keluar</button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mb-5">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                <strong>Berhasil!</strong> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold">Kelola Kategori Sarana</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.kategori.store') }}" method="POST" class="row g-3 mb-4">
                    @csrf
                    <div class="col-auto">
                        <input type="text" name="nama_kategori" class="form-control" placeholder="Nama Kategori Baru" required>
                    </div>
                    <div class="col-auto">
                        <button type="submit" class="btn btn-success px-4">Tambah Kategori</button>
                    </div>
                </form>
                <hr>
                <h6 class="fw-bold mb-3 text-muted">Kategori Tersedia:</h6>
                <div class="d-flex flex-wrap gap-2">
                    @forelse($kategoris as $k)
                        <div class="badge-kategori px-3 py-2 rounded-pill d-flex align-items-center">
                            <span class="me-2">{{ $k->nama_kategori }}</span>
                            <form action="{{ route('admin.kategori.destroy', $k->id) }}" method="POST" class="d-inline">
                                @csrf 
                                @method('DELETE')
                                <button type="submit" class="btn-close" style="font-size: 0.6rem" onclick="return confirm('Hapus kategori ini?')"></button>
                            </form>
                        </div>
                    @empty
                        <p class="text-muted small fst-italic">Belum ada kategori.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <form action="{{ route('admin.index') }}" method="GET" class="row g-3 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">Dari Tanggal</label>
                        <input type="date" name="tgl_mulai" class="form-control form-control-sm" value="{{ request('tgl_mulai') }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">Sampai Tanggal</label>
                        <input type="date" name="tgl_selesai" class="form-control form-control-sm" value="{{ request('tgl_selesai') }}">
                    </div>
                    <div class="col-md-6 text-md-end">
                        <button type="submit" class="btn btn-sm btn-primary px-3">Filter Rentang</button>
                        <a href="{{ route('admin.index') }}" class="btn btn-sm btn-secondary px-3">Reset</a>
                        <a href="{{ route('admin.cetak', request()->all()) }}" target="_blank" class="btn btn-sm btn-success px-3 ms-2">
                             Cetak Laporan
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold">Riwayat Aspirasi Masuk</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead>
                            <tr>
                                <th class="ps-4">Identitas & Tanggal</th>
                                <th>Laporan & Foto</th>
                                <th>Status</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($aspirasis as $item)
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-bold text-dark">{{ $item->nama }}</div>
                                    <div class="text-muted small">NIS: {{ $item->nis }}</div>
                                    <div class="badge bg-secondary mb-1" style="font-size: 0.7rem;">{{ $item->kelas }}</div>
                                    <div class="text-muted small text-nowrap">{{ $item->created_at->format('d/m/Y H:i') }}</div>
                                </td>
                                <td>
                                    <div class="fw-bold text-primary">{{ $item->kategori->nama_kategori ?? 'Umum' }}</div>
                                    <div class="text-muted small mb-2">Lokasi: {{ $item->lokasi }}</div>
                                    <p class="small mb-2 text-dark">{{ Str::limit($item->ket, 50) }}</p>
                                    @if($item->gambar)
                                        <img src="{{ asset('uploads/'.$item->gambar) }}" class="img-preview shadow-sm border" data-bs-toggle="modal" data-bs-target="#imgModal{{ $item->id }}" onerror="this.src='https://placehold.co/80x60?text=No+Image'">
                                    @endif
                                </td>
                                <td>
                                    @if($item->status == 'Menunggu')
                                        <span class="badge bg-warning text-dark">Menunggu</span>
                                    @elseif($item->status == 'Proses')
                                        <span class="badge bg-info text-white">Proses</span>
                                    @else
                                        <span class="badge bg-success text-white">Selesai</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-sm btn-primary px-3 text-nowrap" data-bs-toggle="modal" data-bs-target="#tanggapi{{ $item->id }}">
                                        Tanggapi
                                    </button>

                                    <div class="modal fade" id="tanggapi{{ $item->id }}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog text-start">
                                            <div class="modal-content">
                                                <form action="{{ route('admin.update', $item->id) }}" method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Tanggapi Laporan #{{ $item->id }}</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <p class="mb-1 text-muted small"><strong>Laporan dari {{ $item->nama }}:</strong></p>
                                                        <div class="p-2 bg-light rounded small mb-3 border fst-italic">"{{ $item->ket }}"</div>
                                                        <hr>
                                                        <div class="mb-3">
                                                            <label class="form-label fw-bold small">Update Status</label>
                                                            <select name="status" class="form-select form-select-sm" required>
                                                                <option value="Menunggu" {{ $item->status == 'Menunggu' ? 'selected' : '' }}>Menunggu</option>
                                                                <option value="Proses" {{ $item->status == 'Proses' ? 'selected' : '' }}>Proses</option>
                                                                <option value="Selesai" {{ $item->status == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                                                            </select>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label fw-bold small">Tanggapan Admin (Feedback)</label>
                                                            <textarea name="feedback" class="form-control form-control-sm" rows="4" placeholder="Tulis tanggapan..." required>{{ $item->feedback }}</textarea>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                        <button type="submit" class="btn btn-sm btn-primary px-4">Simpan Perubahan</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>

                            @if($item->gambar)
                            <div class="modal fade" id="imgModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content border-0 bg-transparent">
                                        <div class="modal-header border-0 p-0 mb-2">
                                            <button type="button" class="btn-close btn-close-white ms-auto" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body p-0 text-center">
                                            <img src="{{ asset('uploads/'.$item->gambar) }}" class="img-fluid rounded shadow-lg" style="max-height: 85vh;">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endif

                            @empty
                            <tr>
                                <td colspan="4" class="text-center py-5 text-muted fst-italic">Data tidak ditemukan.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4 px-4 d-flex justify-content-end">
                    {{ $aspirasis->appends(request()->all())->links('pagination::bootstrap-5') }}
                </div>
                </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>