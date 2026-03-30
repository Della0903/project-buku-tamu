<h1 align="center">Data Buku Tamu</h1>
<h3 align="center">Tanggal : {{ $tanggal }}</h3>
<h3 align="center">Pukul : {{ $jam }}</h3>
<hr>

<table width="100%" border="1px" style="border-collapse:collapse;">
    <thead>
        <tr>
            <th align="center">No</th>
            <th align="center">Tanggal</th>
            <th align="center">Nama</th>
            <th align="center">Jabatan</th>
            <th align="center">Instansi</th>
            <th align="center">No HP</th>
            <th align="center">Tujuan</th>
            <th align="center">Jumlah</th>
        </tr>
    </thead>

    <tbody>
        @foreach ($tamu as $item)
            <tr>
                <td align="center">{{ $loop->iteration }}</td>
                <td align="center">
                    {{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}
                </td>
                <td>{{ $item->nama }}</td>
                <td>{{ $item->jabatan }}</td>
                <td>{{ $item->instansi }}</td>
                <td>{{ $item->no_hp }}</td>
                <td>{{ $item->tujuan }}</td>
                <td align="center">{{ $item->jumlah }}</td>
            </tr>
        @endforeach
    </tbody>
</table>