@extends('layouts.app')

@section('content')

<style>
.star-display{
    color:gold;
    font-size:20px;
}
.star-empty{
    color:#ccc;
    font-size:20px;
}
</style>

<div class="container">
<div class="row justify-content-center">
<div class="col-md-10">

<div class="card">
<div class="card-header">Histori Aspirasi</div>

{{-- ================= FILTER ================= --}}
<form method="GET" class="row mb-4 p-3">

<div class="col-md-3">
<input type="date"
name="tanggal"
value="{{ request('tanggal') }}"
class="form-control">
</div>

<div class="col-md-3">
<select name="kategori" class="form-control">
<option value="">Semua kategori</option>

@foreach ($kategori as $kat)
<option value="{{ $kat->id_kategori }}"
{{ request('kategori')==$kat->id_kategori?'selected':'' }}>
{{ $kat->ket_kategori }}
</option>
@endforeach

</select>
</div>

<div class="col-md-3">
<select name="status" class="form-control">
<option value="">Semua status</option>

<option value="Selesai" {{ request('status')=='Selesai'?'selected':'' }}>
Sudah ditanggapi
</option>

<option value="Proses" {{ request('status')=='Proses'?'selected':'' }}>
Sedang diproses
</option>

<option value="Menunggu" {{ request('status')=='Menunggu'?'selected':'' }}>
Belum ditanggapi
</option>

</select>
</div>

<div class="col-md-3">
<button class="btn btn-primary w-100">Filter</button>
</div>

</form>

{{-- ================= LIST HISTORI ================= --}}
<div class="card-body">
<div class="row">

@forelse ($histori as $item)

<div class="col-md-6 col-lg-4 mb-4">
<div class="card h-100 shadow-sm">
<div class="card-body">

<h5>{{ $item->judul }}</h5>

<p>
<strong>Kategori:</strong>
{{ $item->kategori->ket_kategori ?? '-' }}
</p>

<p>
<strong>Siswa:</strong>
{{ $item->siswa?->nama ?? '-' }}
</p>

<p>
<strong>Status:</strong>

@if($item->umpanbalik)
<span class="badge bg-success">
{{ $item->umpanbalik->status }}
</span>
@else
<span class="badge bg-secondary">
Menunggu
</span>
@endif
</p>

 @if($item->umpanbalik && $item->umpanbalik->status != 'Menunggu')
<hr>

<p class="mb-1"><strong>Tanggapan Admin:</strong></p>

<div class="alert alert-light border">
{{ $item->umpanbalik->umpan_balik ?? '-' }}
</div>

@endif

@if($item->umpanbalik && $item->umpanbalik->feedback)

<p class="mb-1"><strong>Rating Admin:</strong></p>

@for($i=1;$i<=5;$i++)
    @if($i <= $item->umpanbalik->feedback)
        <span class="star-display">★</span>
    @else
        <span class="star-empty">★</span>
    @endif
@endfor

@endif

</div>
</div>
</div>

@empty

<div class="col-12">
<div class="alert alert-secondary text-center">
Belum ada aspirasi.
</div>
</div>

@endforelse

</div>
</div>

</div>
</div>
</div>
</div>

@endsection