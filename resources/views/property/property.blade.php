<!doctype html>
<html lang="en">

<head>
    <base href="/public">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="author" content="Untree.co">
    <link rel="shortcut icon" href="favicon.png">

    <meta name="description" content="" />
    <meta name="keywords" content="bootstrap, bootstrap5" />

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Work+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="fonts/icomoon/style.css">
    <link rel="stylesheet" href="fonts/flaticon/font/flaticon.css">

    <link rel="stylesheet" href="css/tiny-slider.css">
    <link rel="stylesheet" href="css/aos.css">
    <link rel="stylesheet" href="css/style.css">

    <title>Property &mdash; Palu Nusantara</title>
</head>

<body>

    <div class="site-mobile-menu site-navbar-target">
        <div class="site-mobile-menu-header">
            <div class="site-mobile-menu-close">
                <span class="icofont-close js-menu-toggle"></span>
            </div>
        </div>
        <div class="site-mobile-menu-body"></div>
    </div>

    <nav class="site-nav">
        <div class="container">
            <div class="menu-bg-wrap">
                <div class="site-navigation">
                    <a href="/" class="logo m-0 float-start">Property</a>
                    <ul class="js-clone-nav d-none d-lg-inline-block text-start site-menu float-end">
                        <li><a href="/">Home</a></li>
                        <li><a href="/property">Properties</a></li>
                        <li><a href="services">Services</a></li>
                        <li><a href="about">About</a></li>
                        <li><a href="contact">Contact Us</a></li>
                        <li><a href="/auth">Login</a></li>
                    </ul>
                    <a href="#"
                        class="burger light me-auto float-end mt-1 site-menu-toggle js-menu-toggle d-inline-block d-lg-none"
                        data-toggle="collapse" data-target="#main-navbar">
                        <span></span>
                    </a>
                </div>
            </div>
        </div>
    </nav>


    <div class="hero page-inner overlay" style="background-image: url('images/hero_bg_3.jpg');">
        <div class="container">
            <div class="row justify-content-center align-items-center">
                <div class="col-lg-9 text-center mt-5">
                    <h1 class="heading" data-aos="fade-up">{{ $properties->name }}</h1>
                    <nav aria-label="breadcrumb" data-aos="fade-up" data-aos-delay="200">
                        <ol class="breadcrumb text-center justify-content-center">
                            <li class="breadcrumb-item "><a href="/">Home</a></li>
                            <li class="breadcrumb-item "><a href="/property">Properties</a></li>
                            <li class="breadcrumb-item active text-white-50"
                                aria-current="page">{{ $properties->name }}</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>


    <div class="section">
        <div class="container">
            <div class="row justify-content-between">
                <div class="col-lg-7">
                    <div class="img-property-slide-wrap">
                        <div class="img-property-slide">
                            <img src="{{ asset('storage/' . $properties->image_dir) }}" alt="Gambar Properti">
                            <img src="{{ asset('storage/' . $properties->image_dir) }}" alt="Gambar Properti">
                            <img src="{{ asset('storage/' . $properties->image_dir) }}" alt="Gambar Properti">
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div>
                        <h2 class="city d-block me-3">{{ $properties->name }}</h2>
                        <span class="d-block mb-2 text-black-50">{{ $properties->created_at }}</span>

                    </div>
                    <div>
                        <span class="city d-block me-3"><b>{{ $properties->location }}</b></span>
                        <span class="d-block d-flex align-items-center me-3">{{ $properties->road }}</span>
                    </div>

                    <p class="text-black-50">{{ $properties->description }}</p>
                    
                    <div class="price mb-2"><span><b>RP. {{ $properties->price }},00</b></span></div>
                        

                        <br>
                        <div>
                            <span class="city d-block me-3"><b>Informasi Properti</b></span>
                            <span class="d-block d-flex align-items-center me-3">Sertifikat : {{ $properties->sertifikat }}</span>
                            <span class="d-block d-flex align-items-center me-3">Status : {{ $properties->status }}</span>
                            <span class="d-block d-flex align-items-center me-3">Tipe Properti : {{ $properties->type }}</span>
                            <span class="d-block d-flex align-items-center me-3">Luas Tanah : {{ $properties->LT }} m<sup>2</sup></span>
                            <span class="d-block d-flex align-items-center me-3">Luas Bangunan : {{ $properties->LB }} m<sup>2</sup></span>
                        </div>
                        <br>                            
                        <div>
                            <span class="city d-block mb-3"><b>Fasilitas</b></span>									
                            <div class="specs d-flex mb-4">
                                <span class="d-block d-flex align-items-center me-3">
                                    <span class="icon-bed me-2"></span>
                                    <span class="caption">Kamar Tidur : {{ $properties->bed }}</span>
                                </span>
                                <span class="d-block d-flex align-items-center me-3">
                                    <span class="icon-bath me-2"></span>
                                    <span class="caption">Kamar Mandi : {{ $properties->bathroom }}</span>
                                </span>
                            </div>
                        </div>
                        <div>
                            <span class="city d-block me-3"><b>Lokasi Terdekat</b></span>
                            <span class="d-block d-flex align-items-center me-3">Transpotasi : {{ $properties->transportasi }}</span>
                            <span class="d-block d-flex align-items-center me-3">Rumah Makan : {{ $properties->rumah_makan }}</span>
                            <span class="d-block d-flex align-items-center me-3">Rumah Sakit : {{ $properties->rumah_sakit }}</span>
                            <span class="d-block d-flex align-items-center me-3">Pendidikan : {{ $properties->pendidikan }}</span>
                            <span class="d-block d-flex align-items-center me-3">Lain Lain : {{ $properties->lain_lain }}</span>
                        </div>
                    <br>
                    <div>
                        <span class="city d-block me-3"><b>Ulasan Properti</b></span>
                        <div class="reviews">
                            <div class="review mb-3">
                                <span class="d-block d-flex align-items-center me-3">
                                    <b>Revan</b> - 12 Jun 2023
                                </span>
                                <span class="d-block d-flex align-items-center me-3">
                                    <p>Properti yang sangat bagus dan terawat dengan baik. Lokasinya strategis dan dekat dengan berbagai fasilitas umum.</p>
                                </span>
                                <span class="d-block d-flex align-items-center me-3">
                                    Rating: 5 / 5
                                </span>
                            </div>
                            <div class="review mb-3">
                                <span class="d-block d-flex align-items-center me-3">
                                    <b>Naufal</b> - 05 Mei 2023
                                </span>
                                <span class="d-block d-flex align-items-center me-3">
                                    <p>Tempat yang nyaman dengan lingkungan yang bersih. Harga yang ditawarkan juga sepadan dengan kualitas properti.</p>
                                </span>
                                <span class="d-block d-flex align-items-center me-3">
                                    Rating: 4 / 5
                                </span>
                            </div>
                            <div class="review mb-3">
                                <span class="d-block d-flex align-items-center me-3">
                                    <b>Shidiq</b> - 20 Apr 2023
                                </span>
                                <span class="d-block d-flex align-items-center me-3">
                                    <p>Saya sangat puas dengan properti ini. Pemilik sangat ramah dan responsif terhadap kebutuhan kami.</p>
                                </span>
                                <span class="d-block d-flex align-items-center me-3">
                                    Rating: 5 / 5
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="d-block agent-box p-5">
                        <div class="sinarmas-developer">
                            <img src="images/1000016117-removebg-preview.png" alt="PT. Palu Mitra Nusantara">
                            <h2>Palu Minta Nusantara</h2>
                            <p>Untuk melakukan pemesanan atau info lebih lanjut, bisa melalui formulir atau WhatsApp
                                dibawah ini.</p>
                            <div class="contact-info">
                                <button id="form-pemesanan" class="btn-form">Pemesanan</button>
                                <a href="https://wa.me/+62881022016006" class="whatsapp-link">WhatsApp</a>
                            </div>
                        </div>
                    </div>

                    <div id="pemesananModal" class="modal">
                        <div class="modal-content">
                            <span class="close">&times;</span>
                            <h2>Form Pemesanan</h2>
                            <form id="pemesananForm" action="" method="POST">
                                @csrf
                                <div class="form-group">
                                    <label for="name">Nama:</label>
                                    <input type="text" class="form-control" id="name" name="name" placeholder="Masukkan nama Anda" required>
                                </div>
                                <div class="form-group">
                                    <label for="namaProperti">Nama Properti:</label>
                                    <input type="text" class="form-control" id="namaProperti" value="{{ $properties->name }}" readonly>
                                </div>
                                <div class="form-group">
                                    <label for="tanggal">Tanggal Pemesanan:</label>
                                    <input type="datetime-local" class="form-control" id="tanggal" name="order_datetime" placeholder="Masukkan tanggal Pemesanan" required>
                                </div>
                                <div class="form-group">
                                    <label for="harga">Harga Properti:</label>
                                    <input type="text" class="form-control" id="harga" value="{{ $properties->price }}" readonly>
                                </div>
                                <div class="form-group">
                                    <label for="jenisPembayaran">Jenis Pembayaran:</label>
                                    <select class="form-control" id="jenisPembayaran" name="payment_method" required>
                                        <option value="" disabled selected hidden>Silakan pilih jenis pembayaran</option>
                                        <option value="cash">Cash</option>
                                        <option value="bank">Bank</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="penawaran">Penawaran:</label>
                                    <input type="text" class="form-control" id="penawaran" name="negotiation" placeholder="Rp.100.000.000" required>
                                </div>
                                <button type="submit" id="submit" class="btn btn-primary">Submit</button>
                            </form>
                            
                        </div>
                    </div>

                    <!-- Confirmation Modal -->
                    <div id="confirmationModal" class="modal">
                        <div class="modal-content">
                            <span class="close">&times;</span>
                            <div class="col-lg-4">
                                <div class="d-flex feature-h">
                                    <div class="feature-text">
                                        <div class="feature-text-pay">
                                            <h3 class="heading">Nama: <span id="namaConfirm"></span></h3>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex feature-h">
                                    <div class="feature-text">
                                        <div class="feature-text-pay">
                                            <h3 class="heading">Nama Properti: <span id="namaPropertiConfirm"></span>
                                            </h3>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex feature-h">
                                    <div class="feature-text">
                                        <div class="feature-text-pay">
                                            <h3 class="heading">Tanggal Pemesanan: <span
                                                    id="tanggalConfirm"></span></h3>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex feature-h">
                                    <div class="feature-text">
                                        <div class="feature-text-pay">
                                            <h3 class="heading">Harga Properti: Rp <span
                                                    id="hargaConfirm"></span></h3>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex feature-h">
                                    <div class="feature-text">
                                        <div class="feature-text-pay">
                                            <h3 class="heading">Jenis Pembayaran: <span
                                                    id="jenisPembayaranConfirm"></span></h3>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex feature-h">
                                    <div class="feature-text">
                                        <div class="feature-text-pay">
                                            <h3 class="heading">Penawaran: Rp <span id="penawaranConfirm"></span>
                                            </h3>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <button type="button" id="submitConfirm" class="btn btn-primary">Submit</button>
                        </div>
                    </div>
                </div>
                <!-- End of Confirmation Modal -->
            </div>
        </div>
    </div>
