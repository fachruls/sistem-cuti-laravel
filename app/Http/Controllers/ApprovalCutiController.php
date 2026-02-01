<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cuti;

class ApprovalCutiController extends Controller
{
    // tampilkan daftar cuti pending
    public function index()
    {
        $cuti = Cuti::where('status', 'pending')->get();
        return view('cuti.approval', compact('cuti'));
    }

    // approve / reject cuti
    public function approve(Request $request, $id)
    {
        $cuti = Cuti::findOrFail($id);

        $cuti->update([
            'status' => $request->status,
            'catatan_pimpinan' => $request->catatan
        ]);

        return back()->with('success', 'Status cuti berhasil diperbarui');
    }
}
