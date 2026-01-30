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
                            <h4>Tabel Pembelian Barang</h4>
                            <a href="{{ route('dashboard.barang.create') }}"><button type="button" class="btn btn-primary">Tambah Pembelian</button></a>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered zero-configuration">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>ID Barang</th>
                                        <th>ID User</th>
                                        <th>Total Barang</th>
                                        <th>Total Harga</th>
                                        <th>Deskripsi</th>
                                        <th>Tanggal Pembelian</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($purchases as $purchase)
                                    <tr>
                                        <td>{{ $purchase->id }}</td>
                                        <td>{{ $purchase->good->id }} ({{ $purchase->good->name }})</td>
                                        <td>{{ $purchase->user->id }} ({{ $purchase->user->name }})</td>
                                        <td>{{ $purchase->total_goods }}</td>
                                        <td>{{ $purchase->total_price }}</td>
                                        <td>{{ $purchase->description }}</td>
                                        <td>{{ $purchase->purchase_date }}</td>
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