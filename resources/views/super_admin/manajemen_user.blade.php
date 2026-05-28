@extends('layouts.internal')

@section('internal_title', 'Manajemen Akun Pelapor')

@section('internal_content')

    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6 pb-4 border-b border-slate-100">
        <div>
            <h3 class="text-2xl font-bold text-slate-900 tracking-tight">Basis Data Akun Masyarakat (Pelapor)</h3>
            <p class="text-[13px] font-medium text-slate-500 mt-1">Pantau dan kelola hak akses akun publik warga Bojonegoro di SIPP.</p>
        </div>
        
        <form action="{{ route('super-admin.user.indeks') }}" method="GET" class="w-full sm:w-72 relative flex items-center">
            <span class="absolute left-3 text-slate-400 text-[13px]">🔍</span>
            <input type="text" name="cari" value="{{ $cari ?? '' }}" placeholder="Cari nama, email, atau nomor..." class="w-full pl-9 pr-4 py-2 border border-slate-200 rounded-full text-[13px] outline-none bg-white font-medium focus:ring-2 focus:ring-slate-900 focus:border-transparent transition shadow-sm">
        </form>
    </div>

    <div class="mb-5 flex items-center">
        <span class="text-[12px] font-bold text-slate-500 bg-slate-50 border border-slate-200 px-3 py-1.5 rounded-full">
            Terdaftar: <span class="text-slate-900 font-bold ml-1">{{ $dataUser->total() }} Masyarakat umum</span>
        </span>
    </div>

    <div class="ios-card bg-white overflow-hidden border border-slate-100">
        <div class="overflow-x-auto">
            @if($dataUser->isEmpty())
                <div class="p-16 text-center text-slate-500 font-medium text-[13px]">
                    📭 Tidak ada data akun pelapor masyarakat yang ditemukan.
                </div>
            @else
                <table class="w-full text-left text-[13px] border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-100 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                            <th class="p-4 pl-6">Profil Nama</th>
                            <th class="p-4">Alamat Email</th>
                            <th class="p-4">No. WhatsApp</th>
                            <th class="p-4 text-center">Status Akses</th>
                            <th class="p-4 text-center">Tindakan Kontrol</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700 font-semibold">
                        @foreach($dataUser as $u)
                        <tr class="hover:bg-slate-50/50 transition border-b border-slate-100 last:border-0">
                            <td class="p-4 pl-6">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-full bg-slate-50 flex items-center justify-center font-bold text-slate-600 uppercase text-[12px] border border-slate-200">
                                        {{ substr($u->name, 0, 2) }}
                                    </div>
                                    <div>
                                        <div class="font-bold text-slate-900 text-[14px] leading-tight">{{ $u->name }}</div>
                                        <div class="text-[11px] text-indigo-700 font-bold uppercase tracking-wider mt-1 bg-indigo-50 border border-indigo-100 px-2 py-0.5 rounded w-fit">{{ $u->kode_pengguna ?? ('UID-'.$u->id) }}</div>
                                    </div>
                                </div>
                            </td>

                            <td class="p-4 text-slate-800 font-medium">{{ $u->email }}</td>

                            <td class="p-4 font-mono text-slate-600 text-[12px]">{{ $u->phone_number ?? '-' }}</td>

                            <td class="p-4 text-center whitespace-nowrap">
                                @if($u->status_aktif === 0 || $u->status_aktif === false)
                                    <span class="bg-rose-50 text-rose-700 border border-rose-100 text-[11px] font-bold px-3 py-1 rounded-full">Suspended</span>
                                @else
                                    <span class="bg-emerald-50 text-emerald-700 border border-emerald-100 text-[11px] font-bold px-3 py-1 rounded-full">Aktif</span>
                                @endif
                            </td>

                            <td class="p-4 text-center whitespace-nowrap">
                                <div class="flex justify-center items-center gap-2">
                                    <form action="{{ route('super-admin.user.toggle', $u->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="text-[12px] font-bold px-4 py-1.5 rounded-full border transition {{ $u->status_aktif === 0 ? 'bg-emerald-50 border-emerald-200 text-emerald-700 hover:bg-emerald-600 hover:text-white' : 'bg-slate-50 border-slate-200 text-slate-600 hover:bg-slate-900 hover:text-white' }}">
                                            {{ $u->status_aktif === 0 ? 'Aktifkan' : 'Suspend' }}
                                        </button>
                                    </form>

                                    <form action="{{ route('super-admin.user.hapus', $u->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun warga ini secara permanen?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-[12px] font-bold text-rose-600 bg-rose-50 border border-rose-100 px-4 py-1.5 rounded-full hover:bg-rose-600 hover:text-white transition">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                
                <div class="p-3 border-t border-slate-100 bg-slate-50/30">
                    {{ $dataUser->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection