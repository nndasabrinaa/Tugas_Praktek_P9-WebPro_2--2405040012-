@extends('layouts.app')

@section('content')
<div class="panel panel-default">
    <div class="panel-heading"><h4>Data Kategori</h4></div>
    <div class="panel-body">
        <a href="{{ route('kategori.create') }}" class="btn btn-primary" style="margin-bottom: 10px;">Tambah Kategori</a>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th width="50">No</th>
                    <th>Nama Kategori</th>
                    <th width="200">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($kategori as $key => $k)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $k->nama }}</td>
                    <td>
                        <form action="{{ route('kategori.destroy', $k->id) }}" method="POST">
                            @csrf @method('DELETE')
                            <a href="{{ route('kategori.edit', $k->id) }}" class="btn btn-warning btn-sm">Edit</a>
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Hapus?')">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection