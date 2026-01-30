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
                            <h4>Tambah Properti</h4>
                        </div>
                        <div class="form-validation">
                            <form class="form-valide" action="{{ request()->route()->getName() == 'dashboard.properties.create' ? route('dashboard.properties.store') : route('dashboard.properties.update', ['property' => $property->id]) }}" method="post" enctype="multipart/form-data">
                                @csrf
                                @if (request()->route()->getName() == "dashboard.properties.edit")
                                    @method('PUT')
                                @endif
                                <div class="form-group row">
                                    <label class="col-lg-4 col-form-label" for="name">Nama <span class="text-danger">*</span>
                                    </label>
                                    <div class="col-lg-6">
                                        <input type="text" class="form-control" id="name" name="name" placeholder="Nama properti" value="{{$property->name ?? ''}}">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-lg-4 col-form-label" for="image_dir">Gambar <span class="text-danger">*</span>
                                    </label>
                                    <div class="col-lg-6">
                                        <div class="input-group mb-3">
                                            <div class="custom-file">
                                                <input type="file" class="custom-file-input" id="image_dir" name="image_dir" onchange="updateLabel()">
                                                <label class="custom-file-label" id="image_dir_label" for="image_dir">Pilih file</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-lg-4 col-form-label" for="location">Lokasi <span class="text-danger">*</span>
                                    </label>
                                    <div class="col-lg-6">
                                        <input type="text" class="form-control" id="location" name="location" placeholder="Lokasi properti" value="{{$property->location ?? ''}}">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-lg-4 col-form-label" for="description">Deskripsi <span class="text-danger">*</span>
                                    </label>
                                    <div class="col-lg-6">
                                        <textarea class="form-control" id="description" name="description" rows="5" placeholder="Deskripsi properti">{{$property->description ?? ''}}</textarea>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-lg-4 col-form-label" for="price">Harga <span class="text-danger">*</span>
                                    </label>
                                    <div class="col-lg-6">
                                        <input type="number" class="form-control" id="price" name="price" placeholder="Harga Awal Properti" value="{{$property->price ?? ''}}">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-lg-4 col-form-label" for="road">Jalan <span class="text-danger">*</span>
                                    </label>
                                    <div class="col-lg-6">
                                        <input type="text" class="form-control" id="road" name="road" placeholder="Jenis Jalan" value="{{$property->road ?? ''}}">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-lg-4 col-form-label" for="sertifikat">Sertifikat <span class="text-danger">*</span></label>
                                    <div class="col-lg-6">
                                        <select class="form-control" id="sertifikat" name="sertifikat">
                                            <option value="SHM" {{ isset($property) && $property->sertifikat == 'SHM' ? 'selected' : '' }}>SHM</option>
                                            <option value="HGB" {{ isset($property) && $property->sertifikat == 'HGB' ? 'selected' : '' }}>HGB</option>
                                            <option value="SHP" {{ isset($property) && $property->sertifikat == 'SHP' ? 'selected' : '' }}>SHP</option>
                                            <option value="SHMRS" {{ isset($property) && $property->sertifikat == 'SHMRS' ? 'selected' : '' }}>SHMRS</option>
                                            <option value="Girik" {{ isset($property) && $property->sertifikat == 'Girik' ? 'selected' : '' }}>Girik</option>
                                            <option value="AJB" {{ isset($property) && $property->sertifikat == 'AJB' ? 'selected' : '' }}>AJB</option>
                                            <option value="Tanah Wakaf" {{ isset($property) && $property->sertifikat == 'Tanah Wakaf' ? 'selected' : '' }}>Tanah Wakaf</option>
                                            <option value="HGU" {{ isset($property) && $property->sertifikat == 'HGU' ? 'selected' : '' }}>HGU</option>
                                            <option value="HPL" {{ isset($property) && $property->sertifikat == 'HPL' ? 'selected' : '' }}>HPL</option>
                                            <option value="SIPPT" {{ isset($property) && $property->sertifikat == 'SIPPT' ? 'selected' : '' }}>SIPPT</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-lg-4 col-form-label" for="type">Tipe <span class="text-danger">*</span></label>
                                    <div class="col-lg-6">
                                        <select class="form-control" id="type" name="type">
                                            <option value="21-24" {{ isset($property) && $property->type == '21-24' ? 'selected' : '' }}>21-24</option>
                                            <option value="36" {{ isset($property) && $property->type == '36' ? 'selected' : '' }}>36</option>
                                            <option value="45" {{ isset($property) && $property->type == '45' ? 'selected' : '' }}>45</option>
                                            <option value="54" {{ isset($property) && $property->type == '54' ? 'selected' : '' }}>54</option>
                                            <option value="60" {{ isset($property) && $property->type == '60' ? 'selected' : '' }}>60</option>
                                            <option value="70" {{ isset($property) && $property->type == '70' ? 'selected' : '' }}>70</option>
                                            <option value="90" {{ isset($property) && $property->type == '90' ? 'selected' : '' }}>90</option>
                                            <option value="120" {{ isset($property) && $property->type == '120' ? 'selected' : '' }}>120</option>
                                            <option value="140-200" {{ isset($property) && $property->type == '140-200' ? 'selected' : '' }}>140-200</option>
                                            <option value="+200" {{ isset($property) && $property->type == '+200' ? 'selected' : '' }}>+200</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-lg-4 col-form-label" for="LT">Luas Tanah (m<sup>2</sup>) <span class="text-danger">*</span>
                                    </label>
                                    <div class="col-lg-6">
                                        <input type="number" class="form-control" id="LT" name="LT" placeholder="Luas Tanah" value="{{$property->LT ?? ''}}">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-lg-4 col-form-label" for="LB">Luas Bangunan (m<sup>2</sup>) <span class="text-danger">*</span>
                                    </label>
                                    <div class="col-lg-6">
                                        <input type="number" class="form-control" id="LB" name="LB" placeholder="Luas Bangunan" value="{{$property->LB ?? ''}}">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-lg-4 col-form-label" for="bed">Kamar Tidur <span class="text-danger">*</span>
                                    </label>
                                    <div class="col-lg-6">
                                        <input type="text" class="form-control" id="bed" name="bed" placeholder="Jumlah Kamar Tidur" value="{{$property->bed ?? ''}}">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-lg-4 col-form-label" for="bathroom">Kamar Mandi <span class="text-danger" >*</span>
                                    </label>
                                    <div class="col-lg-6">
                                        <input type="text" class="form-control" id="bathroom" name="bathroom" placeholder="Jumlah Kamar Mandi" value="{{$property->bathroom ?? ''}}">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-lg-4 col-form-label" for="transportasi">Transportasi <span class="text-danger" >*</span>
                                    </label>
                                    <div class="col-lg-6">
                                        <input type="text" class="form-control" id="transportasi" name="transportasi" placeholder="Transportasi" value="{{$property->transportasi ?? ''}}">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-lg-4 col-form-label" for="rumah_makan">Lokasi Rumah Makan <span class="text-danger" >*</span>
                                    </label>
                                    <div class="col-lg-6">
                                        <input type="text" class="form-control" id="rumah_makan" name="rumah_makan" placeholder="rumah_makan" value="{{$property->rumah_makan ?? ''}}">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-lg-4 col-form-label" for="rumah_sakit">Lokasi Rumah Sakit <span class="text-danger" >*</span>
                                    </label>
                                    <div class="col-lg-6">
                                        <input type="text" class="form-control" id="rumah_sakit" name="rumah_sakit" placeholder="rumah_sakit" value="{{$property->rumah_sakit ?? ''}}">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-lg-4 col-form-label" for="pendidikan">Lokasi Pendidikan <span class="text-danger" >*</span>
                                    </label>
                                    <div class="col-lg-6">
                                        <input type="text" class="form-control" id="pendidikan" name="pendidikan" placeholder="pendidikan" value="{{$property->pendidikan ?? ''}}">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-lg-4 col-form-label" for="lain_lain">Lokasi lain_lain <span class="text-danger" >*</span>
                                    </label>
                                    <div class="col-lg-6">
                                        <input type="text" class="form-control" id="lain_lain" name="lain_lain" placeholder="lain_lain" value="{{$property->lain_lain ?? ''}}">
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
    <!-- #/ container -->
</div>
<script>
    function updateLabel() {
        var input = document.getElementById('image_dir');
        var label = document.getElementById('image_dir_label');
        var fileName = input.files[0].name;
        label.innerText = fileName;
    }
</script>
<!--**********************************
    Content body end
***********************************-->
@endsection
