@extends('layouts.app')

@section('page-title','Forum Aspirasi')

@section('content')

<div class="card shadow-sm border-0">

<div class="card-header bg-white fw-semibold">
    Kirim Aspirasi
</div>

<div class="card-body">

<form action="{{ route('input.store') }}" method="POST">
@csrf

<div class="mb-3">
<label class="form-label">Kategori</label>
<select name="id_kategori" class="form-select" required>
<option value="">-- Pilih Kategori --</option>

@foreach ($kategori as $item)
<option value="{{ $item->id_kategori }}">
{{ $item->ket_kategori }}
</option>
@endforeach

</select>
</div>

<div class="mb-3">
<label class="form-label">Judul</label>
<input type="text" name="judul" class="form-control">
</div>

<div class="mb-3">
<label class="form-label">Lokasi</label>
<input type="text" name="lokasi" class="form-control">
</div>

<div class="mb-3">
<label class="form-label">Keterangan</label>
<textarea name="ket" rows="4" class="form-control"></textarea>
</div>

<button class="btn btn-primary">
Kirim Aspirasi
</button>

<a href="{{ route('histori.index') }}" class="btn btn-outline-secondary">
Histori
</a>

</form>

</div>
</div>

@endsection