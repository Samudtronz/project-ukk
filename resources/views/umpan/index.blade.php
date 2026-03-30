@extends('layouts.app')

@section('content')
<div class="container">
<div class="card">

<a href="{{ route('umpan.create') }}"
   class="btn btn-primary m-3">
   Tambah Umpan Balik
</a>

<div class="card-body">

<table id="tableUmpan" class="table table-striped">
<thead>
<tr>
<th>No</th>
<th>Judul</th>
<th>Lokasi</th>
<th>Status</th>
<th>Aksi</th>
</tr>
</thead>

<tbody>
@foreach($umpan as $u => $ump)
<tr>
<td>{{ $u + 1 }}</td>
<td>{{ $ump->inputaspirasi->judul ?? '-' }}</td>
<td>{{ $ump->inputaspirasi->lokasi ?? '-' }}</td>

<td>
@switch($ump->status)
@case('Selesai')
<span class="badge bg-success">Selesai</span>
@break

@case('Proses')
<span class="badge bg-warning">Diproses</span>
@break

@default
<span class="badge bg-secondary">Menunggu</span>
@endswitch
</td>

<td>
<a href="{{ route('umpan.show',$ump->id_umpanbalik) }}"
class="btn btn-info btn-sm">
Lihat
</a>
</td>

</tr>
@endforeach
</tbody>
</table>

</div>
</div>
</div>

<script>
$(document).ready(function () {
    let table = $('#tableUmpan').DataTable({
        order: [[0, 'desc']]
    });

    table.on('order.dt search.dt', function () {
        table.column(0, {search:'applied', order:'applied'})
            .nodes()
            .each(function (cell, i) {
                cell.innerHTML = i + 1;
            });
    }).draw();
});
</script>
@endsection