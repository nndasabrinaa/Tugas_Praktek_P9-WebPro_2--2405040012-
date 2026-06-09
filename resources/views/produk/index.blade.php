@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <h4>Data Produk</h4>
                </div>
                <div class="panel-body">
                    <div class="pull-right" style="margin-bottom: 10px;">
                        <a href="{{ route('produk.create') }}" class="btn btn-primary">
                            <i class="glyphicon glyphicon-plus"></i> Tambah Produk
                        </a>
                    </div>
                    
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th class="text-center" width="50">No</th>
                                <th>Nama Produk</th>
                                <th>Kategori</th>
                                <th class="text-center">Qty</th>
                                <th>Harga Beli</th>
                                <th>Harga Jual</th>
                                <th class="text-center" width="220">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($produk as $key => $p)
                            <tr>
                                <td class="text-center">{{ $key + 1 }}</td>
                                <td>{{ $p->nama }}</td>
                                <td>{{ $p->kategori->nama ?? 'Tanpa Kategori' }}</td>
                                <td class="text-center">{{ $p->qty }}</td>
                                <td>Rp {{ number_format($p->harga_beli, 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($p->harga_jual, 0, ',', '.') }}</td>
                                <td class="text-center">
                                    <form action="{{ route('produk.destroy', $p->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        
                                        <a href="{{ route('produk.show', $p->id) }}" class="btn btn-info btn-sm">
                                            <i class="glyphicon glyphicon-eye-open"></i> Detail
                                        </a>

                                        <a href="{{ route('produk.edit', $p->id) }}" class="btn btn-warning btn-sm">
                                            <i class="glyphicon glyphicon-edit"></i> Edit
                                        </a>

                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus produk ini?')">
                                            <i class="glyphicon glyphicon-trash"></i> Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center">Data Produk Kosong</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection