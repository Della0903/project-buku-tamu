<!DOCTYPE html>
<html>
<head>
    <title>Form Buku Tamu</title>
    <link href="{{ asset('enno/assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    
    <style>
        body {
            background: linear-gradient(135deg, #e3f2fd, #ffffff);
        }
        .card {
            border-radius: 15px;
        }
        .form-control {
            border-radius: 10px;
        }
        .btn {
            border-radius: 10px;
            padding: 8px 20px;
        }
    </style>
</head>
<body>
    <div class="container mt-5 mb-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow-lg border-0">
                    <div class="card-body p-4">
                        <h3 class="text-center fw-bold mb something">
                            📖 Form Buku Tamu
                        </h3>
                    <p class="text-center text-muted mb-4">
                        Silakan isi data kunjungan dengan lengkap dan benar
                    </p>
                        @if(session('success'))
                            <div class="alert alert-success text-center">
                                {{ session('success') }}
                            </div>
                        @endif
                            <form action="{{ route('form.tamu.store') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label">Tanggal</label>
                                    <input type="date" name="tanggal" class="form-control" value="{{ date('Y-m-d') }}">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Nama</label>
                                    <input type="text" name="nama" class="form-control">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Jabatan</label>
                                    <input type="text" name="jabatan" class="form-control">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Instansi</label>
                                    <input type="text" name="instansi" class="form-control">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">No HP</label>
                                    <input type="text" name="no_hp" class="form-control" maxlength="15" onkeypress="return event.charCode >= 48 && event.charCode <= 57" oninput="this.value=this.value.replace(/[^0-9]/g,'')">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Tujuan</label>
                                    <textarea name="tujuan" class="form-control" rows="3"></textarea>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Jumlah Anggota</label>
                                    <input type="number" name="jumlah" class="form-control" min="1">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Upload Surat Tugas</label>
                                    <input type="file" name="surat_tugas" class="form-control" accept=".pdf,.png,.jpg,.jpeg,.doc,.docx">
                                </div>

                                <div class="d-flex justify-content-between mt-4">
                                    <button type="submit" class="btn btn-primary fw-bold">
                                        Kirim Data
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>