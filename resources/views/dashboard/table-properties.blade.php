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
                        <div class="card-title d-flex justify-content-between align-items-center">
                            <h4>Table Properti</h4>
                            <a href="/dashboard/properties/create"><button type="button" class="btn btn-primary">Tambah Properti</button></a>
                        </div>
                        <div class="table-responsive">
                            <table class="table header-border">
                                <thead>
                                    <tr>
                                        {{-- ID --}}
                                        <th>No.</th>

                                        {{-- Property --}}
                                        <th>Nama</th>
                                        <th>Gambar</th>
                                        <th>Deskripsi</th>
                                        <th>Harga</th>
                                        
                                        
                                        {{-- Lokasi Property --}}
                                        <th>Lokasi</th>
                                        <th>Road</th>
                                        
                                        {{-- Informasi Properti --}}
                                        <th>Sertifikat</th>
                                        <th>Type Properti</th>
                                        <th>Luas Tanah</th>
                                        <th>Luas Bangunan</th>
                                        
                                        {{-- Fasilitas --}}
                                        <th>Kamar Tidur</th>
                                        <th>Kamar Mandi</th>
                                        
                                        {{-- Lokasi Terdekat --}}
                                        <th>Transpotasi</th>
                                        <th>Rumah Makan</th>
                                        <th>Rumah Sakit</th>
                                        <th>Pendidikan</th>
                                        <th>Lain Lain</th>
                                        
                                        {{-- Respon --}}
                                        <th>status</th> 
                                        <th>Aksi</th>

                                        {{-- Data Dimasukan --}}
                                        <th>Tanggal Listing</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($properties as $property)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $property->name }}</td>
                                        <td>
                                            <img src="{{ asset('storage/' . $property->image_dir) }}" alt="Gambar Properti" style="width: 100px; height: 100px;">
                                        </td>
                                        <td>{{ $property->location }}</td>
                                        <td>{{ $property->description }}</td>
                                        <td>RP. {{ number_format($property->price, 0, ',', '.') }}</td>
                                        <td>{{ $property->road }}</td>
                                        <td>{{ $property->sertifikat }}</td>
                                        <td>{{ $property->type }}</td>
                                        <td>{{ $property->LT }}</td>
                                        <td>{{ $property->LB }}</td>
                                        <td>{{ $property->bed }}</td>
                                        <td>{{ $property->bathroom }}</td>
                                        <td>{{ $property->transportasi }}</td>
                                        <td>{{ $property->rumah_makan }}</td>
                                        <td>{{ $property->rumah_sakit }}</td>
                                        <td>{{ $property->pendidikan }}</td>
                                        <td>{{ $property->lain_lain }}</td>
                                        <td><span class="badge badge-{{ $property->status == 'available' ? 'success' : 'danger' }}">{{ $property->status }}</span></td>
                                        <td>
                                            <a href="{{ route('dashboard.properties.edit', ['property' => $property->id]) }}" data-toggle="tooltip" data-placement="top" title="Edit"><i class="fa fa-pencil color-muted m-r-5"></i></a>
                                            <form action="{{ route('dashboard.properties.destroy', ['property' => $property->id]) }}" method="post" class="d-inline-block">
                                                @csrf
                                                @method('delete')
                                                <button class="btn btn-link p-0" data-toggle="tooltip" data-placement="top" title="Delete">
                                                    <i class="fa fa-close color-danger"></i>
                                                </button>
                                            </form>
                                        </td>
                                        <td>{{ $property->created_at->format('d M Y H:i:s') }}</td>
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