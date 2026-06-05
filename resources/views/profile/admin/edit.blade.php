@extends('layouts.admin')

@section('content')
{{-- Script CDN Tailwind --}}
<script src="https://cdn.tailwindcss.com"></script>

<div class="min-h-screen bg-grey py-8 px-6 font-sans text-gray-800">
    <div class="max-w-[1100px] mx-auto">

        {{-- Navigasi Kembali --}}
        <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-1.5 text-[13px] font-semibold text-gray-700 hover:text-black mb-6 transition">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M15 18l-6-6 6-6"/>
            </svg>
            Kembali
        </a>

        <div class="flex flex-col md:flex-row gap-8">

            {{-- 🔹 SIDEBAR (Kiri) --}}
            <div class="w-full md:w-[260px] shrink-0">
                <div class="bg-white rounded-2xl p-6 shadow-[0_4px_24px_rgba(0,0,0,0.04)] border border-gray-50 flex flex-col items-center">

                    {{-- Profile Info --}}
                    <div class="w-[85px] h-[85px] rounded-full bg-[#e0f2fe] border-[1.5px] border-gray-800 flex items-center justify-center mb-4 overflow-hidden relative">
                        @if(auth()->user()->photo)
                            <img src="{{ asset('storage/' . auth()->user()->photo) }}" alt="{{ auth()->user()->name }}" class="w-full h-full object-cover">
                        @else
                            <svg width="45" height="45" viewBox="0 0 24 24" fill="none" stroke="#1e293b" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>
                            </svg>
                        @endif
                    </div>
                    
                    <h2 class="font-bold text-[15px] text-gray-900">{{ auth()->user()->name ?? 'Adminnn' }}</h2>

                    {{-- Menu --}}
                    <div class="w-full mt-6 space-y-2">
                        <a href="{{ route('profile.edit') }}" class="w-full flex items-center gap-3 px-4 py-2.5 bg-[#e0f2fe] text-[#0284c7] rounded-xl text-[13px] font-bold transition">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                            Profilku
                        </a>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full flex items-center gap-3 px-4 py-2.5 text-red-500 hover:bg-red-50 rounded-xl text-[13px] font-bold transition">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                                Log Out
                            </button>
                        </form>
                    </div>

                </div>
            </div>

            {{-- 🔹 CONTENT (Kanan) --}}
            <div class="flex-1">
                <div class="bg-white rounded-3xl p-8 shadow-[0_4px_24px_rgba(0,0,0,0.04)] border border-gray-50">

                    {{-- Header Content --}}
                    <div class="mb-6">
                        <h1 class="text-[22px] font-bold text-gray-900 leading-tight">Profilku</h1>
                        <p class="text-[12px] text-gray-400 mt-1">Update foto profil dan detail di sini</p>
                    </div>

                    {{-- FORM PROFILE --}}
                    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
                        @csrf
                    </form>

                    <form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                        @csrf
                        @method('patch')

                        {{-- Box Upload Foto --}}
                        <div class="bg-[#f8fafc] border border-gray-100 rounded-2xl p-6 flex items-center justify-between mb-6">
                            <div>
                                <h3 class="text-[13px] font-bold text-gray-800">Foto Kamu</h3>
                                <p class="text-[11px] text-gray-400 mt-1 mb-4">Foto ini akan ditampilkan sebagai profil kamu</p>
                                
                                <div class="flex items-center gap-4">
                                    <input type="file" name="photo" id="photo-upload" class="hidden" accept="image/jpeg, image/png">
                                    <button type="button" onclick="document.getElementById('photo-upload').click()" class="px-5 py-2 bg-[#0ea5e9] hover:bg-sky-600 text-white rounded-full text-[12px] font-bold flex items-center gap-2 transition">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                                        Ubah Foto
                                    </button>
                                </div>
                                <p class="text-[10.5px] text-gray-400 mt-3 font-medium">JPG, PNG maksimal 2 MB.</p>
                            </div>

                            <div class="relative mr-4">
                                <div class="w-[72px] h-[72px] rounded-full bg-[#e0f2fe] border-[1.5px] border-gray-800 flex items-center justify-center overflow-hidden">
                                    @if(auth()->user()->photo)
                                        <img src="{{ asset('storage/' . auth()->user()->photo) }}" alt="Preview" class="w-full h-full object-cover">
                                    @else
                                        <svg width="38" height="38" viewBox="0 0 24 24" fill="none" stroke="#1e293b" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                                    @endif
                                </div>
                                <div class="absolute -bottom-1 -right-1 bg-[#0ea5e9] text-white p-1.5 rounded-full border-2 border-[#f8fafc]">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></svg>
                                </div>
                            </div>
                        </div>

                        {{-- Input Nama --}}
                        <div class="mb-4">
                            <label class="block text-[11.5px] font-semibold text-gray-700 mb-1.5">Nama Lengkap</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                                </div>
                                <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}" class="w-full pl-10 pr-4 py-2.5 bg-[#fafafa] border border-gray-200 rounded-lg text-[13px] text-gray-800 focus:bg-white focus:border-sky-400 focus:ring-0 outline-none transition">
                            </div>
                        </div>

                        {{-- Input Email --}}
                        <div class="mb-4">
                            <label class="block text-[11.5px] font-semibold text-gray-700 mb-1.5">Alamat Email</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                                </div>
                                <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}" class="w-full pl-10 pr-4 py-2.5 bg-[#fafafa] border border-gray-200 rounded-lg text-[13px] text-gray-800 focus:bg-white focus:border-sky-400 focus:ring-0 outline-none transition">
                            </div>
                        </div>

                        {{-- Input Nomor Telepon --}}
                        <div class="mb-6">
                            <label class="block text-[11.5px] font-semibold text-gray-700 mb-1.5">Nomor Telepon</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.15 12a19.79 19.79 0 0 1-3-8.59A2 2 0 0 1 3.09 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 21 17z"/></svg>
                                </div>
                                <input type="text" name="phone" value="{{ old('phone', auth()->user()->phone ?? '245252') }}" class="w-full pl-10 pr-4 py-2.5 bg-[#fafafa] border border-gray-200 rounded-lg text-[13px] text-gray-800 focus:bg-white focus:border-sky-400 focus:ring-0 outline-none transition">
                            </div>
                        </div>

                        {{-- Box Pemberitahuan (Toggles) --}}
                        <div class="bg-[#f8fafc] border border-gray-100 rounded-2xl p-6 mb-6">
                            <h3 class="text-[13px] font-bold text-gray-800">Pemberitahuan</h3>
                            <p class="text-[11px] text-gray-400 mt-1 mb-4">Pilih cara pemberitahuan saat ada kamar kosong di Rafa Kost.</p>

                            <div class="space-y-3">
                                {{-- Email Toggle --}}
                                <div class="bg-white border border-gray-100 rounded-xl p-3.5 flex justify-between items-center shadow-sm">
                                    <div class="flex items-center gap-3.5">
                                        <div class="bg-sky-50 p-2.5 rounded-lg text-[#0ea5e9]">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                                        </div>
                                        <div>
                                            <div class="text-[12px] font-bold text-gray-800">Email</div>
                                            <div class="text-[10px] text-gray-400 mt-0.5">Kirim email kalau ada kamar kosong</div>
                                        </div>
                                    </div>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" name="notify_empty_room_email" value="1" class="sr-only peer" checked>
                                        <div class="w-[36px] h-[20px] bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-[16px] after:w-[16px] after:transition-all peer-checked:bg-[#0ea5e9]"></div>
                                    </label>
                                </div>

                                {{-- WhatsApp Toggle --}}
                                <div class="bg-white border border-gray-100 rounded-xl p-3.5 flex justify-between items-center shadow-sm">
                                    <div class="flex items-center gap-3.5">
                                        <div class="bg-sky-50 p-2.5 rounded-lg text-[#0ea5e9]">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.15 12a19.79 19.79 0 0 1-3-8.59A2 2 0 0 1 3.09 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 21 17z"/></svg>
                                        </div>
                                        <div>
                                            <div class="text-[12px] font-bold text-gray-800">WhatsApp</div>
                                            <div class="text-[10px] text-gray-400 mt-0.5">Kirim WhatsApp kalau ada kamar kosong</div>
                                        </div>
                                    </div>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" name="notify_empty_room_whatsapp" value="1" class="sr-only peer" checked>
                                        <div class="w-[36px] h-[20px] bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-[16px] after:w-[16px] after:transition-all peer-checked:bg-[#0ea5e9]"></div>
                                    </label>
                                </div>
                            </div>
                            <p class="text-[9.5px] text-gray-400 mt-3.5">WhatsApp akan dikirim ke nomor telepon yang kamu isi di atas.</p>
                        </div>

                        {{-- Dropdowns --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                            {{-- Dropdown Jenis Kelamin --}}
                            <div>
                                <label class="block text-[9px] font-bold text-gray-500 mb-1.5 uppercase tracking-widest">JENIS KELAMIN</label>
                                <div class="relative cursor-pointer">
                                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="4"/><path d="M16 8v5a3 3 0 0 0 6 0v-1a10 10 0 1 0-3.92 7.94"/></svg>
                                    </div>
                                    <select name="gender" class="w-full pl-10 pr-8 py-2.5 bg-[#fafafa] border border-gray-200 rounded-lg text-[13px] text-gray-800 focus:bg-white focus:border-sky-400 focus:ring-0 outline-none transition appearance-none cursor-pointer">
                                        <option value="perempuan">Perempuan</option>
                                        <option value="laki-laki">Laki-laki</option>
                                    </select>
                                    <div class="absolute inset-y-0 right-3 flex items-center pointer-events-none text-gray-300">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M9 18l6-6-6-6"/></svg>
                                    </div>
                                </div>
                            </div>

                            {{-- Dropdown Pekerjaan/Status --}}
                            <div>
                                <label class="block text-[9px] font-bold text-gray-500 mb-1.5 uppercase tracking-widest">JENIS KELAMIN</label>
                                <div class="relative cursor-pointer">
                                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
                                    </div>
                                    <select name="pekerjaan" class="w-full pl-10 pr-8 py-2.5 bg-[#fafafa] border border-gray-200 rounded-lg text-[13px] text-gray-800 focus:bg-white focus:border-sky-400 focus:ring-0 outline-none transition appearance-none cursor-pointer">
                                        <option value="Mahasiswa">Mahasiswa</option>
                                        <option value="Pekerja">Pekerja</option>
                                    </select>
                                    <div class="absolute inset-y-0 right-3 flex items-center pointer-events-none text-gray-300">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M9 18l6-6-6-6"/></svg>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Action Buttons --}}
                        <div class="flex items-center justify-end gap-3">
                            <button type="button" class="px-7 py-2.5 bg-[#f1f5f9] hover:bg-gray-200 text-gray-600 rounded-lg text-[12.5px] font-bold transition">
                                Batal
                            </button>
                            <button type="submit" class="px-7 py-2.5 bg-[#0ea5e9] hover:bg-sky-600 text-white rounded-lg text-[12.5px] font-bold transition">
                                Simpan
                            </button>
                        </div>
                    </form>

                    {{-- Horizontal Line Divider --}}
                    <hr class="border-gray-100 my-8">

                    {{-- PASSWORD SECTION --}}
                    <div class="mb-5">
                        <h2 class="text-[13px] font-bold text-gray-800 uppercase tracking-wide">UBAH PASSWORD</h2>
                        <p class="text-[11.5px] text-gray-400 mt-1">Gunakan password akun yang kuat agar akun aman</p>
                    </div>

                    <form method="post" action="{{ route('password.update') }}">
                        @csrf
                        @method('put')

                        {{-- Password Lama --}}
                        <div class="mb-4">
                            <label class="block text-[9px] font-bold text-gray-500 mb-1.5 uppercase tracking-widest">PASSWORD LAMA</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                                </div>
                                <input type="password" name="current_password" placeholder="Masukkan password lama" class="w-full pl-10 pr-10 py-2.5 bg-[#fafafa] border border-gray-200 rounded-lg text-[13px] text-gray-800 focus:bg-white focus:border-sky-400 focus:ring-0 outline-none transition placeholder-gray-400">
                                <button type="button" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-gray-400 hover:text-gray-600">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                                </button>
                            </div>
                        </div>

                        {{-- Password Baru --}}
                        <div class="mb-4">
                            <label class="block text-[9px] font-bold text-gray-500 mb-1.5 uppercase tracking-widest">PASSWORD BARU</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                                </div>
                                <input type="password" name="password" placeholder="Masukkan password baru" class="w-full pl-10 pr-10 py-2.5 bg-[#fafafa] border border-gray-200 rounded-lg text-[13px] text-gray-800 focus:bg-white focus:border-sky-400 focus:ring-0 outline-none transition placeholder-gray-400">
                                <button type="button" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-gray-400 hover:text-gray-600">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                                </button>
                            </div>
                        </div>

                        {{-- Konfirmasi Password --}}
                        <div class="mb-6">
                            <label class="block text-[9px] font-bold text-gray-500 mb-1.5 uppercase tracking-widest">KONFIRMASI PASSWORD</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                                </div>
                                <input type="password" name="password_confirmation" placeholder="Konfirmasi password baru" class="w-full pl-10 pr-10 py-2.5 bg-[#fafafa] border border-gray-200 rounded-lg text-[13px] text-gray-800 focus:bg-white focus:border-sky-400 focus:ring-0 outline-none transition placeholder-gray-400">
                                <button type="button" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-gray-400 hover:text-gray-600">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                                </button>
                            </div>
                        </div>

                        {{-- Save Button (Password) --}}
                        <div class="flex justify-end">
                            <button type="submit" class="px-7 py-2.5 bg-[#0ea5e9] hover:bg-sky-600 text-white rounded-lg text-[12.5px] font-bold transition">
                                Simpan Password
                            </button>
                        </div>
                    </form>

                </div>
            </div>

        </div>
    </div>
</div>
@endsection