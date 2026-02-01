<?php

namespace App\Http\Controllers;

use App\Models\Cuti;
use App\Models\JenisCuti;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class CutiController extends Controller
{
    // daftar cuti milik user login
    public function index()
    {
        $cuti = Cuti::where('user_id', Auth::id())->get();
        return view('cuti.index', compact('cuti'));
    }

    // form pengajuan cuti
    public function create()
    {
        $jenisCuti = JenisCuti::all();
        return view('cuti.create', compact('jenisCuti'));
    }

    // simpan pengajuan cuti
    public function store(Request $request)
    {
        $request->validate([
            'jenis_cuti_id'    => 'required|exists:jenis_cuti,id',
            'tanggal_mulai'    => 'required|date',
            'tanggal_selesai'  => 'required|date|after_or_equal:tanggal_mulai',
            'alasan'           => 'required|string'
        ]);

        $lama = now()->parse($request->tanggal_mulai)
            ->diffInDays(now()->parse($request->tanggal_selesai)) + 1;

        Cuti::create([
            'user_id'          => Auth::id(),
            'jenis_cuti_id'    => $request->jenis_cuti_id,
            'tanggal_mulai'    => $request->tanggal_mulai,
            'tanggal_selesai'  => $request->tanggal_selesai,
            'lama_hari'        => $lama,
            'alasan'           => $request->alasan,
            'status'           => 'pending'
        ]);

        return redirect()
            ->route('cuti.index')
            ->with('success', 'Pengajuan cuti berhasil diajukan');
    }

    // cetak surat cuti (PDF)
    public function cetak($id)
    {
        $cuti = Cuti::findOrFail($id);

        $pdf = Pdf::loadView('cuti.pdf', compact('cuti'))
                  ->setPaper('A4', 'portrait');

        return $pdf->stream('surat-cuti.pdf');
    }
}
