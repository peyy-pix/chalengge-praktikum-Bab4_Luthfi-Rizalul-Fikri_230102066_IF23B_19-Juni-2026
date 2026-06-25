{{-- resources/views/admin/report.blade.php --}}
@extends('layouts.master')

@section('title', 'Laporan Toko')

@push('styles')
    <style>
        .report-grid { display:grid; gap:1.5rem; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); }
        .chart-card { background:#fff; border-radius:1rem; padding:1.5rem; box-shadow:0 12px 28px rgba(15,23,42,.08); }
        .chart-card h5 { margin-bottom:1rem; color:#1f3a70; }
        .metric { font-size:2rem; font-weight:700; color:#1a3c5e; }
        .metric-label { color:#6c757d; }
        .sentiment-pill { display:inline-flex; align-items:center; gap:.5rem; padding:.6rem 1rem; border-radius:999px; font-size:.85rem; font-weight:600; }
        .sentiment-positive { background:#e8f4fd; color:#1667a7; }
        .sentiment-neutral  { background:#f8f7e8; color:#8d770b; }
        .sentiment-negative { background:#fde8e8; color:#a72b2b; }
        .bar-track { height:12px; background:#e9ecef; border-radius:999px; overflow:hidden; }
        .bar-fill { height:100%; border-radius:999px; }
        .bar-1 { background:#1a3c5e; }
        .bar-2 { background:#2e86c1; }
        .bar-3 { background:#d35400; }
        .small-label { font-size:.85rem; color:#6c757d; }
    </style>
@endpush

@section('content')
<div class="main-content">
    <div class="topbar">
        <div>
            <h5 class="mb-0 fw-bold" style="color:#1a3c5e">Laporan Analitik</h5>
            <small class="text-muted">Ringkasan performa review dan kupon</small>
        </div>
    </div>

    <div class="report-grid mb-4">
        <div class="chart-card">
            <h5>Analisis Sentimen Rating</h5>
            <div class="d-flex flex-column gap-3">
                <div>
                    <div class="d-flex justify-content-between">
                        <span class="fw-semibold">Positif (4–5)</span>
                        <span>{{ $sentiment['positive'] }}</span>
                    </div>
                    <div class="bar-track"><div class="bar-fill bar-1" style="width:{{ $sentiment['positive'] ? round($sentiment['positive'] / ($sentiment->sum() ?: 1) * 100) : 0 }}%"></div></div>
                </div>
                <div>
                    <div class="d-flex justify-content-between">
                        <span class="fw-semibold">Netral (3)</span>
                        <span>{{ $sentiment['neutral'] }}</span>
                    </div>
                    <div class="bar-track"><div class="bar-fill bar-2" style="width:{{ $sentiment['neutral'] ? round($sentiment['neutral'] / ($sentiment->sum() ?: 1) * 100) : 0 }}%"></div></div>
                </div>
                <div>
                    <div class="d-flex justify-content-between">
                        <span class="fw-semibold">Negatif (1–2)</span>
                        <span>{{ $sentiment['negative'] }}</span>
                    </div>
                    <div class="bar-track"><div class="bar-fill bar-3" style="width:{{ $sentiment['negative'] ? round($sentiment['negative'] / ($sentiment->sum() ?: 1) * 100) : 0 }}%"></div></div>
                </div>
            </div>
        </div>

        <div class="chart-card">
            <h5>Statistik Kupon</h5>
            <div class="d-flex flex-column gap-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="metric">{{ $couponStats['active'] }}</div>
                        <div class="small-label">Kupon Aktif</div>
                    </div>
                    <span class="sentiment-pill sentiment-positive">Aktif</span>
                </div>
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="metric">{{ $couponStats['expired'] }}</div>
                        <div class="small-label">Kupon Kadaluarsa</div>
                    </div>
                    <span class="sentiment-pill sentiment-negative">Kadaluarsa</span>
                </div>
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="metric">{{ number_format($couponStats['total_usage']) }}</div>
                        <div class="small-label">Total Penggunaan Kupon</div>
                    </div>
                    <span class="sentiment-pill sentiment-neutral">Total</span>
                </div>
            </div>
        </div>

        <div class="chart-card">
            <h5>Rata-rata Rating</h5>
            <div class="d-flex align-items-center justify-content-between gap-3">
                <div>
                    <div class="metric">{{ $averageRating ?: '0.00' }}</div>
                    <div class="small-label">Skor review rata-rata</div>
                </div>
                <div>
                    <span class="badge bg-primary fs-6">{{ $sentiment->sum() }} review</span>
                </div>
            </div>
        </div>
    </div>

    <div class="chart-card">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="mb-0">Kupon Terpopuler</h5>
            <span class="small text-muted">Urut berdasarkan penggunaan</span>
        </div>
        <div class="table-responsive">
            <table class="table table-borderless align-middle mb-0">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Diskon</th>
                        <th class="text-center">Terpakai</th>
                        <th class="text-end">Kadaluarsa</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($topCoupons as $coupon)
                        <tr>
                            <td class="fw-semibold">{{ $coupon->code }}</td>
                            <td>{{ $coupon->discount_type === 'percent' ? $coupon->discount_value . '%' : 'Rp ' . number_format($coupon->discount_value,0,',','.') }}</td>
                            <td class="text-center">{{ $coupon->used_count }}</td>
                            <td class="text-end text-muted">{{ $coupon->expires_at ? \Carbon\Carbon::parse($coupon->expires_at)->format('d M Y') : 'Tidak ada' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
