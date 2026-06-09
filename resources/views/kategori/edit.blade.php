@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-8 col-md-offset-2">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <h4>Edit Kategori</h4>
                </div>
                <div class="panel-body">
                    <form action="{{ route('kategori.update', $kategori->id) }}" method="POST" class="form-horizontal">
                        @csrf
                        @method('PUT') <div class="form-group">
                            <label class="col-md-4 control-label">Nama Kategori</label>
                            <div class="col-md-6">
                                <input type="text" class="form-control" name="nama" value="{{ $kategori->nama }}" required autofocus>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="col-md-6 col-md-offset-4">
                                <button type="submit" class="btn btn-primary">
                                    <i class="glyphicon glyphicon-save"></i> Perbarui Kategori
                                </button>
                                <a href="{{ route('kategori.index') }}" class="btn btn-warning">
                                    <i class="glyphicon glyphicon-arrow-left"></i> Batal
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection