@extends('partials/body')
@section('body_section')
<div class="hero page-inner overlay" style="background-image: url('images/hero_bg_1.jpg');">

	<div class="container">
		<div class="row justify-content-center align-items-center">
			<div class="col-lg-9 text-center mt-5">
				<h1 class="heading" data-aos="fade-up">Properties</h1>

				<nav aria-label="breadcrumb" data-aos="fade-up" data-aos-delay="200">
					<ol class="breadcrumb text-center justify-content-center">
						<li class="breadcrumb-item "><a href="/">Home</a></li>
						<li class="breadcrumb-item active text-white-50" aria-current="page">Properties</li>
					</ol>
				</nav>
			</div>
		</div>
	</div>
</div>


<div class="section">
	<div class="container">
		<div class="row mb-5 align-items-center">
			<div class="col-lg-6 text-center mx-auto">
				<h2 class="font-weight-bold text-primary heading">Populer Properties</h2>
			</div>

		</div>
		<div class="row">
			<div class="col-12">
				<div class="property-slider-wrap">
					<div class="property-slider">
						@foreach($properties as $property)
                        <div class="property-item">
                            <a href="property.html" class="img">
								<a href="{{ url('property_details', $property->id) }}" class="img">
									<img src="{{ asset('storage/' . $property->image_dir) }}" alt="Gambar Properti" class="img-fluid">
								</a>
                            </a>
                            <div class="property-content">
								<div class="price mb-2"><span>{{ $property->name }}</span></div>

								<span class="d-block mb-2 text-black-50">{{ $property->created_at }}</span>

								<div class="price mb-2"><span>RP. {{ $property->price }},00</span></div>
								
								<div>
									<span class="city d-block me-3">{{ $property->location }}</span>
									<span class="d-block d-flex align-items-center me-3">{{ $property->road }}</span>
								</div>
								<br>
								<div>
									<span class="city d-block me-3">Informasi Properti</span>
									<span class="d-block d-flex align-items-center me-3">Sertifikat : {{ $property->sertifikat }}</span>
									<span class="d-block d-flex align-items-center me-3">Status : {{ $property->status }}</span>
									<span class="d-block d-flex align-items-center me-3">Tipe Properti : {{ $property->type }}</span>
									<span class="d-block d-flex align-items-center me-3">Luas Tanah : {{ $property->TL }} m<sup>2</sup></span>
									<span class="d-block d-flex align-items-center me-3">Luas Bangunan : {{ $property->TB }} m<sup>2</sup></span>
								</div>
								<br>                            
								<div>
									<span class="city d-block mb-3">Fasilitas</span>									
                                    <div class="specs d-flex mb-4">
                                        <span class="d-block d-flex align-items-center me-3">
                                            <span class="icon-bed me-2"></span>
                                            <span class="caption">Kamar Tidur : {{ $property->bed }}</span>
                                        </span>
                                        <span class="d-block d-flex align-items-center me-3">
                                            <span class="icon-bath me-2"></span>
                                            <span class="caption">Kamar Mandi : {{ $property->bathroom }}</span>
                                        </span>
                                    </div>
                                </div>
								<div>
									<span class="city d-block me-3">Lokasi Terdekat</span>
									<span class="d-block d-flex align-items-center me-3">Transpotasi : {{ $property->transportasi }}</span>
									<span class="d-block d-flex align-items-center me-3">Rumah Makan : {{ $property->rumah_makan }}</span>
									<span class="d-block d-flex align-items-center me-3">Rumah Sakit : {{ $property->rumah_sakit }}</span>
									<span class="d-block d-flex align-items-center me-3">Pendidikan : {{ $property->pendidikan }}</span>
									<span class="d-block d-flex align-items-center me-3">Lain Lain : {{ $property->lain_lain }}</span>
								</div>
								<br>
								<a href="{{url('property_details', $property->id)}}" class="btn btn-primary py-2 px-3">See details</a>
                            </div>
                        </div> <!-- .item -->
                        @endforeach
					</div>


					<div id="property-nav" class="controls" tabindex="0" aria-label="Carousel Navigation">
						<span class="prev" data-controls="prev" aria-controls="property" tabindex="-1">Prev</span>
						<span class="next" data-controls="next" aria-controls="property" tabindex="-1">Next</span>
					</div>

				</div>
			</div>

		</div>
	</div>
</div>


