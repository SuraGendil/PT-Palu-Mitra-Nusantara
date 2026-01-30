@extends('partials/dashboard-body')
@section('body_section')
<div class="content-body">
    @include('breadcrumb')

    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="card-title d-flex justify-content-between align-items-center">
                            <h4>Tabel Barang</h4>
                            <a href="{{ route('dashboard.goods.create') }}"><button type="button" class="btn btn-primary">Tambah Barang</button></a>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered zero-configuration">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Nama</th>
                                        <th>Harga Per Unit</th>
                                        <th>Deskripsi</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($goods as $good)
                                    <tr>
                                        <td>{{ $good->id }}</td>
                                        <td>{{ $good->name }}</td>
                                        <td>{{ $good->unit_price }}</td>
                                        <td>{{ $good->description }}</td>
                                        <td>
                                            <a href="{{ route('dashboard.goods.edit', $good->id) }}" class="btn btn-sm btn-primary"><i class="fa fa-pencil color-danger"></i></a>
                                            <form action="{{ route('dashboard.goods.destroy', $good->id) }}" method="POST" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">
                                                    <i class="fa fa-close color-danger"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection