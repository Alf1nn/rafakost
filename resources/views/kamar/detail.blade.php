@extends('layouts.app')

@section('content')

@include('layouts.navigation-user')

@php
    if (empty($kamar)) abort(404);
@endphp

<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

    nav {
        position: relative;
        z-index: 9999;
    }

    .detail-page {
        --dp-primary:        #2563EB;
        --dp-primary-light:  #EFF6FF;
        --dp-primary-hover:  #1D4ED8;
        --dp-accent:         #F59E0B;
        --dp-success:        #10B981;
        --dp-surface:        #FFFFFF;
        --dp-surface-2:      #F9FAFB;
        --dp-surface-3:      #F3F4F6;
        --dp-border:         #E5E7EB;
        --dp-border-focus:   #93C5FD;
        --dp-text-primary:   #111827;
        --dp-text-secondary: #4B5563;
        --dp-text-muted:     #9CA3AF;
        --dp-shadow-sm:      0 1px 3px rgba(0,0,0,0.06), 0 1px 2px rgba(0,0,0,0.04);
        --dp-shadow-md:      0 4px 16px rgba(0,0,0,0.08), 0 2px 6px rgba(0,0,0,0.05);
        --dp-shadow-lg:      0 12px 40px rgba(0,0,0,0.10), 0 4px 12px rgba(0,0,0,0.06);
        --dp-radius:         12px;
        --dp-radius-sm:      8px;
        --dp-radius-lg:      16px;

        font-family: 'Plus Jakarta Sans', sans-serif;
        background: #E5E7EB;
        color: var(--dp-text-primary);
        -webkit-font-smoothing: antialiased;
        padding-top: 72px;
    }

    .detail-page *, .detail-page *::before, .detail-page *::after {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
    }

    .detail-page .detail-wrapper {
        max-width: 1160px;
        margin: 0 auto;
        padding: 28px 20px 80px;
        display: grid;
        grid-template-columns: 1fr 340px;
        gap: 24px;
        align-items: start;
    }

    .detail-page .left-col {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .detail-page .gallery {
        border-radius: var(--dp-radius-lg);
        overflow: hidden;
        display: grid;
        grid-template-columns: 1fr 1fr;
        grid-template-rows: 210px 150px;
        gap: 5px;
        background: var(--dp-border);
    }

    .detail-page .gallery-main {
        grid-row: 1 / 3;
        background: #D1D5DB;
        overflow: hidden;
        cursor: pointer;
        position: relative;
    }

    .detail-page .gallery-main img,
    .detail-page .gallery-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform .4s ease;
        display: block;
    }

    .detail-page .gallery-main:hover img,
    .detail-page .gallery-thumb:hover img {
        transform: scale(1.04);
    }

    .detail-page .gallery-thumb {
        background: #E5E7EB;
        overflow: hidden;
        cursor: pointer;
        position: relative;
    }

    .detail-page .gallery-thumb:last-child[data-more]::after {
        content: attr(data-more);
        position: absolute;
        inset: 0;
        background: rgba(17,24,39,.45);
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        font-weight: 700;
        backdrop-filter: blur(2px);
        pointer-events: none;
    }

    .detail-page .gallery-placeholder {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #9CA3AF;
    }

    .detail-page .gallery-modal {
        position: fixed;
        inset: 0;
        z-index: 99999;
        background: rgba(0, 0, 0, 0.82);
        display: none;
        align-items: center;
        justify-content: center;
        padding: 24px;
    }

    .detail-page .gallery-modal.show {
        display: flex;
    }

    .detail-page .gallery-modal-content {
        position: relative;
        max-width: 920px;
        width: 100%;
        max-height: 86vh;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .detail-page .gallery-modal-content img {
        max-width: 100%;
        max-height: 82vh;
        object-fit: contain;
        border-radius: 14px;
        box-shadow: 0 20px 60px rgba(0,0,0,.35);
        background: #111827;
    }

    .detail-page .gallery-modal-close {
        position: absolute;
        top: 18px;
        right: 22px;
        width: 42px;
        height: 42px;
        border: none;
        border-radius: 999px;
        background: rgba(255,255,255,.92);
        color: #111827;
        font-size: 30px;
        line-height: 1;
        font-weight: 700;
        cursor: pointer;
        z-index: 2;
    }

    .detail-page .gallery-modal-nav {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        width: 46px;
        height: 46px;
        border: none;
        border-radius: 999px;
        background: rgba(255,255,255,.92);
        color: #111827;
        font-size: 34px;
        font-weight: 700;
        line-height: 1;
        cursor: pointer;
        z-index: 2;
    }

    .detail-page .gallery-modal-prev {
        left: 22px;
    }

    .detail-page .gallery-modal-next {
        right: 22px;
    }

    .detail-page .gallery-modal-counter {
        position: absolute;
        left: 50%;
        bottom: -36px;
        transform: translateX(-50%);
        color: #fff;
        font-size: 13px;
        font-weight: 700;
        background: rgba(0,0,0,.45);
        padding: 6px 12px;
        border-radius: 999px;
    }

    .detail-page .room-header-card {
        background: var(--dp-surface);
        border-radius: var(--dp-radius);
        padding: 22px 24px;
        box-shadow: var(--dp-shadow-sm);
        border: 1px solid var(--dp-border);
    }

    .detail-page .room-meta-top {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 16px;
    }

    .detail-page .room-title-block .room-name {
        font-size: 26px;
        font-weight: 800;
        color: var(--dp-text-primary);
        line-height: 1.2;
    }

    .detail-page .room-location {
        font-size: 12px;
        color: var(--dp-text-muted);
        margin-top: 4px;
        display: flex;
        align-items: center;
        gap: 3px;
    }

    .detail-page .price-badge {
        text-align: right;
        flex-shrink: 0;
    }

    .detail-page .price-amount {
        font-size: 20px;
        font-weight: 800;
        color: var(--dp-text-primary);
    }

    .detail-page .price-period {
        font-size: 11px;
        color: var(--dp-text-muted);
        font-weight: 500;
    }

    .detail-page .room-specs {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 10px;
    }

    .detail-page .spec-chip {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 18px 12px;
        background: var(--dp-surface-2);
        border: 1px solid var(--dp-border);
        border-radius: var(--dp-radius-sm);
        text-align: center;
        transition: all .2s;
        cursor: default;
    }

    .detail-page .spec-chip:hover {
        background: var(--dp-primary-light);
        border-color: var(--dp-border-focus);
    }

    .detail-page .spec-chip svg {
        color: var(--dp-text-secondary);
        flex-shrink: 0;
        width: 22px;
        height: 22px;
    }

    .detail-page .spec-chip:hover svg {
        color: var(--dp-primary);
    }

    .detail-page .spec-chip .chip-label {
        font-size: 11px;
        font-weight: 800;
        color: var(--dp-text-primary);
        white-space: nowrap;
        letter-spacing: .3px;
        text-transform: uppercase;
    }

    .detail-page .spec-chip .chip-sub {
        font-size: 11px;
        font-weight: 500;
        color: var(--dp-text-muted);
        white-space: nowrap;
    }

    .detail-page .section-card {
        background: var(--dp-surface);
        border-radius: var(--dp-radius);
        padding: 22px 24px;
        box-shadow: var(--dp-shadow-sm);
        border: 1px solid var(--dp-border);
    }

    .detail-page .section-title {
        font-size: 17px;
        font-weight: 800;
        color: var(--dp-text-primary);
        margin-bottom: 14px;
    }

    .detail-page .desc-text {
        font-size: 13px;
        line-height: 1.8;
        color: var(--dp-text-secondary);
    }

    .detail-page .facilities-grid {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .detail-page .facility-tag {
        display: flex;
        align-items: center;
        gap: 6px;
        padding: 8px 14px;
        background: var(--dp-primary-light);
        border: 1px solid #BFDBFE;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        color: var(--dp-primary);
        transition: all .2s;
        cursor: default;
    }

    .detail-page .facility-tag:hover {
        background: var(--dp-primary);
        color: #fff;
        border-color: var(--dp-primary);
    }

    .detail-page .facility-tag:hover svg {
        color: #fff !important;
        stroke: #fff;
    }

    .detail-page .rules-list {
        list-style: none;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .detail-page .rules-list li {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 13px;
        color: var(--dp-text-secondary);
    }

    .detail-page .rule-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: var(--dp-primary);
        flex-shrink: 0;
    }

    .detail-page .right-col {
        position: sticky;
        top: 24px;
        z-index: 1;
    }

    .detail-page .booking-card {
        background: var(--dp-surface);
        border-radius: var(--dp-radius-lg);
        box-shadow: var(--dp-shadow-md);
        border: 1px solid var(--dp-border);
        overflow: hidden;
    }

    .detail-page .booking-card-header {
        padding: 18px 20px 14px;
        border-bottom: 1px solid var(--dp-border);
    }

    .detail-page .booking-card-header .kost-name {
        font-size: 20px;
        font-weight: 800;
        color: var(--dp-text-primary);
    }

    .detail-page .booking-subheader {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-top: 10px;
    }

    .detail-page .booking-subheader .booking-label {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 12px;
        font-weight: 700;
        color: var(--dp-text-secondary);
        text-transform: uppercase;
        letter-spacing: .5px;
    }

    .detail-page .availability-badge {
        font-size: 10px;
        font-weight: 700;
        padding: 4px 10px;
        border-radius: 50px;
        text-transform: uppercase;
        letter-spacing: .5px;
        background: #D1FAE5;
        color: #065F46;
    }

    .detail-page .booking-body {
        padding: 16px 20px 20px;
        display: flex;
        flex-direction: column;
        gap: 13px;
    }

    .detail-page .form-group {
        display: flex;
        flex-direction: column;
        gap: 5px;
    }

    .detail-page .form-label {
        font-size: 11px;
        font-weight: 700;
        color: var(--dp-text-muted);
        text-transform: uppercase;
        letter-spacing: .5px;
    }

    .detail-page .form-control {
        width: 100%;
        padding: 10px 13px;
        border: 1.5px solid var(--dp-border);
        border-radius: var(--dp-radius-sm);
        font-size: 13px;
        font-family: inherit;
        color: var(--dp-text-primary);
        background: var(--dp-surface-2);
        outline: none;
        transition: border-color .2s, box-shadow .2s;
        appearance: none;
        -webkit-appearance: none;
    }

    .detail-page .form-control:focus {
        border-color: var(--dp-primary);
        box-shadow: 0 0 0 3px rgba(37,99,235,.1);
        background: var(--dp-surface);
    }

    .detail-page select.form-control {
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%239CA3AF' stroke-width='2.5'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 13px center;
        padding-right: 34px;
    }

    .detail-page textarea.form-control {
        resize: vertical;
        min-height: 70px;
    }

    .detail-page .summary-box {
        background: var(--dp-surface-2);
        border: 1px solid var(--dp-border);
        border-radius: var(--dp-radius-sm);
        padding: 14px;
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .detail-page .summary-section-label {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 11px;
        font-weight: 700;
        color: var(--dp-text-secondary);
        text-transform: uppercase;
        letter-spacing: .5px;
        margin-bottom: 2px;
    }

    .detail-page .summary-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 12px;
    }

    .detail-page .summary-row .label {
        color: var(--dp-text-secondary);
    }

    .detail-page .summary-row .value {
        font-weight: 700;
        color: var(--dp-text-primary);
    }

    .detail-page .summary-divider {
        height: 1px;
        background: var(--dp-border);
        margin: 2px 0;
    }

    .detail-page .summary-total .label {
        font-weight: 700;
        color: var(--dp-text-primary);
        font-size: 13px;
    }

    .detail-page .summary-total .value {
        font-weight: 800;
        color: var(--dp-text-primary);
        font-size: 14px;
    }

    .detail-page .btn-book {
        display: block;
        width: 100%;
        padding: 13px;
        background: var(--dp-primary);
        color: #fff;
        font-size: 14px;
        font-weight: 700;
        font-family: inherit;
        border: none;
        border-radius: var(--dp-radius-sm);
        cursor: pointer;
        transition: all .2s;
        letter-spacing: .2px;
    }

    .detail-page .btn-book:hover {
        background: var(--dp-primary-hover);
        transform: translateY(-1px);
        box-shadow: 0 6px 20px rgba(37,99,235,.35);
    }

    .detail-page .btn-book:active {
        transform: translateY(0);
    }

    .detail-page .booking-note {
        text-align: center;
        font-size: 10px;
        color: var(--dp-text-muted);
        line-height: 1.6;
    }

    .detail-page .booking-section-divider {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 11px;
        font-weight: 700;
        color: var(--dp-text-secondary);
        text-transform: uppercase;
        letter-spacing: .5px;
        margin: 2px 0;
    }

    .detail-page .booking-section-divider::before,
    .detail-page .booking-section-divider::after {
        content: '';
        flex: 1;
        height: 1px;
        background: var(--dp-border);
    }

    .booking-confirm-popup {
        border-radius: 18px !important;
        padding: 34px 36px 28px !important;
        width: 590px !important;
    }

    .booking-confirm-title {
        font-size: 28px !important;
        font-weight: 800 !important;
        color: #111827 !important;
    }

    .booking-confirm-text {
        font-size: 15px !important;
        color: #8b8b8b !important;
        line-height: 1.6 !important;
    }

    .booking-confirm-btn {
        background: #0ea5e9 !important;
        color: #ffffff !important;
        border: 0 !important;
        border-radius: 6px !important;
        padding: 10px 28px !important;
        font-size: 13px !important;
        font-weight: 600 !important;
        margin-left: 8px !important;
    }

    .booking-cancel-btn {
        background: #f3f4f6 !important;
        color: #4b5563 !important;
        border: 0 !important;
        border-radius: 6px !important;
        padding: 10px 28px !important;
        font-size: 13px !important;
        font-weight: 500 !important;
        margin-right: 8px !important;
    }

    .booking-swal-image {
        margin-top: 8px !important;
        margin-bottom: 8px !important;
        object-fit: contain !important;
    }

    @media (max-width: 900px) {
        .detail-page .detail-wrapper {
            grid-template-columns: 1fr;
        }

        .detail-page .right-col {
            position: static;
        }
    }

    @media (max-width: 560px) {
        .detail-page .detail-wrapper {
            padding: 14px 12px 60px;
            gap: 16px;
        }

        .detail-page .gallery {
            grid-template-rows: 160px 120px;
            gap: 4px;
        }

        .detail-page .room-title-block .room-name {
            font-size: 20px;
        }

        .detail-page .room-meta-top {
            flex-direction: column;
        }

        .detail-page .price-badge {
            text-align: left;
        }

        .detail-page .room-specs {
            grid-template-columns: repeat(2, 1fr);
        }

        .booking-confirm-popup {
            width: 92% !important;
            padding: 28px 22px 24px !important;
        }

        .booking-confirm-title {
            font-size: 23px !important;
        }

        .booking-confirm-text {
            font-size: 13px !important;
        }
    }
</style>

<div class="detail-page">
    <div class="detail-wrapper">

        <div class="left-col">

            @php
                $galleryImages = [];

                if (!empty($kamar->images)) {
                    $decodedImages = json_decode($kamar->images, true);
                    $galleryImages = is_array($decodedImages) ? $decodedImages : [];
                }

                if (!empty($kamar->image) && !in_array($kamar->image, $galleryImages)) {
                    array_unshift($galleryImages, $kamar->image);
                }

                $mainImage = $galleryImages[0] ?? null;
                $thumbOne = $galleryImages[1] ?? null;
                $thumbTwo = $galleryImages[2] ?? null;
            @endphp

            <div class="gallery">
                <div class="gallery-main" onclick="openGalleryModal(0)">
                    @if($mainImage)
                        <img src="{{ Storage::url($mainImage) }}" alt="Foto utama kamar">
                    @else
                        <div class="gallery-placeholder">Tidak ada foto</div>
                    @endif
                </div>

                <div class="gallery-thumb" onclick="openGalleryModal(1)">
                    @if($thumbOne)
                        <img src="{{ Storage::url($thumbOne) }}" alt="Foto kamar 2">
                    @else
                        <div class="gallery-placeholder">Foto</div>
                    @endif
                </div>

                <div class="gallery-thumb"
                    onclick="openGalleryModal(2)"
                    @if(count($galleryImages) > 3)
                        data-more="+{{ count($galleryImages) - 3 }} foto"
                    @endif>
                    @if($thumbTwo)
                        <img src="{{ Storage::url($thumbTwo) }}" alt="Foto kamar 3">
                    @else
                        <div class="gallery-placeholder">Foto</div>
                    @endif
                </div>
            </div>

            <div id="galleryModal" class="gallery-modal">
                <button type="button" class="gallery-modal-close" onclick="closeGalleryModal()">×</button>
                <button type="button" class="gallery-modal-nav gallery-modal-prev" onclick="prevGalleryImage()">‹</button>

                <div class="gallery-modal-content">
                    <img id="galleryModalImage" src="" alt="Foto kamar">
                    <div id="galleryModalCounter" class="gallery-modal-counter"></div>
                </div>

                <button type="button" class="gallery-modal-nav gallery-modal-next" onclick="nextGalleryImage()">›</button>
            </div>

            <div class="room-header-card">
                <div class="room-meta-top">
                    <div class="room-title-block">
                        <h1 class="room-name">{{ $kamar->nama }}</h1>
                        <p class="room-location">
                            {{ $kamar->address ?? 'Rafa Kost/Purwokerto' }}
                        </p>
                    </div>

                    <div class="price-badge">
                        <div class="price-amount">
                            Rp {{ number_format($kamar->harga_1_orang ?? $kamar->harga, 0, ',', '.') }}
                        </div>
                        <div class="price-period">/ Bulan untuk 1 orang</div>
                    </div>
                </div>

                <div class="room-specs">
                    <div class="spec-chip">
                        <span class="chip-label">KASUR</span>
                        <span class="chip-sub">{{ $kamar->bed_type ?? 'Single Bed' }}</span>
                    </div>

                    @php $bathroomType = $kamar->bathroom_type ?? ($kamar->kamar_mandi ?? 'luar'); @endphp

                    <div class="spec-chip">
                        <span class="chip-label">KAMAR MANDI</span>
                        <span class="chip-sub">{{ strtoupper($bathroomType) }}</span>
                    </div>

                    <div class="spec-chip">
                        <span class="chip-label">PENYIMPANAN</span>
                        <span class="chip-sub">{{ $kamar->size ?? 'Lemari' }}</span>
                    </div>

                    <div class="spec-chip">
                        <span class="chip-label">LISTRIK</span>
                        <span class="chip-sub">{{ $kamar->electricity ?? 'Bebas(Normal)' }}</span>
                    </div>
                </div>
            </div>

            <div class="section-card">
                <h2 class="section-title">Deskripsi</h2>
                <p class="desc-text">
                    {{ $kamar->description ?? 'Kamar ini cocok untuk kamu yang membutuhkan tempat tinggal yang nyaman dan praktis. Kondisi kamar bersih dan cukup untuk aktivitas sehari-hari.' }}
                </p>
            </div>

            <div class="section-card">
                <h2 class="section-title">Fasilitas Umum</h2>
                <div class="facilities-grid">
                    @php
                        $defaultFacilities = ['Wifi Gratis', 'Air Bersih', 'Listrik', 'Dapur Bersama', 'Parkir', 'Kulkas Bersama'];
                        $facilities = $kamar->facilities ?? $defaultFacilities;
                    @endphp

                    @foreach($facilities as $facility)
                        <div class="facility-tag">
                            {{ is_array($facility) ? ($facility['label'] ?? '-') : $facility }}
                        </div>
                    @endforeach
                </div>
            </div>

            @if(!empty($kamar->rules))
                <div class="section-card">
                    <h2 class="section-title">Peraturan Kost</h2>
                    <ul class="rules-list">
                        @foreach($kamar->rules as $rule)
                            <li>
                                <span class="rule-dot"></span>
                                {{ $rule }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

        </div>

        <div class="right-col">
            <div class="booking-card">
                <div class="booking-card-header">
                    <div class="kost-name">Rafa Kost</div>
                    <div class="booking-subheader">
                        <span class="booking-label">Booking Kamar</span>
                        <span class="availability-badge">Tersedia</span>
                    </div>
                </div>

                <div class="booking-body">
                    <div class="form-group">
                        <label class="form-label">Tanggal Masuk</label>
                        <input type="date" class="form-control" name="tanggal_masuk"
                            value="{{ old('tanggal_masuk', date('Y-m-d')) }}"
                            min="{{ date('Y-m-d') }}">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Durasi Sewa</label>
                        <select class="form-control" name="durasi" id="durasiSelect">
                            <option value="1">1 Bulan</option>
                            <option value="3">3 Bulan</option>
                            <option value="6">6 Bulan</option>
                            <option value="12">12 Bulan</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Orang</label>
                        <select class="form-control" name="orang" id="orangSelect">
                            <option value="1">1 Orang</option>
                            <option value="2">2 Orang</option>
                        </select>
                    </div>

                    <div class="booking-section-divider">Data Penyewa</div>

                    <div class="form-group">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" class="form-control" name="customer_name" id="customerName"
                            value="{{ old('customer_name', auth()->user()->name ?? '') }}"
                            placeholder="Masukkan nama lengkap">
                    </div>

                    <div class="form-group">
                        <label class="form-label">No WhatsApp</label>
                        <input type="text" class="form-control" name="customer_phone" id="customerPhone"
                            value="{{ old('customer_phone', auth()->user()->phone ?? '') }}"
                            placeholder="Contoh: 081234567890"
                            oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" name="customer_email" id="customerEmail"
                            value="{{ old('customer_email', auth()->user()->email ?? '') }}"
                            placeholder="nama@email.com">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Alamat Lengkap</label>
                        <textarea class="form-control" name="customer_address" id="customerAddress" rows="3"
                            placeholder="Masukkan alamat lengkap"></textarea>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Catatan Tambahan</label>
                        <textarea class="form-control" name="customer_note" id="customerNote" rows="2"
                            placeholder="Opsional"></textarea>
                    </div>

                    <div class="summary-box">
                        <div class="summary-section-label">
                            Rangkuman
                        </div>

                        <div class="summary-row">
                            <span class="label">Harga Sewa</span>
                            <span class="value" id="hargaSewa">Rp {{ number_format($kamar->harga_1_orang ?? $kamar->harga, 0, ',', '.') }}</span>
                        </div>

                        <div class="summary-row">
                            <span class="label">Durasi Sewa</span>
                            <span class="value" id="durasiLabel">1 Bulan</span>
                        </div>

                        <div class="summary-row">
                            <span class="label">Orang</span>
                            <span class="value" id="orangLabel">1 Orang</span>
                        </div>

                        <div class="summary-divider"></div>

                        <div class="summary-row summary-total">
                            <span class="label">Total Harga</span>
                            <span class="value" id="totalHarga">Rp {{ number_format($kamar->harga_1_orang ?? $kamar->harga, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <button type="button" class="btn-book" onclick="submitBooking()">
                        Sewa Sekarang
                    </button>

                    <p class="booking-note">
                        Pembayaran akan dikonfirmasi oleh pengelola kost.<br>
                        Tidak ada biaya tambahan tersembunyi.
                    </p>
                </div>
            </div>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    const galleryImages = @json(
        collect($galleryImages)->map(fn ($image) => Storage::url($image))->values()
    );

    let currentGalleryIndex = 0;

    function openGalleryModal(index = 0) {
        if (!galleryImages.length) return;

        currentGalleryIndex = index;

        if (currentGalleryIndex < 0) {
            currentGalleryIndex = 0;
        }

        if (currentGalleryIndex >= galleryImages.length) {
            currentGalleryIndex = galleryImages.length - 1;
        }

        updateGalleryModal();

        const modal = document.getElementById('galleryModal');

        if (modal) {
            modal.classList.add('show');
            document.body.style.overflow = 'hidden';
        }
    }

    function closeGalleryModal() {
        const modal = document.getElementById('galleryModal');

        if (modal) {
            modal.classList.remove('show');
            document.body.style.overflow = '';
        }
    }

    function updateGalleryModal() {
        const image = document.getElementById('galleryModalImage');
        const counter = document.getElementById('galleryModalCounter');

        if (!image || !counter || !galleryImages.length) return;

        image.src = galleryImages[currentGalleryIndex];
        counter.textContent = `${currentGalleryIndex + 1} / ${galleryImages.length}`;
    }

    function nextGalleryImage() {
        if (!galleryImages.length) return;

        currentGalleryIndex = (currentGalleryIndex + 1) % galleryImages.length;
        updateGalleryModal();
    }

    function prevGalleryImage() {
        if (!galleryImages.length) return;

        currentGalleryIndex = (currentGalleryIndex - 1 + galleryImages.length) % galleryImages.length;
        updateGalleryModal();
    }

    document.addEventListener('keydown', function (event) {
        const modal = document.getElementById('galleryModal');

        if (!modal || !modal.classList.contains('show')) return;

        if (event.key === 'Escape') {
            closeGalleryModal();
        }

        if (event.key === 'ArrowRight') {
            nextGalleryImage();
        }

        if (event.key === 'ArrowLeft') {
            prevGalleryImage();
        }
    });

    document.addEventListener('click', function (event) {
        const modal = document.getElementById('galleryModal');

        if (!modal || !modal.classList.contains('show')) return;

        if (event.target === modal) {
            closeGalleryModal();
        }
    });

    (function () {
        const harga1 = {{ (int) ($kamar->harga_1_orang ?? $kamar->harga) }};
        const harga2 = {{ (int) ($kamar->harga_2_orang ?? $kamar->harga) }};

        function formatRupiah(num) {
            return 'Rp ' + num.toLocaleString('id-ID');
        }

        const durasiSelect = document.getElementById('durasiSelect');
        const orangSelect  = document.getElementById('orangSelect');
        const durasiLabel  = document.getElementById('durasiLabel');
        const orangLabel   = document.getElementById('orangLabel');
        const hargaSewa    = document.getElementById('hargaSewa');
        const totalHarga   = document.getElementById('totalHarga');

        function updateSummary() {
            const bulan = parseInt(durasiSelect.value || 1);
            const orang = parseInt(orangSelect.value || 1);

            const hargaPerBulan = orang >= 2 ? harga2 : harga1;
            const total = hargaPerBulan * bulan;

            hargaSewa.textContent = formatRupiah(hargaPerBulan);
            durasiLabel.textContent = bulan + ' Bulan';
            orangLabel.textContent  = orang + ' Orang';
            totalHarga.textContent  = formatRupiah(total);
        }

        durasiSelect?.addEventListener('change', updateSummary);
        orangSelect?.addEventListener('change', updateSummary);

        updateSummary();

        window.submitBooking = function () {
            const tanggal = document.querySelector('[name="tanggal_masuk"]')?.value;
            const durasi  = durasiSelect?.value;
            const orang   = orangSelect?.value;

            const customerName = document.getElementById('customerName')?.value?.trim();
            const customerPhone = document.getElementById('customerPhone')?.value?.trim();
            const customerEmail = document.getElementById('customerEmail')?.value?.trim();
            const customerAddress = document.getElementById('customerAddress')?.value?.trim();
            const customerNote = document.getElementById('customerNote')?.value?.trim();

            if (!tanggal) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Tanggal belum dipilih',
                    text: 'Harap pilih tanggal masuk terlebih dahulu.',
                    confirmButtonColor: '#0ea5e9'
                });
                return;
            }

            if (!customerName) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Nama belum diisi',
                    text: 'Harap isi nama lengkap terlebih dahulu.',
                    confirmButtonColor: '#0ea5e9'
                });
                return;
            }

            if (!customerPhone) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Nomor WhatsApp belum diisi',
                    text: 'Harap isi nomor WhatsApp terlebih dahulu.',
                    confirmButtonColor: '#0ea5e9'
                });
                return;
            }

            const params = new URLSearchParams({
                tanggal_masuk: tanggal,
                durasi: durasi,
                orang: orang,
                customer_name: customerName,
                customer_phone: customerPhone,
                customer_email: customerEmail || '',
                customer_address: customerAddress || '',
                customer_note: customerNote || ''
            });

            const bookingUrl = `/booking/{{ $kamar->id ?? 1 }}?` + params.toString();

            Swal.fire({
                title: 'Apakah sudah yakin?',
                text: 'Apakah kamu yakin ingin dengan pesanannya?',
                imageUrl: "{{ asset('images/kasur.png') }}",
                imageWidth: 74,
                imageHeight: 74,
                imageAlt: 'Kasur',
                showCancelButton: true,
                confirmButtonText: 'Lanjut',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                buttonsStyling: false,
                customClass: {
                    popup: 'booking-confirm-popup',
                    title: 'booking-confirm-title',
                    htmlContainer: 'booking-confirm-text',
                    confirmButton: 'booking-confirm-btn',
                    cancelButton: 'booking-cancel-btn',
                    image: 'booking-swal-image'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = bookingUrl;
                }
            });
        };
    })();
</script>

@include('layouts.footer')

@endsection