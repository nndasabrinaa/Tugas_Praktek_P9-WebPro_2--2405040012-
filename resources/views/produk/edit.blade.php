@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-8 col-md-offset-2">
            <div class="panel panel-default">
                <div class="panel-heading">Edit Produk</div>
                <div class="panel-body">
                    <form action="{{ route('produk.update', $produk->id) }}" method="POST" class="form-horizontal">
                        @csrf
                        @method('PUT') <div class="form-group">
                            <label class="col-md-4 control-label">Nama Produk</label>
                            <div class="col-md-6">
                                <input type="text" class="form-control" name="nama" value="{{ $produk->nama }}" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-md-4 control-label">Kategori</label>
                            <div class="col-md-6">
                                <select class="form-control" name="id_kategori" required>
                                    @foreach($kategori as $k)
                                        <option value="{{ $k->id }}" {{ $produk->id_kategori == $k->id ? 'selected' : '' }}>
                                            {{ $k->nama }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-md-4 control-label">Qty</label>
                            <div class="col-md-6">
                                <input type="number" class="form-control" name="qty" value="{{ $produk->qty }}" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-md-4 control-label">Harga Beli</label>
                            <div class="col-md-6">
                                <input type="number" class="form-control" name="harga_beli" value="{{ $produk->harga_beli }}" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-md-4 control-label">Harga Jual</label>
                            <div class="col-md-6">
                                <input type="number" class="form-control" name="harga_jual" value="{{ $produk->harga_jual }}" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="col-md-6 col-md-offset-4">
                                <button type="submit" class="btn btn-primary">Update Produk</button>
                                <a href="{{ route('produk.index') }}" class="btn btn-warning">Batal</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection