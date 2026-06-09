@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-8 col-md-offset-2">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <h4>Detail Produk: {{ $produk->nama }}</h4>
                </div>
                <div class="panel-body">
                    <table class="table table-striped">
                        <tr>
                            <th width="150">Nama Produk</th>
                            <td>{{ $produk->nama }}</td>
                        </tr>
                        <tr>
                            <th>Kategori</th>
                            <td>{{ $produk->kategori->nama ?? 'Tanpa Kategori' }}</td>
                        </tr>
                        <tr>
                            <th>Stok (Qty)</th>
                            <td>{{ $produk->qty }} Unit</td>
                        </tr>
                        <tr>
                            <th>Harga Beli</th>
                            <td>Rp {{ number_format($produk->harga_beli) }}</td>
                        </tr>
                        <tr>
                            <th>Harga Jual</th>
                            <td>Rp {{ number_format($produk->harga_jual) }}</td>
                        </tr>
                        <tr>
                            <th>Dibuat Pada</th>
                            <td>{{ $produk->created_at->format('d M Y H:i') }}</td>
                        </tr>
                    </table>
                </div>
                <div class="panel-footer">
                    <a href="{{ route('produk.index') }}" class="btn btn-default">Kembali</a>
                    <a href="{{ route('produk.edit', $produk->id) }}" class="btn btn-warning">Edit Data</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection