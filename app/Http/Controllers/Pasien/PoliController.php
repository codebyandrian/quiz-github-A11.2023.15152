<?php

namespace App\Http\Controllers\Pasien;

use App\Http\Controllers\Controller;
use App\Models\DaftarPoli;
use App\Models\JadwalPeriksa;
use App\Models\Poli;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PoliController extends Controller
{
    public function get()
    {
        $user = Auth::user();
        $polis = Poli::all();
        $jadwal = JadwalPeriksa::with('dokter', 'dokter.poli')->get();

        return view('pasien.daftar', [
            'user' => $user,
            'polis' => $polis,
            'jadwals' => $jadwal,
        ]);
    }

    public function submit(Request $request)
    {
        $request->validate([
            'id_poli' => 'required|exists:poli,id',
            'id_jadwal' => 'required|exists:jadwal_periksa,id',
            'keluhan' => 'nullable|string',
            'id_pasien' => 'required|exists:users,id',
        ]);

        $jumlahSudahDaftar = DaftarPoli::where('id_jadwal', $request->id_jadwal)->count();

        DaftarPoli::create([
            'id_pasien' => $request->id_pasien,
            'id_jadwal' => $request->id_jadwal,
            'keluhan' => $request->keluhan,
            'no_antrian' => $jumlahSudahDaftar + 1,
        ]);

        return redirect()
            ->back()
            ->with('message', 'Berhasil Mendaftar ke Poli')
            ->with('type', 'success');
    }

    public function riwayat()
    {
        $riwayats = DaftarPoli::with([
            'jadwalPeriksa.dokter.poli',
            'periksas'
        ])
        ->where('id_pasien', Auth::id())
        ->latest()
        ->get();

        return view('pasien.riwayat', compact('riwayats'));
    }

    public function detailRiwayat($id)
    {
        $daftarPoli = DaftarPoli::with([
            'pasien',
            'jadwalPeriksa.dokter.poli',
            'periksas.detailPeriksas.obat'
        ])
        ->where('id_pasien', Auth::id())
        ->findOrFail($id);

        $periksa = $daftarPoli->periksas->first();

        if (!$periksa) {
            return redirect()->route('pasien.riwayat')
                ->with('message', 'Data pemeriksaan belum tersedia.')
                ->with('type', 'error');
        }

        return view('pasien.detail-riwayat', compact('daftarPoli', 'periksa'));
    }
}