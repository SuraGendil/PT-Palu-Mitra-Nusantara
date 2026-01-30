<!doctype html>
<html lang="en">

<head>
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
	<link rel="stylesheet" href="fonts/icomoon/style2.css">
	<link rel="stylesheet" href="fonts/flaticon/font/flaticon.css">

	<link rel="stylesheet" href="css/tiny-slider.css">
	<link rel="stylesheet" href="css/aos.css">
	<link rel="stylesheet" href="css/style.css">
	<link rel="stylesheet" href="css/style2.css">

	<link rel="stylesheet" href="resources/css/login.css">

	<title>Property &mdash; Palu Nusantara</title>
</head>

<div class="container" id="container">
	<div class="form-container sign-up-container">
		<form action="/auth/register" method="POST">
			@csrf
			<h1>Sign Up</h1>
			@if ($errors->any())
			<div class="alert alert-danger">
				<ul>
					@foreach ($errors->all() as $error)
					<li>{{ $error }}</li>
					@endforeach
				</ul>
			</div>
			@endif

			<input type="text" name="name" id="name" placeholder="Nama" required value="{{ old('name') }}" />
			<input type="text" name="username" id="username" placeholder="Username" required value="{{ old('username') }}" />
			<input type="email" name="email" id="email" placeholder="name@example.com" required value="{{ old('email') }}" />
			<input type="password" name="password" id="password" placeholder="Password" required />
			<input type="tel" name="phone_number" id="phone_number" placeholder="Nomor Telepon" required value="{{ old('phone_number') }}" />
			<button type="submit">Sign Up</button>
		</form>
	</div>


	<div class=" form-container sign-in-container">
		<form action="/auth/login" method="POST">

			@if (session('success'))
			<div class="alert alert-success">
				{{ session('success') }}
			</div>
			@endif

			<h1>Sign in</h1>
			@csrf
			<input type="email" name="email" id="email" placeholder="name@example.com" autofocus required/>
			<input type="password" name="password" id="password" placeholder="Password" required />
			<a href="#">Lupa password?</a>
			<button>Sign In</button>
		</form>
	</div>
	<div class="overlay-container">
		<div class="overlay">
			<div class="overlay-panel overlay-left">
				<h1>Selamat Datang Kembali!</h1>
				<p>Untuk tetap terhubung dengan kami, silakan login dengan informasi pribadi Anda</p>
				<button class="ghost" id="signIn">Sign In</button>
			</div>
			<div class="overlay-panel overlay-right">
				<h1>Hello, Friend!</h1>
				<p>Silahkan buat akun untuk bisa menggunakan layanan kami</p>
				<button class="ghost" id="signUp">Sign Up</button>
			</div>
		</div>
	</div>
</div>

<!-- Preloader -->
<div id="overlayer"></div>
<div class="loader">
	<div class="spinner-border" role="status">
		<span class="visually-hidden">Loading...</span>
	</div>
</div>


<script src="js/bootstrap.bundle.min.js"></script>
<script src="js/tiny-slider.js"></script>
<script src="js/aos.js"></script>
<script src="js/navbar.js"></script>
<script src="js/counter.js"></script>
<script src="js/custom.js"></script>
</body>

</html>

<script>
	const signUpButton = document.getElementById('signUp');
	const signInButton = document.getElementById('signIn');
	const container = document.getElementById('container');

	signUpButton.addEventListener('click', () => {
		container.classList.add("right-panel-active");
	});

	signInButton.addEventListener('click', () => {
		container.classList.remove("right-panel-active");
	});

	@if($errors->any())
		container.classList.add("right-panel-active");
	@endif
</script>