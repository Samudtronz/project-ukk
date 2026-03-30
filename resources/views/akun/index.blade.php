@extends('layouts.app')

@section('content')
<div class="container">
<div class="row justify-content-center">
<div class="col-md-8">

<div class="card">
    <div class="card-header d-flex justify-content-between">
        <span>List Akun</span>

        <button class="btn btn-primary"
            data-bs-toggle="modal"
            data-bs-target="#createModal">
            Tambah Akun
        </button>
    </div>

    <div class="card-body">

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NIS</th>
                        <th>Nama</th>
                        <th>Kelas</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($siswa as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->nis }}</td>
                        <td>{{ $item->nama }}</td>
                        <td>{{ $item->kelas }}</td>
                        <td>
                            <a href="{{ route('akun.siswa.edit',$item->nis) }}"
                               class="btn btn-warning btn-sm">
                               Edit
                            </a>

                            <form action="{{ route('akun.siswa.destroy',$item->nis) }}"
                                  method="POST"
                                  class="d-inline">
                                @csrf
                                @method('DELETE')

                                <button class="btn btn-danger btn-sm"
                                    onclick="return confirm('Yakin hapus akun?')">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </div>
</div>

</div>
</div>
</div>

{{-- ================= MODAL TAMBAH ================= --}}
<div class="modal fade" id="createModal">
<div class="modal-dialog">
<div class="modal-content">

<form action="{{ route('akun.siswa.store') }}" method="POST">
@csrf

<div class="modal-header">
    <h5 class="modal-title">Tambah Akun</h5>
    <button class="btn-close" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">

    <div class="mb-3">
        <label>NIS</label>
        <input type="text" name="nis" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Nama</label>
        <input type="text" name="nama" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Kelas</label>
        <input type="text" name="kelas" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Password</label>
        <input type="password" name="password" class="form-control" required>
    </div>

</div>

<div class="modal-footer">
    <button class="btn btn-success">Simpan</button>
</div>

</form>

</div>
</div>
</div>

@endsection