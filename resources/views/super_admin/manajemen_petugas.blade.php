@extends('layouts.internal')

@section('internal_title', 'Manajemen Personil Internal')

@section('internal_content')

    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6 pb-4 border-b border-slate-100">
        <div>
            <h3 class="text-2xl font-bold text-slate-900 tracking-tight">Daftar Personil (Admin Bidang & Petugas)</h3>
            <p class="text-[13px] font-medium text-slate-500 mt-1">Kelola penugasan akun personil internal operasional SIPP.</p>
        </div>
        <button onclick="toggleModal('modal-tambah')" class="bg-slate-900 hover:bg-slate-800 text-white text-[13px] font-bold px-5 py-2.5 rounded-full transition shadow-sm">
            ➕ Tambah Personil
        </button>
    </div>

    <div class="ios-card bg-white overflow-hidden border border-slate-100">
        <div class="overflow-x-auto">
            @if($dataPetugas->isEmpty())
                <div class="p-16 text-center text-slate-500 font-medium text-[13px]">
                    📭 Belum ada personil yang terdaftar di sistem.
                </div>
            @else
                <table class="w-full text-left text-[13px] border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-100 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                            <th class="p-4 pl-6">Nama Personil</th>
                            <th class="p-4">Kontak / Email</th>
                            <th class="p-4">Peran & Bidang</th>
                            <th class="p-4 text-center">Status & Tindakan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700 font-semibold">
                        @php
                            $groupedPetugas = $dataPetugas->sortBy(function($item) {
                                return $item->bidang ? $item->bidang->nama_bidang : 'Z_Belum Ditentukan';
                            })->groupBy(function($item) {
                                return $item->bidang ? $item->bidang->nama_bidang : 'Belum Ditentukan';
                            });
                        @endphp

                        @foreach($groupedPetugas as $namaBidang => $petugasGroup)
                        <tr class="bg-slate-50/80 border-y border-slate-100">
                            <td colspan="4" class="px-6 py-3">
                                <h4 class="text-[12px] font-bold text-slate-800 uppercase tracking-widest flex items-center gap-2">
                                    🏢 BIDANG: {{ $namaBidang }} 
                                    <span class="bg-indigo-100 text-indigo-700 px-2 py-0.5 rounded-md text-[11px] font-bold">{{ $petugasGroup->count() }} PERSONIL</span>
                                </h4>
                            </td>
                        </tr>
                        
                        @foreach($petugasGroup as $p)
                        <tr class="hover:bg-slate-50/50 transition">
                            <td class="p-4 pl-6">
                                <div class="font-bold text-slate-900 text-[14px]">{{ $p->name }}</div>
                                <div class="text-[11px] text-indigo-700 font-bold uppercase tracking-wider mt-1 bg-indigo-50 border border-indigo-100 px-2 py-0.5 rounded w-fit">{{ $p->kode_pengguna ?? ('ID-'.$p->id) }}</div>
                            </td>
                            
                            <td class="p-4">
                                <div class="text-slate-900 font-semibold">{{ $p->email }}</div>
                                <div class="text-[11px] text-slate-500 font-mono mt-0.5">📞 {{ $p->phone_number ?? '-' }}</div>
                            </td>

                            <td class="p-4 space-y-1">
                                <div>
                                    <span class="inline-block bg-slate-100 text-slate-600 border border-slate-200 text-[10px] px-2 py-0.5 rounded-md font-bold uppercase tracking-wide">
                                        {{ $p->role === 'admin_bidang' ? 'Admin Bidang' : 'Petugas Lapangan' }}
                                    </span>
                                </div>
                            </td>

                            <td class="p-4 text-center whitespace-nowrap">
                                <div class="flex justify-center items-center gap-1.5">
                                    <form action="{{ route('super-admin.petugas.toggle', $p->id) }}" method="POST">
                                        @csrf
                                        @if($p->status_aktif)
                                            <button type="submit" onclick="return confirm('Nonaktifkan akun ini?')" class="text-[11px] font-bold text-amber-700 bg-amber-50 border border-amber-200 px-3 py-1.5 rounded-full hover:bg-amber-600 hover:text-white transition">
                                                Nonaktifkan
                                            </button>
                                        @else
                                            <button type="submit" onclick="return confirm('Aktifkan kembali akun ini?')" class="text-[11px] font-bold text-emerald-700 bg-emerald-50 border border-emerald-200 px-3 py-1.5 rounded-full hover:bg-emerald-600 hover:text-white transition">
                                                Aktifkan
                                            </button>
                                        @endif
                                    </form>
                                    <button onclick="bukaModalEdit({{ $p->id }}, '{{ $p->name }}', '{{ $p->email }}', '{{ $p->bidang_id }}', '{{ $p->phone_number }}', '{{ $p->role }}')" class="text-[11px] font-bold text-slate-700 bg-slate-50 border border-slate-200 px-4 py-1.5 rounded-full hover:bg-slate-100 transition">
                                        Ubah
                                    </button>
                                    <form action="{{ route('super-admin.petugas.hapus', $p->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-[11px] font-bold text-rose-600 bg-rose-50 border border-rose-100 px-4 py-1.5 rounded-full hover:bg-rose-600 hover:text-white transition">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>

    <div id="modal-tambah" class="hidden fixed inset-0 z-50 bg-slate-900/40 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="ios-card bg-white w-full max-w-sm p-6 shadow-2xl border-none">
            <h3 class="text-[16px] font-bold text-slate-900 mb-5 tracking-tight">Registrasi Petugas Baru</h3>
            <form action="{{ route('super-admin.petugas.simpan') }}" method="POST" class="space-y-4 text-[13px] font-medium">
                @csrf
                <div>
                    <label class="block text-slate-500 mb-1.5">Nama Lengkap Personil</label>
                    <input type="text" name="name" required placeholder="Contoh: Bripka Ahmad Riza" class="w-full p-2.5 border border-slate-200 rounded-xl outline-none font-semibold text-slate-700 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-slate-900 transition">
                </div>
                <div>
                    <label class="block text-slate-500 mb-1.5">Alamat Email Login</label>
                    <input type="email" name="email" required placeholder="petugas@mail.com" class="w-full p-2.5 border border-slate-200 rounded-xl outline-none font-semibold text-slate-700 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-slate-900 transition">
                </div>
                <div>
                    <label class="block text-slate-500 mb-1.5">No. WhatsApp Aktif</label>
                    <input type="text" name="phone_number" placeholder="08123456789" class="w-full p-2.5 border border-slate-200 rounded-xl outline-none font-semibold text-slate-700 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-slate-900 transition">
                </div>
                <div>
                    <label class="block text-slate-500 mb-1.5">Peran / Hak Akses</label>
                    <select name="role" required class="w-full p-2.5 border border-slate-200 rounded-xl outline-none font-semibold text-slate-700 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-slate-900 transition">
                        <option value="">-- Pilih Peran --</option>
                        <option value="admin_bidang">Admin Bidang</option>
                        <option value="petugas_lapangan">Petugas Lapangan</option>
                    </select>
                </div>
                <div>
                    <label class="block text-slate-500 mb-1.5">Naungan Rumpun Bidang Kerja</label>
                    <select name="bidang_id" required class="w-full p-2.5 border border-slate-200 rounded-xl outline-none font-semibold text-slate-700 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-slate-900 transition">
                        <option value="">-- Pilih Bidang --</option>
                        @foreach($daftarBidang as $b)
                            <option value="{{ $b->id }}">{{ $b->nama_bidang }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-slate-500 mb-1.5">Kata Sandi Default Akun</label>
                    <input type="password" name="password" required placeholder="Minimal 6 karakter" class="w-full p-2.5 border border-slate-200 rounded-xl outline-none font-semibold text-slate-700 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-slate-900 transition">
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="toggleModal('modal-tambah')" class="bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold px-5 py-2.5 rounded-full text-[13px] transition">Batal</button>
                    <button type="submit" class="bg-slate-900 hover:bg-slate-800 text-white font-bold px-5 py-2.5 rounded-full text-[13px] shadow-sm transition">Daftarkan</button>
                </div>
            </form>
        </div>
    </div>

    <div id="modal-edit" class="hidden fixed inset-0 z-50 bg-slate-900/40 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="ios-card bg-white w-full max-w-sm p-6 shadow-2xl border-none">
            <h3 class="text-[16px] font-bold text-slate-900 mb-5 tracking-tight">Ubah Akun Personil</h3>
            <form id="form-edit" method="POST" class="space-y-4 text-[13px] font-medium">
                @csrf
                <div>
                    <label class="block text-slate-500 mb-1.5">Nama Lengkap Personil</label>
                    <input type="text" id="edit-nama" name="name" required class="w-full p-2.5 border border-slate-200 rounded-xl outline-none font-semibold text-slate-700 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-slate-900 transition">
                </div>
                <div>
                    <label class="block text-slate-500 mb-1.5">Alamat Email Login</label>
                    <input type="email" id="edit-email" name="email" required class="w-full p-2.5 border border-slate-200 rounded-xl outline-none font-semibold text-slate-700 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-slate-900 transition">
                </div>
                <div>
                    <label class="block text-slate-500 mb-1.5">No. WhatsApp Aktif</label>
                    <input type="text" id="edit-kontak" name="phone_number" class="w-full p-2.5 border border-slate-200 rounded-xl outline-none font-semibold text-slate-700 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-slate-900 transition">
                </div>
                <div>
                    <label class="block text-slate-500 mb-1.5">Peran / Hak Akses</label>
                    <select id="edit-role" name="role" required class="w-full p-2.5 border border-slate-200 rounded-xl outline-none font-semibold text-slate-700 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-slate-900 transition">
                        <option value="">-- Pilih Peran --</option>
                        <option value="admin_bidang">Admin Bidang</option>
                        <option value="petugas_lapangan">Petugas Lapangan</option>
                    </select>
                </div>
                <div>
                    <label class="block text-slate-500 mb-1.5">Naungan Rumpun Bidang Kerja</label>
                    <select id="edit-bidang" name="bidang_id" required class="w-full p-2.5 border border-slate-200 rounded-xl outline-none font-semibold text-slate-700 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-slate-900 transition">
                        @foreach($daftarBidang as $b)
                            <option value="{{ $b->id }}">{{ $b->nama_bidang }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-slate-500 mb-1.5">Ubah Kata Sandi <span class="text-slate-400 font-normal">(Kosongkan jika tidak diganti)</span></label>
                    <input type="password" name="password" placeholder="Ketik sandi baru..." class="w-full p-2.5 border border-slate-200 rounded-xl outline-none font-semibold text-slate-700 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-slate-900 transition">
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="toggleModal('modal-edit')" class="bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold px-5 py-2.5 rounded-full text-[13px] transition">Batal</button>
                    <button type="submit" class="bg-slate-900 hover:bg-slate-800 text-white font-bold px-5 py-2.5 rounded-full text-[13px] shadow-sm transition">Perbarui</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function toggleModal(modalId) {
            const modal = document.getElementById(modalId);
            modal.classList.toggle('hidden');
        }

        function bukaModalEdit(id, nama, email, bidangId, kontak, role) {
            document.getElementById('form-edit').action = `/super-admin/petugas/perbarui/${id}`;
            document.getElementById('edit-nama').value = nama;
            document.getElementById('edit-email').value = email;
            document.getElementById('edit-bidang').value = bidangId;
            document.getElementById('edit-kontak').value = kontak;
            document.getElementById('edit-role').value = role;
            toggleModal('modal-edit');
        }
    </script>
@endsection