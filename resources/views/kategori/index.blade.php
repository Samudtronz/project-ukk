@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Kategori Aspirasi</div>

                <div class="card-body">
                    <div class="button-group mb-3">
                        <a href="#" class="btn btn-primary">Tambah Kategori</a>
                </div>
                <form action="{{ route('kategori.store') }}" method="POST">
                    @csrf

                    <input type="text" name="ket_kategori" placeholder="Nama kategori">

                    <button type="submit">Simpan</button>
                </form>


                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table text-body mt--24">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Kategori</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                               @foreach ($kategori as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $item->ket_kategori }}</td>
                                    <td>
                                        <form action="{{ route('kategori.destroy', $item->id_kategori) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus kategori ini?')">Hapus</button>
                                        </form>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection