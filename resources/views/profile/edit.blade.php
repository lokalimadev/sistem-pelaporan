@extends('layouts.internal')

@section('internal_title', 'Pengaturan Profil Akun')

@section('internal_content')

    @php
        // Logika dinamis untuk membaca data role pengguna yang sedang login
        $roleLabel = [
            'super_admin' => 'Super Admin',
            'admin_bidang' => 'Admin Bidang',
            'petugas_lapangan' => 'Petugas Lapangan'
        ][$user->role] ?? 'Pengguna Internal';

        // Variasi warna badge penanda hak akses agar selaras dengan skema warna sistem
        $badgeColor = [
            'super_admin' => 'bg-slate-900 text-white border-slate-900',
            'admin_bidang' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
            'petugas_lapangan' => 'bg-teal-50 text-teal-700 border-teal-200'
        ][$user->role] ?? 'bg-slate-100 text-slate-700 border-slate-200';
    @endphp

    @if(session('sukses'))
        <div class="mb-5 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold animate-fadeIn">
            🎉 {{ session('sukses') }}
        </div>
    @endif

    @if(session('sukses_sandi'))
        <div class="mb-5 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold animate-fadeIn">
            🔒 {{ session('sukses_sandi') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mb-5 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-bold animate-fadeIn">
            ⚠️ {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="mb-5 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-semibold animate-fadeIn">
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="border-b border-slate-100 pb-4 mb-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
        <div>
            <h3 class="text-sm font-black text-slate-900">Pusat Pengaturan Akun</h3>
            <p class="text-[11px] font-medium text-slate-400 mt-0.5">Kelola identitas personal, foto profil, kredensial sandi, dan sinkronisasi Google Sign-In Anda.</p>
        </div>
        <span class="text-[10px] font-black px-3 py-1.5 rounded-xl border uppercase tracking-wider shadow-sm {{ $badgeColor }}">
            Hak Akses: {{ $roleLabel }}
        </span>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6 items-start">
        
        <div class="xl:col-span-2 space-y-6">
            <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
                <span class="text-[10px] font-black uppercase tracking-wider text-blue-600 block mb-4">📝 Informasi Profil Dasar</span>
                
                <form action="{{ route('profil.perbarui') }}" method="POST" enctype="multipart/form-data" class="space-y-4 text-xs font-semibold">
                    @csrf
                    
                    <div class="flex items-center gap-4 p-4 bg-slate-50 border border-slate-100 rounded-xl">
                        <div class="w-16 h-16 rounded-full overflow-hidden bg-slate-900 border border-slate-200 shrink-0 flex items-center justify-center text-white font-black text-xl shadow-inner">
                            @if($user->avatar && file_exists(public_path('storage/avatars/' . $user->avatar)))
                                <img src="{{ asset('storage/avatars/' . $user->avatar) }}" class="w-full h-full object-cover">
                            @else
                                {{ substr($user->name, 0, 2) }}
                            @endif
                        </div>
                        <div class="space-y-1">
                            <label class="block text-slate-700 font-bold">Foto Profil (Avatar)</label>
                            <input type="file" name="avatar" accept="image/*" class="text-[11px] text-slate-500 file:mr-3 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-[10px] file:font-black file:bg-slate-900 file:text-white hover:file:bg-slate-800 transition cursor-pointer">
                            <p class="text-[9px] text-slate-400 font-normal">Format yang didukung: JPG, JPEG, PNG. Ukuran file maksimal 2 MB.</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-slate-500 mb-1.5">Nama Pengguna (Username)</label>
                            <input type="text" name="name" value="{{ $user->name }}" required class="w-full p-2.5 border border-slate-200 rounded-xl outline-none font-bold text-slate-700 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-slate-900 transition">
                        </div>
                        
                        <div>
                            <label class="block text-slate-500 mb-1.5">No. WhatsApp Aktif</label>
                            <input type="text" name="phone_number" value="{{ $user->phone_number }}" placeholder="08XXXXXXXXXX" class="w-full p-2.5 border border-slate-200 rounded-xl outline-none font-bold text-slate-700 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-slate-900 transition">
                        </div>
                    </div>

                    @if($user->bidang_id)
                    <div>
                        <label class="block text-slate-400 mb-1.5">Penempatan Unit / Rumpun Kerja</label>
                        <input type="text" value="🏢 {{ $user->bidang->nama_bidang ?? 'Internal Dinas Perhubungan' }}" readonly class="w-full p-2.5 border border-slate-100 rounded-xl outline-none font-bold text-slate-500 bg-slate-100/60 cursor-not-allowed">
                    </div>
                    @endif

                    <div>
                        <label class="block text-slate-400 mb-1.5">Alamat Email Utama <span class="text-[10px] text-slate-400 font-normal">(Guna login, tidak dapat diubah)</span></label>
                        <input type="email" value="{{ $user->email }}" readonly class="w-full p-2.5 border border-slate-100 rounded-xl outline-none font-bold text-slate-400 bg-slate-100/70 cursor-not-allowed">
                    </div>

                    <div class="flex justify-end pt-2">
                        <button type="submit" class="bg-slate-900 hover:bg-slate-800 text-white text-xs font-black px-5 py-2.5 rounded-xl transition shadow-sm uppercase tracking-wider">
                            Simpan Perubahan Profil
                        </button>
                    </div>
                </form>
            </div>

            <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
                <span class="text-[10px] font-black uppercase tracking-wider text-emerald-600 block mb-2">🌐 Sinkronisasi Akun Google</span>
                <p class="text-[11px] text-slate-400 font-medium mb-4 leading-relaxed">Tautkan kredensial internal SIPP Anda dengan layanan Google Auth untuk mengaktifkan masuk cepat sekali klik (*Single Sign-On*) secara aman.</p>
                
                <div class="flex items-center justify-between p-4 rounded-xl border {{ $user->google_id ? 'bg-emerald-50/40 border-emerald-100' : 'bg-slate-50 border-slate-100' }}">
                    <div class="flex items-center gap-3">
                        <span class="text-xl">🔑</span>
                        <div>
                            <div class="text-xs font-bold text-slate-800">Status Google SSO</div>
                            <div class="text-[10px] font-medium mt-0.5 {{ $user->google_id ? 'text-emerald-600' : 'text-slate-400' }}">
                                {{ $user->google_id ? '✅ Akun Terverifikasi & Terhubung Aktif' : '❌ Belum Terhubung' }}
                            </div>
                        </div>
                    </div>

                    @if($user->google_id)
                        <button disabled class="bg-slate-200 text-slate-400 text-[10px] font-black px-4 py-2 rounded-xl uppercase tracking-wider cursor-not-allowed">
                            Sudah Tertaut
                        </button>
                    @else
                        <a href="{{ url('auth/google') }}" class="bg-white hover:bg-slate-900 text-slate-700 hover:text-white border border-slate-200 text-[10px] font-black px-4 py-2 rounded-xl uppercase tracking-wider transition shadow-sm flex items-center gap-1.5">
                            🔗 Hubungkan Akun
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <div class="xl:col-span-1">
            <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
                <span class="text-[10px] font-black uppercase tracking-wider text-rose-600 block mb-4">🔒 Perbarui Sandi Kredensial</span>
                
                <form action="{{ route('profil.perbaruiSandi') }}" method="POST" class="space-y-4 text-xs font-semibold">
                    @csrf
                    
                    <div>
                        <label class="block text-slate-500 mb-1.5">Kata Sandi Lama Anda</label>
                        <input type="password" name="sandi_lama" required placeholder="••••••" class="w-full p-2.5 border border-slate-200 rounded-xl outline-none font-bold text-slate-700 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-slate-900 transition">
                    </div>

                    <hr class="border-slate-100 my-2">

                    <div>
                        <label class="block text-slate-500 mb-1.5">Kata Sandi Baru</label>
                        <input type="password" name="password" required placeholder="Minimal 6 karakter" class="w-full p-2.5 border border-slate-200 rounded-xl outline-none font-bold text-slate-700 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-slate-900 transition">
                    </div>

                    <div>
                        <label class="block text-slate-500 mb-1.5">Konfirmasi Kata Sandi Baru</label>
                        <input type="password" name="password_confirmation" required placeholder="Ketik ulang sandi baru" class="w-full p-2.5 border border-slate-200 rounded-xl outline-none font-bold text-slate-700 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-slate-900 transition">
                    </div>

                    <div class="pt-2">
                        <button type="submit" class="w-full bg-slate-900 hover:bg-slate-800 text-white text-xs font-black py-2.5 rounded-xl transition shadow-sm uppercase tracking-wider">
                            🔒 Perbarui Sandi Akun
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection