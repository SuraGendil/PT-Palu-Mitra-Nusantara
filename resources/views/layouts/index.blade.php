@extends('partials/body')
@section('body_section')
<div class="hero">
    <div class="hero-slide">
        <video autoplay loop muted playsinline class="background-video">
            <source src="videos/Palu Nusantara-2.mp4" type="video/mp4">
            Your browser does not support the video tag.
        </video>
    </div>
</div>




<div class="section">
    <div class="container">
        <div class="row mb-5 align-items-center">
            <div class="col-lg-6">
                <h2 class="font-weight-bold text-primary heading">Popular Properties</h2>
            </div>
            <div class="col-lg-6 text-lg-end">
                <p><a href="/property" target="_blank" class="btn btn-primary text-white py-3 px-4">View all
                        properties</a>
                </p>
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

<div class="section sec-testimonials">
    <div class="container">
        <div class="row mb-5 align-items-center">
            <div class="col-md-6">
                <h2 class="font-weight-bold heading text-primary mb-4 mb-md-0">Ulasan</h2>
            </div>
            <div class="col-md-6 text-md-end">
                <div id="testimonial-nav">
                    <span class="prev" data-controls="prev">Prev</span>

                    <span class="next" data-controls="next">Next</span>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-4">

            </div>
        </div>
        <div class="testimonial-slider-wrap">
            <div class="testimonial-slider">
                <div class="item">
                    <div class="testimonial">
                        <img src="images/Revan.png" alt="Image" class="img-fluid rounded-circle w-25 mb-4">
                        <div class="rate">                                   
                            <span class="text-warning">Rating: 5 / 5</span>
                        </div>
                        <h3 class="h5 text-primary mb-4">Revan</h3>
                        <blockquote>
                            <p>&ldquo;Properti yang sangat bagus dan terawat dengan baik. Lokasinya strategis dan dekat dengan berbagai fasilitas umum.&rdquo;</p>
                        </blockquote>
                    </div>
                </div>
                <div class="item">
                    <div class="testimonial">
                        <img src="images/Naufal.png" alt="Image" class="img-fluid rounded-circle w-25 mb-4">
                        <div class="rate">                                   
                            <span class="text-warning">Rating: 4 / 5</span>
                        </div>
                        <h3 class="h5 text-primary mb-4">Naufal</h3>
                        <blockquote>
                            <p>&ldquo;Tempat yang nyaman dengan lingkungan yang bersih. Harga yang ditawarkan juga sepadan dengan kualitas properti.&rdquo;</p>
                        </blockquote>
                    </div>
                </div>
                <div class="item">
                    <div class="testimonial">
                        <img src="images/Shidiq.png" alt="Image" class="img-fluid rounded-circle w-25 mb-4">
                        <div class="rate">                                   
                            <span class="text-warning">Rating: 5 / 5</span>
                        </div>
                        <h3 class="h5 text-primary mb-4">Revan</h3>
                        <blockquote>
                            <p>&ldquo;Saya sangat puas dengan properti ini. Pemilik sangat ramah dan responsif terhadap kebutuhan kami.&rdquo;</p>
                        </blockquote>
                    </div>
                </div>

                
            </div>
        </div>
    </div>
</div>


<div class="section section-4 bg-light">
    <div class="container">
        <div class="row justify-content-center  text-center mb-5">
            <div class="col-lg-5">
                <h2 class="font-weight-bold heading text-primary mb-4">Let's find home that's perfect for you</h2>
                <p class="text-black-50">Temukan Rumah Yang indah dan sesuai dengan keinginan anda.</p>
            </div>
        </div>
        <div class="row justify-content-between mb-5">
            <div class="col-lg-7 mb-5 mb-lg-0 order-lg-2">
                <div class="img-about dots">
                    <img src="images/hero_bg_3.jpg" alt="Image" class="img-fluid">
                </div>
            </div>
            <div class="col-lg-4">
                <div class="d-flex feature-h">
                    <span class="wrap-icon me-3">
                        <span class="icon-home2"></span>
                    </span>
                    <div class="feature-text">
                        <h3 class="heading">Properties</h3>
                        <p class="text-black-50">Kamu menyediakan Properties Lebih dari puluhan properti yang kami jual</p>
                    </div>
                </div>

                <div class="d-flex feature-h">
                    <span class="wrap-icon me-3">
                        <span class="icon-person"></span>
                    </span>
                    <div class="feature-text">
                        <h3 class="heading">Top Rated Properties</h3>
                        <p class="text-black-50">Rata Rata Review kami mendapatkan 4.8 / 5, yang menandakan bahwa Properties kami sangat baik</p>
                    </div>
                </div>

                <div class="d-flex feature-h">
                    <span class="wrap-icon me-3">
                        <span class="icon-security"></span>
                    </span>
                    <div class="feature-text">
                        <h3 class="heading">Legit Properties</h3>
                        <p class="text-black-50">Layanan Kami sangat dapat dipercaya dan aman untuk anda</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="row section-counter mt-5">
            <div class="col-6 col-sm-6 col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="300">
                <div class="counter-wrap mb-5 mb-lg-0">
                    <span class="number"><span class="countup text-primary">3298</span></span>
                    <span class="caption text-black-50"># of Buy Properties</span>
                </div>
            </div>
            <div class="col-6 col-sm-6 col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="400">
                <div class="counter-wrap mb-5 mb-lg-0">
                    <span class="number"><span class="countup text-primary">2181</span></span>
                    <span class="caption text-black-50"># of Sell Properties</span>
                </div>
            </div>
            <div class="col-6 col-sm-6 col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="500">
                <div class="counter-wrap mb-5 mb-lg-0">
                    <span class="number"><span class="countup text-primary">9316</span></span>
                    <span class="caption text-black-50"># of All Properties</span>
                </div>
            </div>
            <div class="col-6 col-sm-6 col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="600">
                <div class="counter-wrap mb-5 mb-lg-0">
                    <span class="number"><span class="countup text-primary">7191</span></span>
                    <span class="caption text-black-50"># of Agents</span>
                </div>
            </div>
            <div class="col-6 mx-auto">
                <canvas id="propertyChart" width="100" height="400"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="section">
    <div class="row justify-content-center footer-cta" data-aos="fade-up">
        <div class="col-lg-7 mx-auto text-center">
            <h2 class="mb-4 ">Bergabung dan berkerja sama dengan kami</h2>
            <p><a href="#" target="_blank" class="btn btn-primary text-white py-3 px-4">Apply for PT Palu Nusantara</a></p>
        </div>
    </div>
