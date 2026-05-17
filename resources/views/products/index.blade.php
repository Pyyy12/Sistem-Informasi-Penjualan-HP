@extends('layouts.app')

@section('content')

<h3>Data HP</h3>

<a href="{{ route('products.create') }}" class="btn btn-primary mb-3">
    Tambah HP
</a>

<table class="table table-bordered">
    <tr>
        <th>No</th>
        <th>Gambar</th>
        <th>Nama HP</th>
        <th>Merk</th>
        <th>Harga</th>
        <th>Stok</th>
        <th>Aksi</th>
    </tr>

    @foreach($products as $product)
    <tr>
        <td>{{ $loop->iteration }}</td>

        <td>
            @if($product->gambar)
            <img src="{{ asset('storage/'.$product->gambar) }}"
                 width="100">
            @endif
        </td>

        <td>{{ $product->nama_hp }}</td>
        <td>{{ $product->merk }}</td>
        <td>Rp {{ number_format($product->harga) }}</td>
        <td>{{ $product->stok }}</td>

        <td>
            <a href="{{ route('products.edit',$product->id) }}"
               class="btn btn-warning">
               Edit
            </a>

            <form action="{{ route('products.destroy',$product->id) }}"
                  method="POST"
                  style="display:inline">

                @csrf
                @method('DELETE')

                <button class="btn btn-danger">
                    Hapus
                </button>
            </form>
        </td>
    </tr>
    @endforeach

</table>

@endsection