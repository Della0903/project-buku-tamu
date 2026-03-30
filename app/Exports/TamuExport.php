<?php

namespace App\Exports;

use App\Models\Tamu;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class TamuExport implements FromView
{
    public function view(): View
    {
        $data = array(
            'tamu'    => Tamu::orderBy('tanggal','desc')->get(),
            'tanggal' => now()->format('d-m-Y'),
            'jam'     => now()->format('H.i.s'),
        );

        return view('admin.tamu.excel', $data);
    }
}