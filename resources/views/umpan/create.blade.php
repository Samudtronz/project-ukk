@extends('layouts.app')

@section('content')

<style>
.star{
    font-size:28px;
    cursor:pointer;
    color:#ccc;
    transition:.2s;
}
.star.active{
    color:gold;
    transform:scale(1.2);
}
</style>

<div class="container">
<div class="card">

<div class="card-header">
Tambah Umpan Balik
</div>

<div class="card-body">

<form action="{{ route('umpan.store') }}" method="POST">
@csrf

<div class="mb-3">
<label>Pilih Aspirasi</label>

<select name="id_pelaporan"
        id="id_pelaporan"
        class="form-control"
        required>

<option value="">-- Pilih Aspirasi --</option>

@foreach ($inputaspirasi as $inp)
<option value="{{ $inp->id_pelaporan }}"
data-kategori="{{ $inp->id_kategori }}">
{{ $inp->nis }} | {{ $inp->lokasi }} | {{ $inp->ket }}
</option>
@endforeach

</select>
</div>

<input type="hidden" name="id_kategori" id="id_kategori">

<div class="mb-3">
<label>Status</label>

<select name="status" class="form-control">
<option value="Menunggu">Menunggu</option>
<option value="Proses">Diproses</option>
<option value="Selesai">Selesai</option>
</select>
</div>

<div class="mb-3">
<label>Rating Aspirasi</label>

<div id="ratingBox">
    @for($i=1;$i<=5;$i++)
        <span class="star" data-value="{{ $i }}">★</span>
    @endfor
</div>

<input type="hidden" name="feedback" id="feedback" required>

<small class="text-muted">
Klik bintang untuk memberi penilaian
</small>
</div>

<div class="mb-3">
<label>Umpan Balik</label>

<textarea name="umpan_balik"
          class="form-control"
          required></textarea>
</div>

<button class="btn btn-primary w-100">
Simpan
</button>

</form>

</div>
</div>
</div>

<script>

let stars = document.querySelectorAll('.star');
let feedbackInput = document.getElementById('feedback');

stars.forEach((star,index)=>{

    star.addEventListener('click',function(){

        let rating = this.dataset.value;
        feedbackInput.value = rating;

        stars.forEach(s=>s.classList.remove('active'));

        stars.forEach((s,i)=>{
            if(i < rating){
                s.classList.add('active');
            }
        });

    });

});


document.getElementById('id_pelaporan')
.addEventListener('change',function(){

    let kategori =
        this.options[this.selectedIndex]
        .dataset.kategori;

    document.getElementById('id_kategori').value = kategori;
});

</script>

@endsection