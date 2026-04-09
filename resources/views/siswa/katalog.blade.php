@extends('layouts.app')
@section('title', 'Katalog Buku')
@section('topbar-title', 'Katalog Buku')
@section('sidebar-menu')
    <span class="menu-label">Menu Utama</span>
    <a href="{{ route('siswa.katalog') }}" class="menu-item active"><i class="fas fa-book"></i> Katalog Buku</a>
    <span class="menu-label">Lainnya</span>
    <a href="{{ route('siswa.dashboard') }}" class="menu-item"><i class="fas fa-home"></i> Dashboard</a>
    <a href="{{ route('siswa.peminjaman.riwayat') }}" class="menu-item"><i class="fas fa-history"></i> Riwayat Pinjam</a>
@endsection
@push('styles')
<style>
/* ── Search Bar ── */
.search-wrap{
    background:rgba(13,18,32,.95);
    border:1px solid rgba(99,102,241,.15);
    border-radius:16px;padding:20px 24px;
    margin-bottom:28px;
    box-shadow:0 4px 30px rgba(0,0,0,.3);
}
.search-inner{display:flex;gap:12px;flex-wrap:wrap;align-items:center;}
.search-input-wrap{flex:1;min-width:220px;position:relative;}
.search-input-wrap .fas{
    position:absolute;left:14px;top:50%;transform:translateY(-50%);
    color:#4b5563;font-size:14px;pointer-events:none;
}
.search-input-wrap .form-control{padding-left:40px;}
.search-select{width:190px;}

/* ── Book Grid ── */
.book-grid{
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(210px,1fr));
    gap:22px;
}

/* ── Book Card ── */
.book-card{
    background:rgba(13,18,32,.95);
    border:1px solid rgba(99,102,241,.1);
    border-radius:16px;overflow:hidden;
    transition:all .3s cubic-bezier(.25,.46,.45,.94);
    cursor:default;
    box-shadow:0 4px 24px rgba(0,0,0,.3);
}
.book-card:hover{
    transform:translateY(-6px);
    border-color:rgba(99,102,241,.4);
    box-shadow:0 12px 40px rgba(99,102,241,.2),0 4px 24px rgba(0,0,0,.4);
}

/* ── Cover ── */
.book-cover{
    height:210px;
    background:linear-gradient(135deg,var(--c1),var(--c2));
    display:flex;align-items:center;justify-content:center;
    font-size:42px;position:relative;overflow:hidden;
}
.book-cover::before{
    content:'';position:absolute;inset:0;
    background:linear-gradient(to top,rgba(0,0,0,.5) 0%,transparent 50%);
    z-index:1;
}
.book-cover img{
    width:100%;height:100%;object-fit:cover;
    transition:transform .4s ease;
}
.book-card:hover .book-cover img{transform:scale(1.06);}
.book-cover .cover-icon{
    position:relative;z-index:2;
    font-size:48px;color:rgba(255,255,255,.3);
}

/* ── Stock Badge ── */
.stock-badge{
    position:absolute;top:10px;right:10px;z-index:3;
    font-size:10px;font-weight:700;padding:4px 10px;border-radius:20px;
    letter-spacing:.5px;backdrop-filter:blur(8px);
}
.stock-badge.available{
    background:rgba(16,185,129,.2);color:#10b981;
    border:1px solid rgba(16,185,129,.3);
}
.stock-badge.empty{
    background:rgba(239,68,68,.2);color:#ef4444;
    border:1px solid rgba(239,68,68,.3);
}

