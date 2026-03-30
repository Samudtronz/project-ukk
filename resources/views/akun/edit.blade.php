@extends('layouts.app')

@section('content')
<div class="container">
<div class="row justify-content-center">
<div class="col-md-6">

<div class="card">
<div class="card-header">Edit Akun</div>

<div class="card-body">

<form action="{{ route('akun.siswa.update',$siswa->nis) }}" method="POST">
@csrf
@method('PUT')

<div class="mb-3">
<label>NIS</label>
<input type="text" name="nis" class="form-control"
value="{{ $siswa->nis }}" required>
</div>

<div class="mb-3">
<label>Nama</label>
<input type="text" name="nama" class="form-control"
value="{{ $siswa->nama }}" required>
</div>

<div class="mb-3">
<label>Kelas</label>
<input type="text" name="kelas" class="form-control"
value="{{ $siswa->kelas }}" required>
</div>

<button class="btn btn-primary w-100">
Update
</button>

</form>

</div>
</div>

</div>
</div>
</div>
@endsection