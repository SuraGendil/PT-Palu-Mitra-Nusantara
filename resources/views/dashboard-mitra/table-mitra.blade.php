@extends('partials/dashboard-mitra-body')
@section('body_section')
<!--**********************************
    Content body start
***********************************-->
<div class="content-body">
    @include('breadcrumb')
    <!-- row -->

    <div class="container-fluid">
        <div class="row">                            
            <!-- /# column -->
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <div class="card-title d-flex justify-content-between align-items-center">   
                            <h4>Table Mitra</h4>
                            <a href="/dashboard-mitra/form-transaksi-mitra"><button type="button" class="btn btn-primary">Tambah Transaksi Mitra</button></a>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Mitra</th>
                                        <th>Barang</th>   
                                        <th>Jumlah Barang</th>
                                        <th>Total Harga</th>
                                        <th>Tanggal Pembelian</th>
                                        <th>Jatuh Tempo</th>   
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <th>1</th>
                                        <th>Toko Bangunan Abadi Jaya</th>
                                        <th>Pasir</th>
                                        <th>1 Ton</th>
                                        <th>12000000</th>
                                        <th>10/06/2023</th>
                                        <th>15/12/2024</th>
                                        <th>Belum Lunas</th>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <!-- /# card -->
            </div>
        </div>
    </div>
    <!-- #/ container -->
</div>
<!--**********************************
    Content body end
***********************************-->
@endsection
