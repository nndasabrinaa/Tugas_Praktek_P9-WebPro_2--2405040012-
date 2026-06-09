@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-head container-fluid" style="margin-top: 10px;">
                    <p><strong>Tambah Data Produk</strong></p>
                </div>
                
                <div class="panel-body">
                    <form class="form-horizontal" action="{{ route('produk.store') }}" method="post">
                        @csrf {{-- Cara modern untuk csrf token --}}

                        <div class="form-group">
                            <label class="control-label col-sm-2">Nama Produk</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" name="nama" value="{{ old('nama') }}">
                                @error('nama')
                                    <span class="label label-danger" style="color: red;">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-sm-2">Kategori Produk</label>
                            <div class="col-sm-10">
                                <select class="form-control" name="kategori">
                                    <option value="">Pilih Kategori</option>
                                    @foreach ($kategori as $k)
                                        <option value="{{ $k->id }}" {{ old('kategori') == $k->id ? 'selected' : '' }}>
                                            {{ $k->nama }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('kategori')
                                    <span class="label label-danger" style="color: red;">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-sm-2">Qty Awal</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" name="qty" value="{{ old('qty') }}">
                                @error('qty')
                                    <span class="label label-danger" style="color: red;">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-sm-2">Harga Jual</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" name="jual" value="{{ old('jual') }}">
                                @error('jual')
                                    <span class="label label-danger" style="color: red;">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-sm-2">Harga Beli</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" name="beli" value="{{ old('beli') }}">
                                @error('beli')
                                    <span class="label label-danger" style="color: red;">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="col-sm-offset-2 col-sm-10">
                                <button type="submit" class="btn btn-primary">Simpan</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection