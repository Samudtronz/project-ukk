@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Detail Umpan Balik</span>
                    <a href="{{ route('umpan.index') }}" class="btn btn-sm btn-secondary">
                        Kembali
                    </a>
                </div>

                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-4 text-muted">Status</div>
                        <div class="col-md-8">
                            @switch($umpan->status)
                                @case('Selesai')
                                    <span class="badge bg-success">Selesai</span>
                                    @break
                                @case('Proses')
                                    <span class="badge bg-warning">Diproses</span>
                                    @break
                                @default
                                    <span class="badge bg-secondary">Menunggu</span>
                            @endswitch
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4 text-muted">Kategori</div>
                        <div class="col-md-8">
                            {{ $umpan->kategori->ket_kategori ?? '-' }}
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4 text-muted">Keterangan</div>
                        <div class="col-md-8">
                            {{ $umpan->inputaspirasi->ket ?? '-' }}
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 text-muted">Dibuat Pada</div>
                        <div class="col-md-8">
                            {{ $umpan->created_at->format('d M Y, H:i') }}
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