</div>

<footer class="section footer-section">
    <div class="container">
        <div class="row pt-5 mt-5 text-center">
            <div class="col-md-12">
                <div class="border-top pt-5">
                    <p>
                        Copyright &copy;
                        <script>
                            document.write(new Date().getFullYear());
                        </script> PT Palu Nusantara<i aria-hidden="true"></i>
                    </p>
                </div>
            </div>
        </div>
    </div>
</footer>

<script src="js/jquery.min.js"></script>
<script src="js/bootstrap.bundle.min.js"></script>
<script src="js/tiny-slider.js"></script>
<script src="js/aos.js"></script>
<script src="js/navbar.js"></script>
<script src="js/counter.js"></script>
<script src="js/custom.js"></script>

<script>
    // Open and close modals
    var pemesananModal = document.getElementById("pemesananModal");
    var confirmationModal = document.getElementById("confirmationModal");
    var formPemesanan = document.getElementById("form-pemesanan");
    var span = document.getElementsByClassName("close");

    formPemesanan.onclick = function () {
        pemesananModal.style.display = "block";
    };

    for (let i = 0; i < span.length; i++) {
        span[i].onclick = function () {
            pemesananModal.style.display = "none";
            confirmationModal.style.display = "none";
        };
    }

    window.onclick = function (event) {
        if (event.target == pemesananModal) {
            pemesananModal.style.display = "none";
        }
        if (event.target == confirmationModal) {
            confirmationModal.style.display = "none";
        }
    };

    // Form submission
    var pemesananForm = document.getElementById("pemesananForm");
    var submitConfirm = document.getElementById("submitConfirm");

    pemesananForm.addEventListener("submit", function (event) {
        event.preventDefault();

        // Fill confirmation modal with form data
        document.getElementById("namaConfirm").innerText = document.getElementById("name").value;
        document.getElementById("namaPropertiConfirm").innerText = document.getElementById("namaProperti").value;
        document.getElementById("tanggalConfirm").innerText = document.getElementById("tanggal").value;
        document.getElementById("hargaConfirm").innerText = document.getElementById("harga").value;
        document.getElementById("jenisPembayaranConfirm").innerText = document.getElementById("jenisPembayaran").value;
        document.getElementById("penawaranConfirm").innerText = document.getElementById("penawaran").value;

        // Show confirmation modal
        pemesananModal.style.display = "none";
        confirmationModal.style.display = "block";
    });

    submitConfirm.onclick = function () {
        alert("Pemesanan telah dikonfirmasi!");
        confirmationModal.style.display = "none";
    };
</script>
</body>

</html>
