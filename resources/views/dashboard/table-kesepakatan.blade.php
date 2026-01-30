@extends('partials/dashboard-body')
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
                        <div class="card-title">
                            <h4>Table Kesepakatan</h4>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama</th>
                                        <th>Properti</th>   
                                        <th>Tanggal</th>
                                        <th>Harga Properti</th>   
                                        <th>Jenis Pembayaran</th>   
                                        <th>Penawaran</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <th>1</th>
                                        <th>Rahman</th>
                                        <th>Rahman Mini</th>
                                        <th>2024-06-14</th>
                                        <th>12000000</th>
                                        <th>Cash</th>
                                        <th>1000000</th>
                                        <th>Pending</th>
                                    </tr>
                                </tbody>
                                <tbody>
                                    @foreach($fixations as $index => $fixation)
                                        <tr>
                                            <th>{{ $index + 1 }}</th>
                                            <td>{{ $fixation->propertyOrder->user->name }}</td>
                                            <td>{{ $fixation->propertyOrder->property->name }}</td>
                                            <td>
                                                @if($fixation->fixation_status == 'not_yet')
                                                    <span class="badge badge-primary px-2">Pending</span>
                                                @elseif($fixation->fixation_status == 'agree')
                                                    <span class="badge badge-success px-2">agree</span>
                                                @else
                                                    <span class="badge badge-danger px-2">Desagree</span>
                                                @endif
                                            </td>
                                            <td>{{ $fixation->created_at->format('F d') }}</td>
                                            <td class="color-primary">${{ number_format($fixation->propertyOrder->property->price, 2) }}</td>
                                        </tr>
                                    @endforeach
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