<div class="section section-properties">
	<div class="container">
		<div class="row">
			@foreach($properties as $property)
			<div class="col-xs-12 col-sm-6 col-md-6 col-lg-4">
				<div class="property-item mb-30">
					<a href="property.html" class="img">
						<a href="{{ url('property_details', $property->id) }}" class="img">
							<img src="{{ asset('storage/' . $property->image_dir) }}" alt="Gambar Properti" class="img-fluid">
						</a>
					</a>
					<div class="property-content">
						<div>
							<span class="city d-block me-3">{{ $property->name }}</span>
						</div>

						<span class="d-block mb-2 text-black-50">{{ $property->created_at }}</span>

						<div class="price mb-2"><span>RP. {{ $property->price }},00</span></div>
						
						<div>
							<span class="city d-block me-3">{{ $property->location }}</span>
							<span class="d-block d-flex align-items-center me-3">{{ $property->road }}</span>
						</div>
						<br>
						<div>
							<span class="city d-block me-3">Informasi Properti</span>
							<span class="d-block d-flex align-items-center me-3">Sertifikat : {{ $property->sertifikat }}</span>
							<span class="d-block d-flex align-items-center me-3">Status : {{ $property->status }}</span>
							<span class="d-block d-flex align-items-center me-3">Tipe Properti : {{ $property->type }}</span>
							<span class="d-block d-flex align-items-center me-3">Luas Tanah : {{ $property->LT }} m<sup>2</sup></span>
							<span class="d-block d-flex align-items-center me-3">Luas Bangunan : {{ $property->LB }} m<sup>2</sup></span>
						</div>
						<br>                            
						<div>
							<span class="city d-block mb-3">Fasilitas</span>									
							<div class="specs d-flex mb-4">
								<span class="d-block d-flex align-items-center me-3">
									<span class="icon-bed me-2"></span>
									<span class="caption">Kamar Tidur : {{ $property->bed }}</span>
								</span>
								<span class="d-block d-flex align-items-center me-3">
									<span class="icon-bath me-2"></span>
									<span class="caption">Kamar Mandi : {{ $property->bathroom }}</span>
								</span>
							</div>
						</div>
						<div>
							<span class="city d-block me-3">Lokasi Terdekat</span>
							<span class="d-block d-flex align-items-center me-3">Transpotasi : {{ $property->transportasi }}</span>
							<span class="d-block d-flex align-items-center me-3">Rumah Makan : {{ $property->rumah_makan }}</span>
							<span class="d-block d-flex align-items-center me-3">Rumah Sakit : {{ $property->rumah_sakit }}</span>
							<span class="d-block d-flex align-items-center me-3">Pendidikan : {{ $property->pendidikan }}</span>
							<span class="d-block d-flex align-items-center me-3">Lain Lain : {{ $property->lain_lain }}</span>
						</div>
						<br>
						<a href="{{url('property_details', $property->id)}}" class="btn btn-primary py-2 px-3">See details</a>
					</div>
				</div> <!-- .item -->
			</div>
			@endforeach
		</div>
		<div class="row align-items-center py-5">
			<div class="col-lg-3">
				Pagination (1 of 10)
			</div>
			<div class="col-lg-6 text-center">
				<div class="custom-pagination">
					<a href="#" class="active">1</a>
					<a href="#">2</a>
					<a href="#">3</a>
					<a href="#">4</a>
					<a href="#">5</a>
				</div>
			</div>
		</div>
	</div>
</div>

<div class="section section-properties">
	<div class="container">
		<div class="row">
			<h1>Barang</h1>
			<div class="col-xs-12 col-sm-6 col-md-6 col-lg-4">
				<div class="property-item mb-30">
					<a href="property.html" class="img">
						<a href="#" class="img">
							<img src="images/kayu_jati.jpg" alt="Gambar Properti" class="img-fluid">
						</a>
					</a>
					<div class="property-content">
						<div>
							<span class="city d-block me-3">Nama Barang</span>
						</div>

						<span class="d-block mb-2 text-black-50">Tanggal Listing</span>

						<div>
							<span class="city d-block me-3">kualitas</span>
							<span class="d-block d-flex align-items-center me-3">Bahan</span>
						</div>
						<br>
						<div>
							<span class="city d-block me-3">Informasi Barang</span>
							<span class="d-block d-flex align-items-center me-3">Toko : SHM</span>
							<span class="d-block d-flex align-items-center me-3">Harga Satuan : Rp. 50.000.000,00</span>
						</div>
						<br>                            
						<div>
							<span class="city d-block me-3">Deskripsi Barang</span>
							<span class="d-block d-flex align-items-center me-3">Lemari ini terbuat dari kayu jati</span>
						</div>
						<br>
						<a href="{{url('property_details', $property->id)}}" class="btn btn-primary py-2 px-3">See details</a>
					</div>
				</div> <!-- .item -->
			</div>

		</div>
		<div class="row align-items-center py-5">
			<div class="col-lg-3">
				Pagination (1 of 10)
			</div>
			<div class="col-lg-6 text-center">
				<div class="custom-pagination">
					<a href="#" class="active">1</a>
					<a href="#">2</a>
					<a href="#">3</a>
					<a href="#">4</a>
					<a href="#">5</a>
				</div>
			</div>
		</div>
	</div>
</div>


<div class="site-footer">
    <div class="container">
        <div class="row mt-5">
            <div class="col-12 text-center">
                <p>
                    Copyright &copy;
                    <script>
                        document.write(new Date().getFullYear());
                    </script>PT Palu Nusantara<i aria-hidden="true"></i>

                </p>
            </div>
        </div>
    </div> <!-- /.container -->
</div> <!-- /.site-footer -->
@endsection