/* ── Body ── */
.book-body{padding:16px;}
.book-title{
    font-size:13.5px;font-weight:700;color:#e2e8f0;
    line-height:1.4;margin-bottom:5px;
}
.book-author{
    font-size:11.5px;color:#4b5563;margin-bottom:10px;
    display:flex;align-items:center;gap:5px;
}
.book-author::before{content:'\f007';font-family:'Font Awesome 6 Free';font-weight:900;font-size:10px;}
.book-meta{display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;}
.book-year{
    font-size:10.5px;color:#374151;
    display:flex;align-items:center;gap:4px;
}
.book-year::before{content:'\f073';font-family:'Font Awesome 6 Free';font-weight:900;font-size:9px;}
.book-publisher{
    font-size:11px;color:#374151;margin-bottom:14px;
    display:flex;align-items:center;gap:5px;
}
.book-publisher::before{content:'\f1ea';font-family:'Font Awesome 6 Free';font-weight:900;font-size:10px;}
.book-footer{padding-top:12px;border-top:1px solid rgba(99,102,241,.08);}

/* ── Empty State ── */
.empty-state{
    grid-column:1/-1;text-align:center;
    padding:80px 20px;color:#374151;
}
.empty-state i{font-size:40px;opacity:.25;display:block;margin-bottom:16px;}
.empty-state p{font-size:14px;}
</style>
@endpush
@section('content')

<div class="search-wrap">
    <div class="search-inner">
        <form method="GET" style="display:contents;">
            <div class="search-input-wrap">
                <i class="fas fa-search"></i>
                <input type="text" name="search" class="form-control" placeholder="Cari judul, pengarang, kode buku..." value="{{ request('search') }}">
            </div>
            <select name="kategori" class="form-control search-select">
                <option value="">Semua Kategori</option>
                @foreach($kategoris as $kat)
                    <option value="{{ $kat }}" {{ request('kategori')==$kat?'selected':'' }}>{{ $kat }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Cari</button>
            @if(request('search') || request('kategori'))
                <a href="{{ route('siswa.katalog') }}" class="btn btn-secondary"><i class="fas fa-times"></i> Reset</a>
            @endif
        </form>
    </div>
</div>

@php
$colors = [
    ['#6366f1','#4f46e5'],
    ['#10b981','#059669'],
    ['#f59e0b','#d97706'],
    ['#8b5cf6','#7c3aed'],
    ['#ef4444','#dc2626'],
    ['#3b82f6','#2563eb'],
];
@endphp

<div class="book-grid">
    @forelse($buku as $i => $b)
    @php $c = $colors[$i % count($colors)]; @endphp
    <div class="book-card">
        <div class="book-cover" style="--c1:{{ $c[0] }};--c2:{{ $c[1] }};">
            @if($b->cover)
                <img src="{{ asset($b->cover) }}" alt="{{ $b->judul }}">
            @else
                <span class="cover-icon"><i class="fas fa-book"></i></span>
            @endif
            @if($b->stok_tersedia <= 0)
                <div class="stock-badge empty">HABIS</div>
            @else
                <div class="stock-badge available">{{ $b->stok_tersedia }} Tersedia</div>
            @endif
        </div>
        <div class="book-body">
            <div class="book-title">{{ $b->judul }}</div>
            <div class="book-author">{{ $b->pengarang }}</div>
            <div class="book-meta">
                <span class="badge badge-info">{{ $b->kategori }}</span>
                <span class="book-year">{{ $b->tahun_terbit }}</span>
            </div>
            <div class="book-publisher">{{ $b->penerbit }}</div>
            <div class="book-footer">
                @if($b->stok_tersedia > 0)
                    <a href="{{ route('siswa.peminjaman.create', $b) }}" class="btn btn-primary" style="width:100%;justify-content:center;font-size:12px;">
                        <i class="fas fa-hand-pointer"></i> Pinjam Buku Ini
                    </a>
                @else
                    <button class="btn btn-secondary" disabled style="width:100%;justify-content:center;font-size:12px;opacity:.5;cursor:not-allowed;">
                        <i class="fas fa-times-circle"></i> Stok Habis
                    </button>
                @endif
            </div>
        </div>
    </div>
    @empty
    <div class="empty-state">
        <i class="fas fa-search"></i>
        <p>Tidak ada buku ditemukan</p>
    </div>
    @endforelse
</div>
<div style="margin-top:28px;">{{ $buku->withQueryString()->links() }}</div>
@endsection
