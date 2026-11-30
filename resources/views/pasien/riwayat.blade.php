<x-layouts.app title="Riwayat Pendaftaran Poli">

    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-slate-800">
            Riwayat Pendaftaran Poli
        </h2>
        <a href="{{ route('pasien.daftar') }}"
            class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg transition">
            + Daftar Poli Baru
        </a>
    </div>

    @if (session('message'))
    <div class="alert {{ session('type') == 'error' ? 'alert-error' : 'alert-success' }} mb-4 shadow-sm">
        <span>{{ session('message') }}</span>
    </div>
    @endif

    <div class="card bg-base-100 shadow-sm rounded-2xl border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="table table-zebra w-full">
                <thead class="bg-slate-100 text-slate-600 text-xs uppercase tracking-wider">
                    <tr>
                        <th class="px-6 py-4">No</th>
                        <th class="px-6 py-4">Poli</th>
                        <th class="px-6 py-4">Dokter</th>
                        <th class="px-6 py-4">Tanggal & Jadwal</th>
                        <th class="px-6 py-4">No. Antrian</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-sm">
                    @forelse ($riwayats as $index => $item)
                        @php
                            $periksa = $item->periksas->first();
                        @endphp
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-6 py-4 text-slate-500">{{ $index + 1 }}</td>
                            <td class="px-6 py-4 font-semibold text-slate-800">
                                {{ optional($item->jadwalPeriksa->dokter->poli)->nama_poli ?? '-' }}
                            </td>
                            <td class="px-6 py-4 text-slate-700">
                                Dr. {{ optional($item->jadwalPeriksa->dokter)->nama ?? '-' }}
                            </td>
                            <td class="px-6 py-4 text-slate-600">
                                <div class="font-medium text-slate-800">
                                    {{ $periksa ? \Carbon\Carbon::parse($periksa->tgl_periksa)->format('d/m/Y') : $item->created_at->format('d/m/Y') }}
                                </div>
                                <div class="text-xs text-slate-500">
                                    {{ $item->jadwalPeriksa->hari ?? '-' }} ({{ $item->jadwalPeriksa->jam_mulai ?? '' }} - {{ $item->jadwalPeriksa->jam_selesai ?? '' }})
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 rounded-full bg-indigo-100 text-indigo-700 font-bold text-xs">
                                    {{ $item->no_antrian }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                @if ($periksa)
                                    <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-700 font-semibold text-xs">
                                        Sudah Diperiksa
                                    </span>
                                @else
                                    <span class="px-3 py-1 rounded-full bg-amber-100 text-amber-700 font-semibold text-xs">
                                        Belum Diperiksa
                                    </span>
                                @endif
                            </td>
                           <td class="px-6 py-4 text-center whitespace-nowrap">
                            @if ($periksa)
                                <a href="{{ route('pasien.riwayat.detail', $item->id) }}"
                                    class="inline-flex items-center justify-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-lg whitespace-nowrap transition">
                                    <i class="fas fa-eye"></i>
                                    <span>Detail</span>
                                </a>
                            @else
                                <span class="text-xs text-slate-400 italic">Menunggu</span>
                            @endif
                        </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-slate-400">
                                Belum ada riwayat pendaftaran poli.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</x-layouts.app>