@extends('body')
@section('body_section')

	<div class="hero page-inner overlay" style="background-image: url('images/hero_bg_1.jpg');">

		<div class="container">
			<div class="row justify-content-center align-items-center">
				<div class="col-lg-9 text-center mt-5">
					<h1 class="heading" data-aos="fade-up">Profil</h1>

					<nav aria-label="breadcrumb" data-aos="fade-up" data-aos-delay="200">
						<ol class="breadcrumb text-center justify-content-center">
							<li class="breadcrumb-item "><a href="/">Home</a></li>
							<li class="breadcrumb-item active text-white-50" aria-current="page">Profil</li>
						</ol>
					</nav>
				</div>
			</div>
		</div>
	</div>


	<div class="section">
        <div class="container">
            <div class="row">
                <div class="col-lg-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="row">
                        <div class="col-12 mb-3">
                            <p>Nama: Naufal Nabil Anugrah</p>
                        </div>
                        <div class="col-12 mb-3">
                            <p>Username: naufalnabilanugrah</p>
                        </div>
                        <div class="col-12 mb-3">
                            <p>Password: ********</p>
                        </div>
                        <div class="col-12 mb-3">
                            <p>Email: naufal@example.com</p>
                        </div>
                        <div class="col-12 mb-3">
                            <p>Phone Number: +1234567890</p>
                        </div>
    
                        <div class="col-12">
                            <a href="profil-edit" class="btn btn-primary">Edit Profil</a>
                        </div>
                    </div>
                </div>
    
                <div class="col-lg-6" data-aos="fade-up" data-aos-delay="300">
                    <h2>Daftar Properti yang Dipesan</h2>
                    <div class="row">
                        <div class="col-12 mb-3">
                            <div class="card mb-3">
                                <div class="card-body">
                                    <h5 class="card-title">Properti 1</h5>
                                    <p class="card-text">Lokasi: Jakarta</p>
                                    <p class="card-text">Harga: $200,000</p>
                                    <p class="card-text">Status: Pending</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 mb-3">
                            <div class="card mb-3">
                                <div class="card-body">
                                    <h5 class="card-title">Properti 2</h5>
                                    <p class="card-text">Lokasi: Surabaya</p>
                                    <p class="card-text">Harga: $150,000</p>
                                    <p class="card-text">Status: Disetujui</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 mb-3">
                            <div class="card mb-3">
                                <div class="card-body">
                                    <h5 class="card-title">Properti 3</h5>
                                    <p class="card-text">Lokasi: Bandung</p>
                                    <p class="card-text">Harga: $180,000</p>
                                    <p class="card-text">Status: Ditolak</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
     <!-- /.untree_co-section -->

	<div class="site-footer">
		<div class="container">

			<div class="row">
				<div class="col-lg-4">
					<div class="widget">
						<h3>Contact</h3>
						<address>43 Raymouth Rd. Baltemoer, London 3910</address>
						<ul class="list-unstyled links">
							<li><a href="tel://11234567890">+1(123)-456-7890</a></li>
							<li><a href="tel://11234567890">+1(123)-456-7890</a></li>
							<li><a href="mailto:info@mydomain.com">info@mydomain.com</a></li>
						</ul>
					</div> <!-- /.widget -->
				</div> <!-- /.col-lg-4 -->
				<div class="col-lg-4">
					<div class="widget">
						<h3>Sources</h3>
						<ul class="list-unstyled float-start links">
							<li><a href="#">About us</a></li>
							<li><a href="#">Services</a></li>
							<li><a href="#">Vision</a></li>
							<li><a href="#">Mission</a></li>
							<li><a href="#">Terms</a></li>
							<li><a href="#">Privacy</a></li>
						</ul>
						<ul class="list-unstyled float-start links">
							<li><a href="#">Partners</a></li>
							<li><a href="#">Business</a></li>
							<li><a href="#">Careers</a></li>
							<li><a href="#">Blog</a></li>
							<li><a href="#">FAQ</a></li>
							<li><a href="#">Creative</a></li>
						</ul>
					</div> <!-- /.widget -->
				</div> <!-- /.col-lg-4 -->
				<div class="col-lg-4">
					<div class="widget">
						<h3>Links</h3>
						<ul class="list-unstyled links">
							<li><a href="#">Our Vision</a></li>
							<li><a href="#">About us</a></li>
							<li><a href="#">Contact us</a></li>
						</ul>

						<ul class="list-unstyled social">
							<li><a href="#"><span class="icon-instagram"></span></a></li>
							<li><a href="#"><span class="icon-twitter"></span></a></li>
							<li><a href="#"><span class="icon-facebook"></span></a></li>
							<li><a href="#"><span class="icon-linkedin"></span></a></li>
							<li><a href="#"><span class="icon-pinterest"></span></a></li>
							<li><a href="#"><span class="icon-dribbble"></span></a></li>
						</ul>
					</div> <!-- /.widget -->
				</div> <!-- /.col-lg-4 -->
			</div> <!-- /.row -->

			<div class="row mt-5">
				<div class="col-12 text-center">
					<!-- 
              **==========
              NOTE: 
              Please don't remove this copyright link unless you buy the license here https://untree.co/license/  
              **==========
            -->

					<p>Copyright &copy;
						<script>document.write(new Date().getFullYear());</script>. All Rights Reserved. &mdash;
						Designed with love by <a href="https://untree.co">Untree.co</a>
						<!-- License information: https://untree.co/license/ -->
					</p>

				</div>
			</div>
		</div> <!-- /.container -->
	</div> <!-- /.site-footer -->


	@endsection