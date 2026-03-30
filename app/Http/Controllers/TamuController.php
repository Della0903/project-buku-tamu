<?php

namespace App\Http\Controllers;

use App\Exports\TamuExport;
use App\Models\Tamu;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

class TamuController extends Controller
{
    public function index(){
        $user = Auth::user();

        if ($user->role=='Admin') {
            $data = array(
            'title'             => 'Data Tamu',
            'menuAdminTamu'     => 'active',
            'tamu'              => \App\Models\Tamu::latest()->get()
        );
        return view('admin.tamu.index',$data);
        }else{
            $data = array(
            'title'             => 'Data Tamu',
            'menuPetugasTamu'   => 'active',
            'tamu'              => \App\Models\Tamu::latest()->get()
        );
        return view('petugas.tamu.index',$data);
        }
    }

    public function create()
{
    return view('form_tamu');
}

public function store(Request $request)
{
    $request->validate([
        'tanggal'  => 'required',
        'nama'     => 'required',
        'jabatan'  => 'required',
        'instansi' => 'required',
        'no_hp'    => 'required|numeric|digits_between:10,15',
        'tujuan'   => 'required',
        'jumlah'   => 'required|numeric|min:1',
        'surat_tugas'   => 'nullable|mimes:pdf,png,jpg,jpeg,doc,docx|max:2048'
    ],[
        'tanggal.required'  => 'Tanggal Tidak Boleh Kosong',
        'nama.required'     => 'Nama Tidak Boleh Kosong',
        'jabatan.required'  => 'Jabatan Tidak Boleh Kosong',
        'instansi.required' => 'Instansi Tidak Boleh Kosong',
        'no_hp.numeric'    => 'No HP Tidak Boleh Kosong',
        'tujuan.required'   => 'Tujuan Tidak Boleh Kosong',
        'jumlah.required'   => 'Jumlah Anggota Tidak Boleh Kosong',
        'jumlah.numeric'    => 'Jumlah Harus Angka',
        'jumlah.min'        => 'Jumlah Minimal 1',
        'surat_tugas.nullable'  => 'Surat Tugas Wajib Di Upload',
    ]);

    $filePath = null;
    if ($request->hasFile('surat_tugas')){
        $filePath = $request->file('surat_tugas')->store('surat_tugas','public');
    }

    $tamu = new Tamu;
    $tamu->tanggal   = $request->tanggal;
    $tamu->nama      = $request->nama;
    $tamu->jabatan   = $request->jabatan;
    $tamu->instansi  = $request->instansi;
    $tamu->no_hp     = $request->no_hp;
    $tamu->tujuan    = $request->tujuan;
    $tamu->jumlah    = $request->jumlah;
    $tamu->surat_tugas  = $filePath;
    $tamu->save();

    return redirect()->route('welcome')->with('success','Terimakasih sudah mengisi Buku Tamu');
}

    public function destroy($id)
{
    $tamu = \App\Models\Tamu::findOrFail($id);
    $tamu->delete();

    return redirect()->route('tamu')->with('success','Data Berhasil Di Hapus');
}

    public function excel(){
        $user = Auth::user();
        $filename = now()->format('d-m-Y_H.i.s');

        if ($user->role=='Admin') {
            return Excel::download(new TamuExport, 'DataTamu_'.$filename.'.xlsx');
        }else{
            return Excel::download(new TamuExport, 'DataTamu_'.$filename.'.xlsx');
        }

    }

    public function pdf(){
        $user = Auth::user();
        $filename = now()->format('d-m-Y_H.i.s');

        if ($user->role=='Admin') {
            $data = array(
            'tamu'          => Tamu::get(),
            'tanggal'       => now()->format('d-m-Y'),
            'jam'           => now()->format('H.i.s'),
        );

        $pdf = Pdf::loadView('admin/tamu/pdf', $data);
        return $pdf->setPaper('a4', 'landscape')->stream('DataTamu_'.$filename.'.pdf');
        } else {
            $data = array(
            'tamu'          => Tamu::get(),
            'tanggal'       => now()->format('d-m-Y'),
            'jam'           => now()->format('H.i.s'),
        );

        $pdf = Pdf::loadView('petugas/tamu/pdf', $data);
        return $pdf->setPaper('a4', 'landscape')->stream('DataTamu_'.$filename.'.pdf');
        }
        
    }

    public function downloadSurat($id)
{
    $tamu = Tamu::findOrFail($id);

    $ext = pathinfo($tamu->surat_tugas, PATHINFO_EXTENSION);

    $namaFile = 'Surat_Tugas_' . Str::slug($tamu->nama) . '.' . $ext;

    return Storage::disk('public')->download($tamu->surat_tugas, $namaFile);
}
}
