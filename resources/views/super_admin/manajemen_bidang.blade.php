@extends('layouts.internal')

@section('internal_title', 'Manajemen Rumpun Bidang')

@section('internal_content')

    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6 pb-4 border-b border-slate-100">
        <div>
            <h3 class="text-2xl font-bold text-slate-900 tracking-tight">Daftar Divisi / Bidang Internal</h3>
            <p class="text-[13px] font-medium text-slate-500 mt-1">Kelola data rumpun struktural Dinas Perhubungan Kabupaten Bojonegoro.</p>
        </div>
        <button onclick="toggleModal('modal-tambah')" class="bg-slate-900 hover:bg-slate-800 text-white text-[13px] font-bold px-5 py-2.5 rounded-full transition shadow-sm">
            ➕ Tambah Bidang
        </button>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
        @forelse($dataBidang as $b)
        <div class="ios-card bg-white p-5 flex flex-col justify-between hover:bg-slate-50/50 transition border border-slate-100">
            <div>
                <div class="flex justify-between items-start mb-4">
                    <div class="bg-slate-100 px-3 py-1 rounded-md text-[11px] font-bold text-slate-600 uppercase">
                        🏢 ID: {{ $b->id }}
                    </div>
                    <span class="text-[11px] font-bold px-3 py-1 rounded-full bg-blue-50 text-blue-600 border border-blue-100">
                        {{ $b->laporans_count }} Dokumen Tugas
                    </span>
                </div>
                <h4 class="text-lg font-bold text-slate-900 tracking-tight mb-4">{{ $b->nama_bidang }}</h4>
            </div>

            <div class="flex items-center justify-end gap-2 pt-4 border-t border-slate-50">
                <button onclick="bukaModalEdit({{ $b->id }}, '{{ $b->nama_bidang }}')" class="text-[12px] font-bold text-slate-600 bg-slate-50 border border-slate-200 px-4 py-1.5 rounded-full hover:bg-slate-100 transition">
                    Ubah
                </button>
                <form action="{{ route('super-admin.bidang.hapus', $b->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus divisi bidang ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-[12px] font-bold text-rose-600 bg-rose-50 border border-rose-100 px-4 py-1.5 rounded-full hover:bg-rose-600 hover:text-white transition">
                        Hapus
                    </button>
                </form>
            </div>
        </div>
        @empty
        <div class="col-span-full ios-card p-12 text-center text-slate-500 font-medium text-[13px] border border-dashed border-slate-300 bg-slate-50">
            📭 Belum ada data bidang operasional terdaftar di sistem.
        </div>
        @endforelse
    </div>

    <div id="modal-tambah" class="hidden fixed inset-0 z-50 bg-slate-900/40 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="ios-card bg-white w-full max-w-sm p-6 shadow-2xl border-none">
            <h3 class="text-[16px] font-bold text-slate-900 mb-5 tracking-tight">Tambah Bidang Baru</h3>
            <form action="{{ route('super-admin.bidang.simpan') }}" method="POST" class="space-y-5 text-[13px] font-medium">
                @csrf
                <div>
                    <label class="block text-slate-500 mb-2">Nama Instansi / Bidang</label>
                    <input type="text" name="nama_bidang" required placeholder="Contoh: Bidang LLAJ" class="w-full p-2.5 border border-slate-200 rounded-xl outline-none font-semibold text-slate-700 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-slate-900 transition">
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="toggleModal('modal-tambah')" class="bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold px-5 py-2.5 rounded-full text-[13px] transition">Batal</button>
                    <button type="submit" class="bg-slate-900 hover:bg-slate-800 text-white font-bold px-5 py-2.5 rounded-full text-[13px] shadow-sm transition">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <div id="modal-edit" class="hidden fixed inset-0 z-50 bg-slate-900/40 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="ios-card bg-white w-full max-w-sm p-6 shadow-2xl border-none">
            <h3 class="text-[16px] font-bold text-slate-900 mb-5 tracking-tight">Ubah Informasi Bidang</h3>
            <form id="form-edit" method="POST" class="space-y-5 text-[13px] font-medium">
                @csrf
                <div>
                    <label class="block text-slate-500 mb-2">Nama Instansi / Bidang</label>
                    <input type="text" id="edit-nama" name="nama_bidang" required class="w-full p-2.5 border border-slate-200 rounded-xl outline-none font-semibold text-slate-700 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-slate-900 transition">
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

        function bukaModalEdit(id, nama) {
            document.getElementById('form-edit').action = `/super-admin/bidang/perbarui/${id}`;
            document.getElementById('edit-nama').value = nama;
            toggleModal('modal-edit');
        }
    </script>
@endsection