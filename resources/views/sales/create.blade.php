@extends('layouts.app')

@section('content')

<h3>Tambah Penjualan</h3>

<form action="{{ route('sales.store') }}"
      method="POST">

    @csrf

    <div class="mb-3">
        <label>Pilih HP</label>

        <select name="product_id"
                class="form-control">

            @foreach($products as $product)
            <option value="{{ $product->id }}">
                {{ $product->nama_hp }}
            </option>
            @endforeach

        </select>
    </div>

    <div class="mb-3">
        <label>Nama Pembeli</label>

        <input type="text"
               name="nama_pembeli"
               class="form-control">
    </div>

    <div class="mb-3">
        <label>Jumlah</label>

        <input type="number"
               name="jumlah"
               class="form-control">
    </div>

    <button class="btn btn-primary">
        Simpan
    </button>

</form>

@endsection