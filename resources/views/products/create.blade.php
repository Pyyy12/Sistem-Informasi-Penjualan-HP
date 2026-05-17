@extends('layouts.app')

@section('content')

<h3>Tambah HP</h3>

<form action="{{ route('products.store') }}"
      method="POST"
      enctype="multipart/form-data">

    @csrf

    <div class="mb-3">
        <label>Nama HP</label>
        <input type="text"
               name="nama_hp"
               class="form-control">
    </div>

    <div class="mb-3">
        <label>Merk</label>
        <input type="text"
               name="merk"
               class="form-control">
    </div>

    <div class="mb-3">
        <label>Harga</label>
        <input type="number"
               name="harga"
               class="form-control">
    </div>

    <div class="mb-3">
        <label>Stok</label>
        <input type="number"
               name="stok"
               class="form-control">
    </div>

    <div class="mb-3">
        <label>Deskripsi</label>
        <textarea name="deskripsi"
                  class="form-control"></textarea>
    </div>

    <div class="mb-3">
        <label>Gambar</label>
        <input type="file"
               name="gambar"
               class="form-control">
    </div>

    <button class="btn btn-success">
        Simpan
    </button>

</form>

@endsection