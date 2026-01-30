@extends('partials/dashboard-mitra-body')
@section('body_section')
<div class="content-body">
    @include('breadcrumb')

    <div class="container-fluid">
        <div class="row">                            
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <div class="card-title d-flex justify-content-between align-items-center">
                            <h4>Tambah Transaksi Mitra</h4>
                        </div>
                        <div class="form-validation">
                            <form class="form-valide">
                                <div class="form-group row">
                                    <label class="col-lg-4 col-form-label" for="nama_mitra">Nama Mitra <span class="text-danger">*</span></label>
                                    <div class="col-lg-6">
                                        <input type="text" class="form-control" id="nama_mitra" name="nama_mitra" placeholder="Nama Mitra">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-lg-4 col-form-label" for="nama_barang">Barang <span class="text-danger">*</span></label>
                                    <div class="col-lg-6">
                                        <input type="text" class="form-control" id="nama_barang" name="nama_barang" placeholder="Nama Barang">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-lg-4 col-form-label" for="total_goods">Total Barang <span class="text-danger">*</span></label>
                                    <div class="col-lg-6">
                                        <input type="number" class="form-control" id="total_goods" name="total_goods" placeholder="Total Barang" oninput="calculateTotalPrice()">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-lg-4 col-form-label" for="total_price">Total Harga <span class="text-danger">*</span></label>
                                    <div class="col-lg-6">
                                        <input type="number" class="form-control" id="total_price" name="total_price" placeholder="Total Harga">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-lg-4 col-form-label" for="purchase_date">Tanggal Pembelian <span class="text-danger">*</span></label>
                                    <div class="col-lg-6">
                                        <input type="date" class="form-control" id="purchase_date" name="purchase_date">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-lg-4 col-form-label" for="jatuh_tempo">Tanggal Jatuh Tempo <span class="text-danger">*</span></label>
                                    <div class="col-lg-6">
                                        <input type="date" class="form-control" id="jatuh_tempo" name="jatuh_tempo">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-lg-4 col-form-label" for="status">Status <span class="text-danger">*</span></label>
                                    <div class="col-lg-6">
                                        <input type="input" class="form-control" id="status" name="status" placeholder="Lunas/Belum Lunas">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-lg-8 ml-auto">
                                        <button type="submit" class="btn btn-primary">Submit</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection