@extends('layouts.app')
@section('content')

    @php
        $hunianPersen = $totalKamar > 0 ? round(($kamarTerisi / $totalKamar) * 100) : 0;
    @endphp

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --blue-primary: #0EA5E9; 
            --slate-dark: #1E293B;
            --slate-mid: #475569;
            --slate-light: #94A3B8;
            --white: #ffffff;
            --border-color: #f0f0f0;
            
            /* SHADOW TEBAL DARI REFERENSI ANDA */
            --card-shadow: 0px 14px 35px rgba(0, 0, 0, 0.09);
            --card-shadow-hover: 0px 20px 45px rgba(0, 0, 0, 0.14);
        }

        /* MEMAKSA WARNA PUTIH CERAH */
        html, body { 
            background-color: #ffffff !important; 
            font-family: 'DM Sans', sans-serif; 
            color: var(--slate-dark);
            margin: 0;
        }

        /* Hero / Welcome Section */
        .rk-hero {
            background-color: #334155;
            background-image: url('{{ asset('images/frame.png') }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            border-radius: 12px;
            padding: 40px 48px;
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            min-height: 180px;
            margin-bottom: 32px;
            box-shadow: var(--card-shadow);
        }
        .rk-hero h1 {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 8px;
            line-height: 1.2;
            letter-spacing: -0.5px;
        }
        .rk-hero p {
            font-size: 14px;
            font-weight: 500;
            color: #f8fafc;
            margin-bottom: 24px;
        }
        .rk-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--blue-primary);
            border-radius: 100px;
            padding: 8px 20px;
            font-size: 13px;
            font-weight: 600;
            color: white;
            width: fit-content;
            box-shadow: 0 4px 12px rgba(14, 165, 233, 0.3);
        }

        /* Section Title */
        .section-title {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 15px;
            font-weight: 700;
            color: var(--slate-dark);
            margin-bottom: 16px;
            margin-top: 32px;
        }
        .section-title img {
            width: 20px; 
            height: 20px;
            opacity: 0.9;
        }

        /* Grid Layouts */
        .stats-grid { 
            display: grid; 
            grid-template-columns: repeat(4, 1fr); 
            gap: 20px; 
        }
        
        .actions-grid { 
            display: grid; 
            grid-template-columns: repeat(4, 1fr); 
            gap: 20px; 
        }

        /* CARD UMUM DENGAN SHADOW & ANIMASI REFERENSI */
        .card-white {
            background: var(--white);
            border-radius: 12px;
            border: 1px solid var(--border-color);
            box-shadow: var(--card-shadow);
            transition: transform 0.3s ease, box-shadow 0.3s ease; 
            position: relative;
            overflow: hidden;
        }

        .card-white:hover {
            transform: translateY(-3px); 
            box-shadow: var(--card-shadow-hover);
        }

        /* Animasi Garis Biru Khusus untuk Aksi Cepat (Seperti Referensi) */
        .action-card::before {
            content: '';
            position: absolute;
            bottom: 0; 
            left: 0;
            width: 100%; 
            height: 3px;
            background: var(--blue-primary);
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.3s ease;
        }
        .action-card:hover::before { 
            transform: scaleX(1); 
        }

        /* Stat Cards (Informasi Kost) */
        .stat-card {
            padding: 24px 16px;
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .stat-icon-svg {
            width: 24px; 
            height: 24px;
            margin-bottom: 12px;
            color: #000000;
            stroke-width: 2;
        }
        .stat-label {
            font-size: 13px;
            color: var(--slate-dark);
            font-weight: 600;
            margin-bottom: 8px;
        }
        .stat-value {
            font-size: 28px;
            font-weight: 800;
            color: #000000;
            line-height: 1;
            margin-bottom: 8px;
        }
        .stat-sub { font-size: 10px; color: var(--slate-light); font-weight: 500; }

        /* Action Cards (Aksi Cepat) */
        .action-card {
            padding: 32px 20px;
            text-align: center;
            text-decoration: none;
            display: flex;
            flex-direction: column;
            align-items: center;
            color: var(--slate-dark);
        }
        
        .action-icon-svg {
            width: 24px; 
            height: 24px;
            margin-bottom: 16px;
            color: #000000;
            stroke-width: 2;
        }
        
        .action-card h3 {
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 8px;
        }
        .action-card p { 
            font-size: 11px; 
            color: var(--slate-light); 
            line-height: 1.4; 
            margin: 0;
        }

        /* Bottom Section */
        .dashboard-bottom {
            display: grid; 
            grid-template-columns: 2fr 1.1fr; 
            gap: 20px;
            margin-top: 32px;
            align-items: flex-start;
        }
        
        .panel-card {
            padding: 24px;
        }

        .activity-header {
            display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;
        }
        .activity-header h3 {
            font-size: 15px; font-weight: 700; color: var(--slate-dark); display: flex; align-items: center; gap: 8px; margin: 0;
        }
        .activity-link {
            font-size: 13px; color: var(--blue-primary); text-decoration: none; font-weight: 500; display: flex; align-items: center; gap: 4px;
        }

        /* Activity List */
        .activity-item {
            display: flex; align-items: center; justify-content: space-between;
            padding: 12px 16px;
            border-bottom: 1px solid var(--border-color);
            transition: background 0.15s, padding-left 0.15s;
        }
        .activity-item:hover { background: #fcfcfc; padding-left: 20px; border-radius: 6px; }
        .activity-item:last-child { border-bottom: none; }
        .activity-left {
            display: flex; align-items: center; gap: 16px;
        }
        .activity-text { font-size: 13px; color: var(--slate-dark); font-weight: 500; }
        .activity-text strong { font-weight: 600; }
        
        .badge-status {
            font-size: 10px; font-weight: 600;
            padding: 4px 16px; border-radius: 100px; text-transform: capitalize; min-width: 60px; text-align: center;
        }

        /* Right Summary Card */
        .revenue-amount { font-size: 36px; font-weight: 700; color: var(--slate-dark); margin-bottom: 20px; display: flex; align-items: baseline; gap: 4px; }
        .revenue-amount span { font-size: 16px; font-weight: 600; }
        
        .progress-bar-bg { background: #F1F5F9; height: 8px; border-radius: 10px; width: 100%; overflow: hidden; margin-bottom: 12px; }
        .progress-bar-fill { background: var(--blue-primary); height: 100%; border-radius: 10px; transition: width 0.5s ease-in-out; }
        .revenue-desc { font-size: 11px; color: var(--slate-light); font-weight: 500; }

        @media (max-width: 1024px) {
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
            .actions-grid { grid-template-columns: repeat(2, 1fr); }
            .dashboard-bottom { grid-template-columns: 1fr; }
        }

        @media (max-width: 768px) {
            .stats-grid, .actions-grid { grid-template-columns: 1fr; }
            .rk-hero { padding: 30px 20px; }
        }
    </style>

    <div class="py-8 min-h-screen" style="background-color: #ffffff !important;">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Hero Welcome --}}
            <div class="rk-hero">
                <h1>Selamat Datang,<br>{{ auth()->user()->name }}</h1>
                <p>Kelola kamar, penyewa, dan laporan keuangan Rafa Kost dari satu tempat.</p>
                <div class="rk-badge">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                    Sistem Aktif - {{ now()->translatedFormat('l, d F Y') }}
                </div>
            </div>

            {{-- Informasi Kost --}}
            <div class="section-title">
                <img src="{{ asset('images/frameworkpartikel.png') }}" alt="ikon">
                Informasi Kost
            </div>
            <div class="stats-grid">
                
                <div class="card-white stat-card">
                    <svg class="stat-icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="14" width="18" height="4" rx="2"></rect>
                        <path d="M5 14v-4a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v4"></path>
                        <path d="M3 18v2"></path>
                        <path d="M21 18v2"></path>
                        <path d="M8 10V7a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v3"></path>
                    </svg>
                    <div class="stat-label">Total Kamar</div>
                    <div class="stat-value">{{ $totalKamar }}</div>
                    <div class="stat-sub">Semua kamar terdaftar</div>
                </div>

                <div class="card-white stat-card">
                    <svg class="stat-icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                        <polyline points="14 2 14 8 20 8"></polyline>
                        <path d="M9 15l2 2 4-4"></path>
                    </svg>
                    <div class="stat-label">Kamar Terisi</div>
                    <div class="stat-value">{{ $kamarTerisi }}</div>
                    <div class="stat-sub">{{ $hunianPersen }}% Tingkat hunian</div>
                </div>

                <div class="card-white stat-card">
                    <svg class="stat-icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="6"></circle>
                        <line x1="21" y1="21" x2="15.5" y2="15.5"></line>
                        <polyline points="9 11 10.5 12.5 13 9.5"></polyline>
                    </svg>
                    <div class="stat-label">Kamar Kosong</div>
                    <div class="stat-value">{{ $kamarTersedia }}</div>
                    <div class="stat-sub">Siap disewakan</div>
                </div>

                <div class="card-white stat-card">
                    <svg class="stat-icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="9"></circle>
                        <path d="M12 7v10"></path>
                        <path d="M14.5 9a2.5 2.5 0 0 0-5 0c0 3 5 2 5 5a2.5 2.5 0 0 1-5 0"></path>
                    </svg>
                    <div class="stat-label">Total Nilai Kamar</div>
                    <div class="stat-value" style="font-size: 24px;">Rp {{ number_format((int) $totalNilaiKamar, 0, ',', '.') }}</div>
                    <div class="stat-sub">Akumulasi harga semua kamar</div>
                </div>

            </div>

            {{-- Aksi Cepat (8 Menu Sesuai Gambar 2 - Animasi Timbul Referensi) --}}
            <div class="section-title">
                <img src="{{ asset('images/frameworkpartikel.png') }}" alt="ikon">
                Aksi Cepat
            </div>
            <div class="actions-grid">
                
                <a href="{{ route('admin.bookings.index') }}" class="card-white action-card">
                    <svg class="action-icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                        <polyline points="14 2 14 8 20 8"></polyline>
                        <line x1="16" y1="13" x2="8" y2="13"></line>
                        <line x1="16" y1="17" x2="8" y2="17"></line>
                        <polyline points="10 9 9 9 8 9"></polyline>
                    </svg>
                    <h3>Status Order</h3>
                    <p>Lihat status booking dan konfirmasi pembayaran manual.</p>
                </a>

                <a href="{{ route('kamars.index') }}" class="card-white action-card">
                    <svg class="action-icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M2 4v16"></path>
                        <path d="M2 8h18a2 2 0 0 1 2 2v10"></path>
                        <path d="M2 17h20"></path>
                        <path d="M6 8v9"></path>
                    </svg>
                    <h3>Data Kamar</h3>
                    <p>Lihat, edit, dan kelola seluruh unit kamar kost.</p>
                </a>

                <a href="{{ route('kamars.create') }}" class="card-white action-card">
                    <svg class="action-icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                        <line x1="12" y1="8" x2="12" y2="16"></line>
                        <line x1="8" y1="12" x2="16" y2="12"></line>
                    </svg>
                    <h3>Tambah Kamar</h3>
                    <p>Daftarkan unit kamar baru ke sistem.</p>
                </a>

				<a href="{{ route('admin.tenants.index') }}" class="card-white action-card">
				    <svg class="action-icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
				        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
				        <polyline points="14 2 14 8 20 8"></polyline>
				        <circle cx="12" cy="13" r="2"></circle>
				        <path d="M15 19c0-1.66-1.34-3-3-3s-3 1.34-3 3"></path>
				    </svg>
				    <h3>Data Penyewa</h3>
				    <p>Lihat penyewa aktif, tanggal masuk, tanggal habis, dan sisa masa sewa.</p>
				</a>

                <a href="{{ route('admin.payment-gateways.index') }}" class="card-white action-card">
                    <svg class="action-icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="1" y="4" width="22" height="16" rx="2" ry="2"></rect>
                        <line x1="1" y1="10" x2="23" y2="10"></line>
                    </svg>
                    <h3>Payment Gateway</h3>
                    <p>ON/OFF gateway utama Cashify atau TokoPay.</p>
                </a>

                <a href="{{ route('admin.payment-methods.index') }}" class="card-white action-card">
                    <svg class="action-icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="2" y="6" width="20" height="12" rx="2" ry="2"></rect>
                        <circle cx="12" cy="12" r="2"></circle>
                        <path d="M6 12h.01M18 12h.01"></path>
                    </svg>
                    <h3>Metode Pembayaran</h3>
                    <p>Tambah metode, upload logo, dan aktifkan DANA, QRIS, OVO, BNI.</p>
                </a>

				<a href="{{ route('admin.identity-verifications.index') }}" class="card-white action-card">
				    <svg class="action-icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
				        <path d="M9 12l2 2 4-4"></path>
				        <path d="M21 12c.552 0 1-.448 1-1V5c0-.552-.448-1-1-1H3c-.552 0-1 .448-1 1v6c0 .552.448 1 1 1"></path>
				        <path d="M3 12v7c0 .552.448 1 1 1h16c.552 0 1-.448 1-1v-7"></path>
				    </svg>
				    <h3>Verifikasi Dokumen</h3>
				    <p>Approve atau reject verifikasi identitas penyewa.</p>
				</a>
				<a href="{{ route('admin.notification-settings.index') }}" class="card-white action-card">
				    <svg class="action-icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
				        <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 7h18s-3 0-3-7"></path>
				        <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
				        <path d="M21 3l-6 6"></path>
				        <path d="M15 3h6v6"></path>
				    </svg>
				    <h3>Notifikasi</h3>
				    <p>Atur Fonnte, email, denda telat bayar, dan reminder sewa.</p>
				</a>

                <a href="{{ route('profile.edit') }}" class="card-white action-card">
                    <svg class="action-icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="3"></circle>
                        <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path>
                    </svg>
                    <h3>Pengaturan</h3>
                    <p>Konfigurasi profil.</p>
                </a>
            </div>

            {{-- Bottom Section: Aktivitas & Summary --}}
            <div class="dashboard-bottom">
                
                {{-- Aktivitas Terbaru --}}
                <div class="card-white panel-card">
                    <div class="activity-header">
                        <h3>
                            <img src="{{ asset('images/frameworkpartikel.png') }}" alt="ikon" style="width: 18px; height: 18px; object-fit: contain;">
                            Aktivitas Terbaru
                        </h3>
                        <a href="{{ route('kamars.index') }}" class="activity-link">
                            Lihat Semuanya
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                        </a>
                    </div>
                    <div>
                        @forelse($kamarsTerbaru as $kamar)
                            <div class="activity-item">
                                <div class="activity-left">
                                    <div style="width: 8px; height: 8px; border: 1.5px solid #94A3B8; border-radius: 50%; background-color: transparent;"></div>
                                    <div class="activity-text">
                                        <strong>{{ $kamar->nama }}</strong> — Lantai {{ $kamar->lantai }} (Rp {{ number_format((int) $kamar->harga, 0, ',', '.') }})
                                    </div>
                                </div>
                                <span class="badge-status" 
                                    style="background: {{ $kamar->status == 'terisi' ? '#DCFCE7' : '#FEF3C7' }};
                                           color: {{ $kamar->status == 'terisi' ? '#16A34A' : '#D97706' }};">
                                    {{ ucfirst($kamar->status) }}
                                </span>
                            </div>
                        @empty
                            <div class="activity-item" style="justify-content: center;">
                                <span class="activity-text" style="color: var(--slate-light);">Belum ada data kamar. Silakan tambahkan data.</span>
                            </div>
                        @endforelse
                    </div>
                </div>

                {{-- Ringkasan Hunian --}}
                <div class="card-white panel-card">
                    <div class="activity-header" style="margin-bottom: 24px;">
                        <h3>
                            <img src="{{ asset('images/frameworkpartikel.png') }}" alt="ikon" style="width: 18px; height: 18px; object-fit: contain;">
                            Ringkasan Hunian
                        </h3>
                    </div>
                    <div class="revenue-amount">
                        {{ $hunianPersen }}<span>%</span>
                    </div>
                    <div class="progress-bar-bg">
                        <div class="progress-bar-fill" style="width: {{ $hunianPersen }}%;"></div>
                    </div>
                    <div class="revenue-desc">
                        {{ $kamarTerisi }} dari {{ $totalKamar }} kamar sudah terisi
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection