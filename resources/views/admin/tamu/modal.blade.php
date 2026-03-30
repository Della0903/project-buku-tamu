<!-- Modal -->
<div class="modal fade" id="exampleModal{{ $item->id }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="exampleModalLabel">
                    Hapus {{ $title }} ?
                </h5>
                <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" class="text-black">&times;</span>
                </button>
            </div>
        <div class="modal-body text-left">
            <div class="row">
                <div class="col-6">Tanggal</div>
                <div class="col-6">
                    : {{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}
                </div>
            </div>
            <div class="row">
                <div class="col-6">Nama</div>
                <div class="col-6">
                    : {{ $item->nama }}
                </div>
            </div>
            <div class="row">
                <div class="col-6">Jabatan</div>
                <div class="col-6">
                    : {{ $item->jabatan }}
                </div>
            </div>
            <div class="row">
                <div class="col-6">Instansi</div>
                <div class="col-6">
                    : {{ $item->instansi }}
                </div>
            </div>
            <div class="row">
                <div class="col-6">No HP</div>
                <div class="col-6">
                    : {{ $item->no_hp }}
                </div>
            </div>
            <div class="row">
                <div class="col-6">Tujuan</div>
                <div class="col-6">
                    : {{ $item->tujuan }}
                </div>
            </div>
            <div class="row">
                <div class="col-6">Jumlah</div>
                    <div class="col-6">
                        : 
                        <span class="badge badge-info">
                        {{ $item->jumlah }} Orang
                        </span>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">
                        <i class="fas fa-times"></i>
                        Tutup
                    </button>
                <form action="{{ route('tamuDestroy', $item->id) }}" method="POST">
                    @csrf
                    @method('delete')
                    <button type="submit" class="btn btn-danger btn-sm">
                        <i class="fas fa-trash"></i>
                        Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>


<!-- modalTamuShow -->
<div class="modal fade" id="modalTamuShow{{ $item->id }}" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">       
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title">
                    Detail {{ $title }} 
                </h5>
                <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" class="text-black">&times;</span>
                </button>
            </div>
            <div class="modal-body text-left">
                <div class="row">
                    <div class="col-6">Tanggal</div>
                    <div class="col-6">
                        : {{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}
                    </div>
                </div>
                <div class="row">
                    <div class="col-6">Nama</div>
                    <div class="col-6">
                        : {{ $item->nama }}
                    </div>
                </div>
                <div class="row">
                    <div class="col-6">Jabatan</div>
                    <div class="col-6">
                        : {{ $item->jabatan }}
                    </div>
                </div>
                <div class="row">
                    <div class="col-6">Instansi</div>
                    <div class="col-6">
                        : {{ $item->instansi }}
                    </div>
                </div>
                <div class="row">
                    <div class="col-6">No HP</div>
                    <div class="col-6">
                        : {{ $item->no_hp }}
                    </div>
                </div>
                <div class="row">
                    <div class="col-6">Tujuan</div>
                    <div class="col-6">
                        : {{ $item->tujuan }}
                    </div>
                </div>
                <div class="row">
                    <div class="col-6">Jumlah</div>
                        <div class="col-6">
                            : 
                        <span class="badge badge-info">
                            {{ $item->jumlah }} Orang
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<!-- Modal Surat Tugas -->
<div class="modal fade" id="suratModal{{ $item->id }}" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-xl ">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"></h5>
                    <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true" class="text-black">&times;</span>
                    </button>
                </div>
            <div class="modal-body">
                @if($item->surat_tugas)
                    @php
                    $ext = pathinfo($item->surat_tugas, PATHINFO_EXTENSION);
                @endphp            
            <div class="mb-3">
                @if($ext == 'pdf')
                    <embed src="{{ asset('storage/' . $item->surat_tugas) }}" width="100%" height="600px" type="application/pdf">
                @elseif(in_array($ext,['png','jpg','jpeg']))
                    <img src="{{ asset('storage/' . $item->surat_tugas) }}" width="100%" height="600px" style="object-fit:contain;">
                @else
                    <p class="text-warning">Format file tidak didukung</p>
                @endif
            </div>
                @else
                    <p class="text-danger">File tidak tersedia</p>
                @endif
            </div>
        </div>
    </div>
</div>