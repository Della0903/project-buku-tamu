<table border="1">
    <thead>
        <tr>
            <th colspan="8" align="center"><strong>Data Buku Tamu</strong></th>
        </tr>
        <tr>
            <th colspan="8" align="center">
                Tanggal Export : {{ $tanggal }}
            </th>
        </tr>
        <tr>
            <th colspan="8" align="center">
                Pukul : {{ $jam }}
            </th>
        </tr>

        <tr>
            <th width="5" align="center">No</th>
            <th width="15" align="center">Tanggal</th>
            <th width="20" align="center">Nama</th>
            <th width="20" align="center">Jabatan</th>
            <th width="20" align="center">Instansi</th>
            <th width="20" align="center">No HP</th>
            <th width="25" align="center">Tujuan</th>
            <th width="10" align="center">Jumlah</th>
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