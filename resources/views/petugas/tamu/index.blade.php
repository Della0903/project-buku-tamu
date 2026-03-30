@extends('layouts.app')

@section('content')
    <h1 class="h3 mb-4 text-gray-800">
        <i class="fas fa-user mr-2"></i>
        {{ $title }}
    </h1>

<div class="card">
    <div class="card-header d-flex flex-wrap justify-content-center justify-content-xl-between">
        
        <div>
            <a href="{{ route('tamuExcel') }}" class="btn btn-sm btn-success">
                <i class="fas fa-file-excel mr-2"></i>
                Excel
            </a>
            <a href="{{ route('tamuPdf') }}" class="btn btn-sm btn-danger" target='__blank'>
                <i class="fas fa-file-excel mr-2"></i>
                PDF
            </a>
        </div>

</div>
<div class="card-body">
        
        <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead class="bg-primary text-white">
                                        <tr class="text-center">
                                            <th>No</th>
                                            <th>Tanggal</th>
                                            <th>Nama</th>
                                            <th>Jabatan</th>
                                            <th>Instansi</th>
                                            <th>No HP</th>
                                            <th>Tujuan</th>
                                            <th>Jumlah</th>
                                            <th>
                                                <i class="fas fa-cog"></i>
                                            </th>
                                        </tr>
                                    </thead>
                                    
                                    <tbody>
                @foreach ($tamu as $item)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>

                        <td class="text-center">
                            {{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}
                        </td>

                        <td>{{ $item->nama }}</td>

                        <td class="text-center">
                            {{ $item->jabatan }}
                        </td>

                        <td class="text-center">
                            {{ $item->instansi }}
                        </td>

                        <td class="text-center">
                            {{ $item->no_hp }}
                        </td>

                        <td>
                            {{ $item->tujuan }}
                        </td>

                        <td class="text-center">
                            <span class="badge badge-info">
                                {{ $item->jumlah }} Orang
                            </span>
                        </td>

                        <td class="text-center">
                            <button class="btn btn-sm btn-info" data-toggle="modal" data-target="#modalTamuShow{{ $item->id }}">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="btn btn-warning btn-sm" data-toggle="modal" data-target="#suratModal{{ $item->id }}">
                                <i class="fa fa-file"></i>
                            </button>
                            @include('admin/tamu/modal')
                        </td>

                    </tr>
                @endforeach
            </tbody>
                </table>
</div>
</div>
</div>

@endsection
