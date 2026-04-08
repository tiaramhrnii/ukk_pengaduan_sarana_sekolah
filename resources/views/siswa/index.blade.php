<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sampaikan Aspirasi - Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f0f2f5; padding-top: 50px; padding-bottom: 50px; }
        .card { border: none; border-radius: 12px; }
        .card-header { border-radius: 12px 12px 0 0 !important; }
        .btn-primary { background-color: #0d6efd; border: none; }
        .btn-primary:hover { background-color: #0b5ed7; }
        .img-preview { width: 80px; height: 60px; object-fit: cover; border-radius: 8px; cursor: pointer; transition: 0.3s; }
        .img-preview:hover { opacity: 0.8; transform: scale(1.05); }
    </style>
</head>
<body>

    <div class="container">
        <div class="row g-4">
            <div class="col-lg-5">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white py-3">
                        <h5 class="mb-0 fw-bold">Sampaikan Aspirasi Anda</h5>
                    </div>
                    <div class="card-body p-4">
                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        <form action="{{ route('aspirasi.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label fw-bold">NIS (Nomor Induk Siswa)</label>
                                <input type="text" name="nis" class="form-control" placeholder="Masukkan NIS" required>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Nama Lengkap</label>
                                    <input type="text" name="nama" class="form-control" placeholder="Nama Anda" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Kelas</label>
                                    <input type="text" name="kelas" class="form-control" placeholder="Contoh: XII RPL 2" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Kategori Sarana</label>
                                <select name="id_kategori" class="form-select" required>
                                    <option value="" selected disabled>Pilih Kategori...</option>
                                    @foreach($kategoris as $k)
                                        <option value="{{ $k->id }}">{{ $k->nama_kategori }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Lokasi / Ruangan</label>
                                <input type="text" name="lokasi" class="form-control" placeholder="Contoh: Lab C6" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Keterangan Masalah</label>
                                <textarea name="ket" class="form-control" rows="3" placeholder="Jelaskan detail kerusakan..." required></textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Foto Bukti (Gambar)</label>
                                <input type="file" name="gambar" class="form-control" accept="image/*">
                            </div>

                            <button type="submit" class="btn btn-primary w-100 py-2 fw-bold shadow-sm">Kirim Laporan</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="card shadow">
                    <div class="card-header bg-dark text-white py-3 d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-bold">Histori Pengaduan Anda</h5>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-danger text-white">Keluar</button>
                        </form>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0 align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-3">Identitas & Tanggal</th>
                                        <th>Laporan & Foto</th>
                                        <th>Status</th>
                                        <th style="min-width: 200px;">Diskusi (Feedback)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($aspirasis as $item)
                                    <tr>
                                        <td class="ps-3">
                                            <span class="fw-bold">{{ $item->nama }}</span><br>
                                            <small class="text-muted">{{ $item->nis }}</small><br>
                                            <small class="badge bg-secondary mb-1">{{ $item->kelas }}</small><br>
                                            <small class="text-muted small">{{ $item->created_at->format('d/m/Y H:i') }}</small>
                                        </td>
                                        <td>
                                            <span class="fw-bold text-primary">{{ $item->kategori->nama_kategori ?? 'Umum' }}</span><br>
                                            <small class="text-muted d-block mb-2">{{ $item->lokasi }}</small>
                                            
                                            @if($item->gambar)
                                                <img src="{{ asset('uploads/' . $item->gambar) }}" 
                                                     class="img-preview border shadow-sm" 
                                                     alt="Bukti"
                                                     data-bs-toggle="modal" 
                                                     data-bs-target="#modalGambar{{ $item->id }}">

                                                <div class="modal fade" id="modalGambar{{ $item->id }}" tabindex="-1" aria-hidden="true">
                                                    <div class="modal-dialog modal-dialog-centered">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title">Rincian Laporan</h5>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                            </div>
                                                            <div class="modal-body text-center">
                                                                <img src="{{ asset('uploads/' . $item->gambar) }}" class="img-fluid rounded shadow mb-3">
                                                                <div class="text-start bg-light p-3 rounded">
                                                                    <p class="mb-1"><strong>Keterangan Masalah:</strong></p>
                                                                    <p class="text-muted mb-0 small">{{ $item->ket }}</p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @else
                                                <small class="text-muted fst-italic">Tanpa Foto</small>
                                            @endif
                                        </td>
                                        <td>
                                            @if($item->status == 'Menunggu')
                                                <span class="badge bg-warning text-dark shadow-sm">Menunggu</span>
                                            @elseif($item->status == 'Proses')
                                                <span class="badge bg-info shadow-sm">Proses</span>
                                            @else
                                                <span class="badge bg-success shadow-sm">Selesai</span>
                                            @endif
                                        </td>
                                        <td class="pe-3">
                                            @if($item->feedback)
                                                <div class="p-2 bg-light border rounded mb-2 small shadow-sm">
                                                    <strong class="text-dark">Admin:</strong> 
                                                    <span class="d-block">{{ $item->feedback }}</span>
                                                </div>
                                                
                                                @if($item->tanggapan_siswa)
                                                    <div class="p-2 bg-primary text-white rounded small shadow-sm">
                                                        <strong>Anda:</strong> 
                                                        <span class="d-block">{{ $item->tanggapan_siswa }}</span>
                                                    </div>
                                                @else
                                                    <form action="{{ route('aspirasi.tanggapi', $item->id) }}" method="POST">
                                                        @csrf
                                                        <div class="input-group input-group-sm">
                                                            <input type="text" name="tanggapan_siswa" class="form-control" placeholder="Balas admin..." required>
                                                            <button class="btn btn-primary" type="submit">Kirim</button>
                                                        </div>
                                                    </form>
                                                @endif
                                            @else
                                                <span class="text-muted small fst-italic">Menunggu tanggapan admin...</span>
                                            @endif
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-5 text-muted">Belum ada laporan masuk.</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>