</div>

<div class="section section-5 bg-light">
    <div class="container">
        <div class="row justify-content-center  text-center mb-5">
            <div class="col-lg-6 mb-5">
                <h2 class="font-weight-bold heading text-primary mb-4">Agent Agent Kami Yang dapat dihubugi</h2>
                <p class="text-black-50">Jika Ingin informasi lebih lanjut silahkan hubungi dibawah ini</p>
            </div>
        </div>
        <div class="row">
            <div class="col-sm-6 col-md-6 col-lg-4 mb-5 mb-lg-0">
                <div class="h-100 person">

                    <img src="images/Rahman.png" alt="Image" class="img-fluid">

                    <div class="person-contents">
                        <h2 class="mb-0"><a href="#">Rahman</a></h2>
                        <span class="meta d-block mb-3">Real Estate Agent</span>
                        <p>Rahman adalah agen real estate berpengalaman dengan lebih dari 10 tahun di industri ini. Dia dikenal karena keahliannya dalam menemukan properti terbaik untuk kliennya serta memberikan pelayanan yang ramah dan profesional. Rahman selalu berkomitmen untuk memastikan bahwa setiap transaksi berjalan lancar dan sesuai dengan harapan pelanggan.</p>

                        <ul class="social list-unstyled list-inline dark-hover">
                            <li class="list-inline-item"><a href="#"><span class="icon-twitter"></span></a></li>
                            <li class="list-inline-item"><a href="#"><span class="icon-facebook"></span></a></li>
                            <li class="list-inline-item"><a href="#"><span class="icon-linkedin"></span></a></li>
                            <li class="list-inline-item"><a href="#"><span class="icon-instagram"></span></a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-md-6 col-lg-4 mb-5 mb-lg-0">
                <div class="h-100 person">

                    <img src="images/Rahman.png" alt="Image" class="img-fluid">

                    <div class="person-contents">
                        <h2 class="mb-0"><a href="#">Rahman</a></h2>
                        <span class="meta d-block mb-3">Real Estate Agent</span>
                        <p>Rahman adalah agen real estate berpengalaman dengan lebih dari 10 tahun di industri ini. Dia dikenal karena keahliannya dalam menemukan properti terbaik untuk kliennya serta memberikan pelayanan yang ramah dan profesional. Rahman selalu berkomitmen untuk memastikan bahwa setiap transaksi berjalan lancar dan sesuai dengan harapan pelanggan.</p>

                        <ul class="social list-unstyled list-inline dark-hover">
                            <li class="list-inline-item"><a href="#"><span class="icon-twitter"></span></a></li>
                            <li class="list-inline-item"><a href="#"><span class="icon-facebook"></span></a></li>
                            <li class="list-inline-item"><a href="#"><span class="icon-linkedin"></span></a></li>
                            <li class="list-inline-item"><a href="#"><span class="icon-instagram"></span></a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-md-6 col-lg-4 mb-5 mb-lg-0">
                <div class="h-100 person">

                    <img src="images/Rahman.png" alt="Image" class="img-fluid">

                    <div class="person-contents">
                        <h2 class="mb-0"><a href="#">Rahman</a></h2>
                        <span class="meta d-block mb-3">Real Estate Agent</span>
                        <p>Rahman adalah agen real estate berpengalaman dengan lebih dari 10 tahun di industri ini. Dia dikenal karena keahliannya dalam menemukan properti terbaik untuk kliennya serta memberikan pelayanan yang ramah dan profesional. Rahman selalu berkomitmen untuk memastikan bahwa setiap transaksi berjalan lancar dan sesuai dengan harapan pelanggan.</p>

                        <ul class="social list-unstyled list-inline dark-hover">
                            <li class="list-inline-item"><a href="#"><span class="icon-twitter"></span></a></li>
                            <li class="list-inline-item"><a href="#"><span class="icon-facebook"></span></a></li>
                            <li class="list-inline-item"><a href="#"><span class="icon-linkedin"></span></a></li>
                            <li class="list-inline-item"><a href="#"><span class="icon-instagram"></span></a></li>
                        </ul>
                    </div>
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
    </div>
</div>
@endsection