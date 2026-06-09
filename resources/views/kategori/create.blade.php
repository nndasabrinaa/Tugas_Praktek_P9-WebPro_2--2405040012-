@extends('layouts.app')

@section('content')
<div class="panel panel-default">
    <div class="panel-heading">Tambah Kategori</div>
    <div class="panel-body">
        <form action="{{ route('kategori.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>Nama Kategori</label>
                <input type="text" name="nama" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
        </form>
    </div>
</div>
@endsection