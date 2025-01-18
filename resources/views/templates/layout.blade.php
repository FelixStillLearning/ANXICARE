@if (Auth()->user()->role == 'admin')
<!DOCTYPE html>
<html>
<head>
	<!-- Basic Page Info -->
	<meta charset="utf-8">
	<title>ANXICARE</title>

	<!-- Site favicon -->
	<link rel="icon" href="{{ asset('9801253190.png') }}" type="image/png">


	<!-- Mobile Specific Metas -->
	<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

	<!-- Google Font -->
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
	<!-- CSS -->
	<link rel="stylesheet" type="text/css" href="../../vendors/styles/core.css">
	<link rel="stylesheet" type="text/css" href="../../vendors/styles/icon-font.min.css">
	<link rel="stylesheet" type="text/css" href="../../src/plugins/datatables/css/dataTables.bootstrap4.min.css">
	<link rel="stylesheet" type="text/css" href="../../src/plugins/datatables/css/responsive.bootstrap4.min.css">
	<link rel="stylesheet" type="text/css" href="../../vendors/styles/style.css">

	<!-- Global site tag (gtag.js) - Google Analytics -->
	<script async src="https://www.googletagmanager.com/gtag/js?id=UA-119386393-1"></script>
	<script>
		window.dataLayer = window.dataLayer || [];
		function gtag(){dataLayer.push(arguments);}
		gtag('js', new Date());

		gtag('config', 'UA-119386393-1');
	</script>
</head>
<body>
	<div class="pre-loader">
		<div class="pre-loader-box">
			<div class="loader-logo"><img src="{{ asset('logo.jpg') }}" alt=""></div>
			<div class='loader-progress' id="progress_div">
				<div class='bar' id='bar1'></div>
			</div>
			<div class='percent' id='percent1'>0%</div>
			<div class="loading-text">
				Loading...
			</div>
		</div>
	</div>

	<div class="header">
		<div class="header-left">
			<div class="menu-icon dw dw-menu"></div>
		</div>
		<div class="header-right">
			<div class="dashboard-setting user-notification">
				<div class="dropdown">
					<a class="dropdown-toggle no-arrow" href="javascript:;" data-toggle="right-sidebar">
						<i class="dw dw-settings2"></i>
					</a>
				</div>
			</div>
			<div class="user-notification">
				<div class="dropdown">
					<a class="dropdown-toggle no-arrow" href="#" role="button" data-toggle="dropdown">
						<i class="icon-copy dw dw-notification"></i>
						<span class="badge notification-active"></span>
					</a>
					<div class="dropdown-menu dropdown-menu-right">
						<div class="notification-list mx-h-350 customscroll">
							<ul>
								<li>
									<a href="#">
										<img src="../../vendors/images/img.jpg" alt="">
										<h3>John Doe</h3>
										<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed...</p>
									</a>
								</li>
								<li>
									<a href="#">
										<img src="../../vendors/images/photo1.jpg" alt="">
										<h3>Lea R. Frith</h3>
										<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed...</p>
									</a>
								</li>
								<li>
									<a href="#">
										<img src="../../vendors/images/photo2.jpg" alt="">
										<h3>Erik L. Richards</h3>
										<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed...</p>
									</a>
								</li>
								<li>
									<a href="#">
										<img src="../../vendors/images/photo3.jpg" alt="">
										<h3>John Doe</h3>
										<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed...</p>
									</a>
								</li>
								<li>
									<a href="#">
										<img src="../../vendors/images/photo4.jpg" alt="">
										<h3>Renee I. Hansen</h3>
										<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed...</p>
									</a>
								</li>
								<li>
									<a href="#">
										<img src="../../vendors/images/img.jpg" alt="">
										<h3>Vicki M. Coleman</h3>
										<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed...</p>
									</a>
								</li>
							</ul>
						</div>
					</div>
				</div>
			</div>
			<div class="user-info-dropdown">
				<div class="dropdown">
					<a class="dropdown-toggle" href="#" role="button" data-toggle="dropdown">
						<span class="user-icon">
							<img src="../../vendors/images/photo1.jpg" alt="">
						</span>
						<span class="user-name">{{ auth()->user()->name }}</span>
					</a>
					<div class="dropdown-menu dropdown-menu-right dropdown-menu-icon-list">
						<a class="dropdown-item" href="profile.html"><i class="dw dw-user1"></i> Profile</a>
						<a class="dropdown-item" href="profile.html"><i class="dw dw-settings2"></i> Setting</a>
						<a class="dropdown-item" href="faq.html"><i class="dw dw-help"></i> Help</a>
						<a href="{{ route('logout') }}" class="dropdown-item" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <i class="dw dw-logout"></i> Logout
                        </a>
					</div>

                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                        @csrf
                    </form>
				</div>
			</div>
		</div>
	</div>

	<div class="right-sidebar">
		<div class="sidebar-title">
			<h3 class="weight-600 font-16 text-blue">
				Layout Settings
				<span class="btn-block font-weight-400 font-12">User Interface Settings</span>
			</h3>
			<div class="close-sidebar" data-toggle="right-sidebar-close">
				<i class="icon-copy ion-close-round"></i>
			</div>
		</div>
		<div class="right-sidebar-body customscroll">
			<div class="right-sidebar-body-content">
				<h4 class="weight-600 font-18 pb-10">Header Background</h4>
				<div class="sidebar-btn-group pb-30 mb-10">
					<a href="javascript:void(0);" class="btn btn-outline-primary header-white active">White</a>
					<a href="javascript:void(0);" class="btn btn-outline-primary header-dark">Dark</a>
				</div>

				<h4 class="weight-600 font-18 pb-10">Sidebar Background</h4>
				<<div class="sidebar-btn-group pb-30 mb-10">
                    <a href="javascript:void(0);" class="btn btn-outline-primary sidebar-light active">White</a>
                    <a href="javascript:void(0);" class="btn btn-outline-primary sidebar-dark">Dark</a>
                </div>

				<h4 class="weight-600 font-18 pb-10">Menu Dropdown Icon</h4>
				<div class="sidebar-radio-group pb-10 mb-10">
					<div class="custom-control custom-radio custom-control-inline">
						<input type="radio" id="sidebaricon-1" name="menu-dropdown-icon" class="custom-control-input" value="icon-style-1" checked="">
						<label class="custom-control-label" for="sidebaricon-1"><i class="fa fa-angle-down"></i></label>
					</div>
					<div class="custom-control custom-radio custom-control-inline">
						<input type="radio" id="sidebaricon-2" name="menu-dropdown-icon" class="custom-control-input" value="icon-style-2">
						<label class="custom-control-label" for="sidebaricon-2"><i class="ion-plus-round"></i></label>
					</div>
					<div class="custom-control custom-radio custom-control-inline">
						<input type="radio" id="sidebaricon-3" name="menu-dropdown-icon" class="custom-control-input" value="icon-style-3">
						<label class="custom-control-label" for="sidebaricon-3"><i class="fa fa-angle-double-right"></i></label>
					</div>
				</div>

				<h4 class="weight-600 font-18 pb-10">Menu List Icon</h4>
				<div class="sidebar-radio-group pb-30 mb-10">
					<div class="custom-control custom-radio custom-control-inline">
						<input type="radio" id="sidebariconlist-1" name="menu-list-icon" class="custom-control-input" value="icon-list-style-1" checked="">
						<label class="custom-control-label" for="sidebariconlist-1"><i class="ion-minus-round"></i></label>
					</div>
					<div class="custom-control custom-radio custom-control-inline">
						<input type="radio" id="sidebariconlist-2" name="menu-list-icon" class="custom-control-input" value="icon-list-style-2">
						<label class="custom-control-label" for="sidebariconlist-2"><i class="fa fa-circle-o" aria-hidden="true"></i></label>
					</div>
					<div class="custom-control custom-radio custom-control-inline">
						<input type="radio" id="sidebariconlist-3" name="menu-list-icon" class="custom-control-input" value="icon-list-style-3">
						<label class="custom-control-label" for="sidebariconlist-3"><i class="dw dw-check"></i></label>
					</div>
					<div class="custom-control custom-radio custom-control-inline">
						<input type="radio" id="sidebariconlist-4" name="menu-list-icon" class="custom-control-input" value="icon-list-style-4" checked="">
						<label class="custom-control-label" for="sidebariconlist-4"><i class="icon-copy dw dw-next-2"></i></label>
					</div>
					<div class="custom-control custom-radio custom-control-inline">
						<input type="radio" id="sidebariconlist-5" name="menu-list-icon" class="custom-control-input" value="icon-list-style-5">
						<label class="custom-control-label" for="sidebariconlist-5"><i class="dw dw-fast-forward-1"></i></label>
					</div>
					<div class="custom-control custom-radio custom-control-inline">
						<input type="radio" id="sidebariconlist-6" name="menu-list-icon" class="custom-control-input" value="icon-list-style-6">
						<label class="custom-control-label" for="sidebariconlist-6"><i class="dw dw-next"></i></label>
					</div>
				</div>

				<div class="reset-options pt-30 text-center">
					<button class="btn btn-danger" id="reset-settings">Reset Settings</button>
				</div>
			</div>
		</div>
	</div>

	<div class="left-side-bar">
		<div class="brand-logo">
			<a href="index.html">
				<img src="{{ asset('9801253190.png') }}" alt="" class="dark-logo">
				<img src="{{ asset('9801253190.png') }}" alt="" class="light-logo">
			</a>
			<div class="close-sidebar" data-toggle="left-sidebar-close">
				<i class="ion-close-round"></i>
			</div>
		</div>
		<div class="menu-block customscroll">
			<div class="sidebar-menu">
				<ul id="accordion-menu">
                <li class="dropdown">
                    <a href="{{ route('admin.dashboard') }}" class="dropdown-toggle no-arrow">
                        <span class="micon dw dw-house-1"></span><span class="mtext">Home</span>
                    </a>
                </li>
                <li class="dropdown">
                    <a href="{{ route('admin.users.index') }}" class="dropdown-toggle no-arrow">
                        <span class="micon dw dw-user"></span><span class="mtext">Pengguna</span>
                    </a>
                </li>
                <li class="dropdown">
                    <a href="{{ route('admin.pasiens.index') }}" class="dropdown-toggle no-arrow">
                        <span class="micon dw dw-heart"></span><span class="mtext">Pasien</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.psikologs.index') }}" class="dropdown-toggle no-arrow">
                        <span class="micon dw dw-stethoscope"></span><span class="mtext">Psikolog</span>
                    </a>
                </li>
                <li class="dropdown">
                    <a href="{{ route('admin.konsultasis.index') }}" class="dropdown-toggle no-arrow">
                        <span class="micon dw dw-chat-3"></span><span class="mtext">Konsultasi</span>
                    </a>
                </li>
                <li class="dropdown">
                    <a href="{{ route('admin.ratings.index') }}" class="dropdown-toggle no-arrow">
                        <span class="micon dw dw-star"></span><span class="mtext">Rating</span>
                    </a>
                </li>
                <li class="dropdown">
                    <a href="{{ route('admin.jadwal_psikologs.index') }}" class="dropdown-toggle no-arrow">
                        <span class="micon dw dw-calendar-1"></span><span class="mtext">Jadwal Konsultasi</span>
                    </a>
                </li>
                <li class="dropdown">
                    <a href="{{ route('admin.payments.index') }}" class="dropdown-toggle no-arrow">
                        <span class="micon dw dw-money"></span><span class="mtext">Payments</span>
                    </a>
					</li>
				</ul>
			</div>
		</div>
	</div>
	<div class="mobile-menu-overlay"></div>
@yield('container')
@include('templates.footer')
@elseif(auth()->user()->role == 'pasien')
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Anxicare - Mental Health Consultation</title>
    <link rel="icon" href="{{ asset('9801253190.png') }}" type="image/png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
        /* Base Styles */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Arial', sans-serif;
}

body {
    background-color: #e6f4f1;
}

/* Navigation */
nav {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1rem 5%;
    background-color: white;
    position: relative;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    z-index: 1000;
}

.logo {
    height: 40px;
    color: #14b8a6;
    font-size: 1.5rem;
    font-weight: bold;
    z-index: 1000;
}

.logo img {
    height: 100%;
}

.nav-links {
    display: flex;
    gap: 2rem;
    align-items: center;
}

.nav-links a {
    color: #08A4A6;
    text-decoration: none;
    transition: color 0.3s ease;
    padding: 0.5rem 1rem;
    border-radius: 4px;
}

.nav-links a.active {
    color: #44D6D6;
    font-weight: bold;
}

.nav-links a:hover {
    color: #44D6D6;
}

.profile-pic {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    object-fit: cover;
}

/* Hero Section */
.hero {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 4rem 5%;
    gap: 2rem;
    background-color: white;
}

.hero-content {
    max-width: 600px;
}

.hero h1 {
    font-size: 2.5rem;
    margin-bottom: 1.5rem;
    line-height: 1.2;
    color: #006666;
}

.highlight {
    color: #14b8a6;
}

.hero p {
    color: #4b5563;
    margin-bottom: 2rem;
    line-height: 1.6;
}

.hero-image {
    width: 50%;
    max-width: 500px;
}

/* Buttons */
.cta-button {
    background-color: #14b8a6;
    color: white;
    padding: 0.75rem 2rem;
    border-radius: 0.5rem;
    border: none;
    cursor: pointer;
    font-size: 1rem;
    transition: background-color 0.3s;
}

.cta-button:hover {
    background-color: #0d9488;
}

/* Features Section */
.features {
    background-color: #f0f9ff;
    padding: 4rem 5%;
}

.features-intro {
    max-width: 600px;
    margin-bottom: 3rem;
}

.features-intro h2 {
    color: #0f766e;
    font-size: 2rem;
    margin-bottom: 1rem;
}

.features-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 2rem;
}

.feature-card {
    background: white;
    padding: 1.5rem;
    border-radius: 0.5rem;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s ease;
}

.feature-card:hover {
    transform: translateY(-5px);
}

/* Psychologist Selection Page */
.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 2rem;
}

.container h1 {
    text-align: center;
    color: #006666;
    font-size: 2.5rem;
    margin: 2rem 0 3rem;
}

/* Carousel */
.carousel {
    position: relative;
    overflow: hidden;
    margin: 0 auto;
}

.carousel-container {
    display: flex;
    transition: transform 0.5s ease;
    gap: 2rem;
}

.card {
    min-width: calc(33.333% - 1.34rem);
    background: white;
    border-radius: 15px;
    padding: 1.5rem;
    text-align: center;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
}

.card img {
    width: 200px;
    height: 200px;
    border-radius: 50%;
    margin: 0 auto 1rem;
    object-fit: cover;
}

main {
            padding: 2rem 5%;
        }

.header {
            padding-top: 75px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

.header h1{
    color: #006D77;
    font-size: 2rem;
}

.tambah-btn {
            background: #50B5BF;
            color: white;
            padding: 0.5rem 1.5rem;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

.card h2 {
    color: #006666;
    margin-bottom: 0.5rem;
    font-size: 1.2rem;
}

.card p {
    color: #444;
    margin-bottom: 1.5rem;
    font-size: 0.9rem;
    line-height: 1.4;
}

.card button {
    background-color: #44D6D6;
    color: white;
    border: none;
    padding: 0.8rem 2rem;
    border-radius: 25px;
    cursor: pointer;
    transition: background-color 0.3s ease;
    width: 100%;
}

.card button:hover {
    background-color: #08A4A6;
}

/* Dots Navigation */
.dots {
    display: flex;
    justify-content: center;
    margin-top: 2rem;
    gap: 0.5rem;
}

.dot {
    width: 10px;
    height: 10px;
    border-radius: 50%;
    background-color: #ccc;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

.dot.active {
    background-color: #44D6D6;
}

.carousel-nav {
            position: absolute;
            top: 50%;
            width: 100%;
            display: flex;
            justify-content: space-between;
            transform: translateY(-50%);
        }

        .carousel-nav button {
            background-color: #ffff;
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 5px;
            cursor: pointer;
        }

        .carousel-nav button:hover {
            background-color: #e2f6f6;
        }

/* Mobile Menu */
.hamburger {
    display: none;
    flex-direction: column;
    cursor: pointer;
    z-index: 1000;
}

.hamburger span {
    width: 25px;
    height: 3px;
    background: #08A4A6;
    margin: 2px 0;
    transition: all 0.3s ease;
}

.overlay {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.5);
    z-index: 100;
}

.journal-editor {
            background: white;
            padding: 20px;
            border-radius: var(--border-radius);
            border: 1px solid #ddd;
        }

        .editor-header {
            margin-bottom: 15px;
        }

        .toolbar {
            display: flex;
            gap: 10px;
            margin: 10px 0;
            align-items: center;
        }

        .toolbar select, .toolbar button {
            padding: 5px 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            background: white;
        }

        .editor-content {
            border: 1px solid #ddd;
            border-radius: var(--border-radius);
            min-height: 200px;
            padding: 10px;
        }

        .containerJ {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 20px;
            max-width: 1200px;
            margin: 20px auto;
        }

.mood-section {
            background: white;
            padding: 20px;
            border-radius: var(--border-radius);
            border: 1px solid #ddd;
        }

        .mood-title {
            font-size: 18px;
            margin-bottom: 15px;
        }

        .mood-input {
            width: 100%;
            padding: 8px;
            margin-bottom: 20px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        .mood-illustration {
            text-align: center;
            margin: 20px 0;
        }

        .mood-illustration img {
            width: 550px;
            height: auto;
        }

        .mood-description {
            text-align: center;
            color: #666;
            margin: 15px 0;
        }

        .save-button {
            width: 100%;
            padding: 10px;
            background-color: #14b8a6;
            color: #ffffff;
            border: none;
            border-radius: var(--border-radius);
            cursor: pointer;
        }

        .save-button:hover {
            opacity: 0.9;
        }

.overlay.active {
    display: block;
}

.breadcrumb {
    background-color: transparent;
    padding: 0.75rem 0;
}

.timeline .fas {
    font-size: 1.2rem;
}

.fw-medium {
    font-weight: 500;
}

.card {
    transition: transform 0.2s ease;
}

.card:hover {
    transform: translateY(-2px);
}

.specialization-badge {
    background-color: #e6f4f1;
    color: #14b8a6;
    padding: 0.5rem 1rem;
    border-radius: 20px;
    display: inline-block;
    margin: 0.25rem;
}

.rounded-4 {
    border-radius: 1rem;
}

.btn-primary:hover {
    background-color: #0d9488 !important;
}

.card {
    transition: transform 0.2s ease;
}

.card:hover {
    transform: translateY(-2px);
}

@media (max-width: 768px) {
    .col-lg-8 {
        margin-top: 2rem;
    }
}

/* Responsive Design */
@media (max-width: 1024px) {
    .card {
        min-width: calc(50% - 1rem);
    }
}

@media (max-width: 968px) {
    .hero {
        flex-direction: column;
        text-align: center;
        padding: 2rem 5%;
    }

    .hero-content {
        max-width: 100%;
    }

    .hero h1 {
        font-size: 2rem;
    }

    .hero-image {
        width: 100%;
        max-width: 400px;
        order: -1;
    }

    .features-grid {
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    }
}

@media (max-width: 768px) {
    .hamburger {
        display: flex;
    }

    .nav-links {
        position: fixed;
        top: 0;
        right: -100%;
        height: 100vh;
        width: 100%;
        max-width: 300px;
        background: white;
        flex-direction: column;
        padding: 5rem 2rem;
        transition: 0.3s ease-in-out;
        box-shadow: -2px 0 5px rgba(0,0,0,0.1);
    }

    .nav-links.active {
        right: 0;
    }

    .nav-links a {
        padding: 1rem;
        width: 100%;
        text-align: center;
    }

    .card {
        min-width: 100%;
    }

    

    .container h1 {
        font-size: 2rem;
        margin: 1.5rem 0 2rem;
    }

    .container {
        padding: 1rem;
    }

    .features-intro {
        text-align: center;
    }

    .hamburger.active span:nth-child(1) {
        transform: rotate(45deg) translate(5px, 5px);
    }

    .hamburger.active span:nth-child(2) {
        opacity: 0;
    }

    .hamburger.active span:nth-child(3) {
        transform: rotate(-45deg) translate(5px, -5px);
    }
}

@media (max-width: 480px) {
    .hero h1 {
        font-size: 1.75rem;
    }

    .features-grid {
        grid-template-columns: 1fr;
    }

    .feature-card {
        text-align: center;
    }
}
    </style>
</head>
<body>
    <div class="overlay"></div>
    <nav>
        <div class="logo"><img src="{{ asset('9801253190.png') }}" alt=""></div>
        <div class="hamburger">
            <span></span>
            <span></span>
            <span></span>
        </div>
        <div class="nav-links">
            <a href="/dashboard" class="active">Beranda</a>
            <a href="/konsul">Konsultasi</a>
            <a href="/jurnal">Jurnal</a>
            <a href="/tentang">Tentang</a>
            <img src="{{ asset('img/porfil.png'.Auth::user()->pasien->foto) }}" width="50px" alt="User Profile" style="border-radius: 50%;">

            <form method="POST" action="{{ route('logout') }}" class="d-inline-block">
                @csrf
                <button type="submit" class="btn btn-danger">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </form>
        </div>
    </nav>

@yield('content')
@include('templates.footer')
@elseif(auth()->user()->role == 'psikolog')
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Anxicare - Mental Health Consultation</title>
    <link rel="icon" href="{{ asset('9801253190.png') }}" type="image/png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
        /* Base Styles */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Arial', sans-serif;
}

body {
    background-color: #e6f4f1;
}

/* Navigation */
nav {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1rem 5%;
    background-color: white;
    position: relative;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    z-index: 1000;
}

.logo {
    height: 40px;
    color: #14b8a6;
    font-size: 1.5rem;
    font-weight: bold;
    z-index: 1000;
}

.logo img {
    height: 100%;
}

.nav-links {
    display: flex;
    gap: 2rem;
    align-items: center;
}

.nav-links a {
    color: #08A4A6;
    text-decoration: none;
    transition: color 0.3s ease;
    padding: 0.5rem 1rem;
    border-radius: 4px;
}

.nav-links a.active {
    color: #44D6D6;
    font-weight: bold;
}

.nav-links a:hover {
    color: #44D6D6;
}

.profile-pic {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    object-fit: cover;
}

/* Hero Section */
.hero {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 4rem 5%;
    gap: 2rem;
    background-color: white;
}

.hero-content {
    max-width: 600px;
}

.hero h1 {
    font-size: 2.5rem;
    margin-bottom: 1.5rem;
    line-height: 1.2;
    color: #006666;
}

.highlight {
    color: #14b8a6;
}

.hero p {
    color: #4b5563;
    margin-bottom: 2rem;
    line-height: 1.6;
}

.hero-image {
    width: 50%;
    max-width: 500px;
}

/* Buttons */
.cta-button {
    background-color: #14b8a6;
    color: white;
    padding: 0.75rem 2rem;
    border-radius: 0.5rem;
    border: none;
    cursor: pointer;
    font-size: 1rem;
    transition: background-color 0.3s;
}

.cta-button:hover {
    background-color: #0d9488;
}

/* Features Section */
.features {
    background-color: #f0f9ff;
    padding: 4rem 5%;
}

.features-intro {
    max-width: 600px;
    margin-bottom: 3rem;
}

.features-intro h2 {
    color: #0f766e;
    font-size: 2rem;
    margin-bottom: 1rem;
}

.features-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 2rem;
}

.feature-card {
    background: white;
    padding: 1.5rem;
    border-radius: 0.5rem;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s ease;
}

.feature-card:hover {
    transform: translateY(-5px);
}

/* Psychologist Selection Page */
.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 2rem;
}

.container h1 {
    text-align: center;
    color: #006666;
    font-size: 2.5rem;
    margin: 2rem 0 3rem;
}

/* Carousel */
.carousel {
    position: relative;
    overflow: hidden;
    margin: 0 auto;
}

.carousel-container {
    display: flex;
    transition: transform 0.5s ease;
    gap: 2rem;
}

.card {
    min-width: calc(33.333% - 1.34rem);
    background: white;
    border-radius: 15px;
    padding: 1.5rem;
    text-align: center;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
}

.card img {
    width: 200px;
    height: 200px;
    border-radius: 50%;
    margin: 0 auto 1rem;
    object-fit: cover;
}

main {
            padding: 2rem 5%;
        }

.header {
            padding-top: 75px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

.header h1{
    color: #006D77;
    font-size: 2rem;
}

.tambah-btn {
            background: #50B5BF;
            color: white;
            padding: 0.5rem 1.5rem;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

.card h2 {
    color: #006666;
    margin-bottom: 0.5rem;
    font-size: 1.2rem;
}

.card p {
    color: #444;
    margin-bottom: 1.5rem;
    font-size: 0.9rem;
    line-height: 1.4;
}

.card button {
    background-color: #44D6D6;
    color: white;
    border: none;
    padding: 0.8rem 2rem;
    border-radius: 25px;
    cursor: pointer;
    transition: background-color 0.3s ease;
    width: 100%;
}

.card button:hover {
    background-color: #08A4A6;
}

/* Dots Navigation */
.dots {
    display: flex;
    justify-content: center;
    margin-top: 2rem;
    gap: 0.5rem;
}

.dot {
    width: 10px;
    height: 10px;
    border-radius: 50%;
    background-color: #ccc;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

.dot.active {
    background-color: #44D6D6;
}

.carousel-nav {
            position: absolute;
            top: 50%;
            width: 100%;
            display: flex;
            justify-content: space-between;
            transform: translateY(-50%);
        }

        .carousel-nav button {
            background-color: #ffff;
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 5px;
            cursor: pointer;
        }

        .carousel-nav button:hover {
            background-color: #e2f6f6;
        }

/* Mobile Menu */
.hamburger {
    display: none;
    flex-direction: column;
    cursor: pointer;
    z-index: 1000;
}

.hamburger span {
    width: 25px;
    height: 3px;
    background: #08A4A6;
    margin: 2px 0;
    transition: all 0.3s ease;
}

.overlay {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.5);
    z-index: 100;
}

.journal-editor {
            background: white;
            padding: 20px;
            border-radius: var(--border-radius);
            border: 1px solid #ddd;
        }

        .editor-header {
            margin-bottom: 15px;
        }

        .toolbar {
            display: flex;
            gap: 10px;
            margin: 10px 0;
            align-items: center;
        }

        .toolbar select, .toolbar button {
            padding: 5px 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            background: white;
        }

        .editor-content {
            border: 1px solid #ddd;
            border-radius: var(--border-radius);
            min-height: 200px;
            padding: 10px;
        }

        .containerJ {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 20px;
            max-width: 1200px;
            margin: 20px auto;
        }

.mood-section {
            background: white;
            padding: 20px;
            border-radius: var(--border-radius);
            border: 1px solid #ddd;
        }

        .mood-title {
            font-size: 18px;
            margin-bottom: 15px;
        }

        .mood-input {
            width: 100%;
            padding: 8px;
            margin-bottom: 20px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        .mood-illustration {
            text-align: center;
            margin: 20px 0;
        }

        .mood-illustration img {
            width: 550px;
            height: auto;
        }

        .mood-description {
            text-align: center;
            color: #666;
            margin: 15px 0;
        }

        .save-button {
            width: 100%;
            padding: 10px;
            background-color: #14b8a6;
            color: #ffffff;
            border: none;
            border-radius: var(--border-radius);
            cursor: pointer;
        }

        .save-button:hover {
            opacity: 0.9;
        }

.overlay.active {
    display: block;
}

.breadcrumb {
    background-color: transparent;
    padding: 0.75rem 0;
}

.timeline .fas {
    font-size: 1.2rem;
}

.fw-medium {
    font-weight: 500;
}

.card {
    transition: transform 0.2s ease;
}

.card:hover {
    transform: translateY(-2px);
}

.specialization-badge {
    background-color: #e6f4f1;
    color: #14b8a6;
    padding: 0.5rem 1rem;
    border-radius: 20px;
    display: inline-block;
    margin: 0.25rem;
}

.rounded-4 {
    border-radius: 1rem;
}

.btn-primary:hover {
    background-color: #0d9488 !important;
}

.card {
    transition: transform 0.2s ease;
}

.card:hover {
    transform: translateY(-2px);
}

@media (max-width: 768px) {
    .col-lg-8 {
        margin-top: 2rem;
    }
}

/* Responsive Design */
@media (max-width: 1024px) {
    .card {
        min-width: calc(50% - 1rem);
    }
}

@media (max-width: 968px) {
    .hero {
        flex-direction: column;
        text-align: center;
        padding: 2rem 5%;
    }

    .hero-content {
        max-width: 100%;
    }

    .hero h1 {
        font-size: 2rem;
    }

    .hero-image {
        width: 100%;
        max-width: 400px;
        order: -1;
    }

    .features-grid {
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    }
}

@media (max-width: 768px) {
    .hamburger {
        display: flex;
    }

    .nav-links {
        position: fixed;
        top: 0;
        right: -100%;
        height: 100vh;
        width: 100%;
        max-width: 300px;
        background: white;
        flex-direction: column;
        padding: 5rem 2rem;
        transition: 0.3s ease-in-out;
        box-shadow: -2px 0 5px rgba(0,0,0,0.1);
    }

    .nav-links.active {
        right: 0;
    }

    .nav-links a {
        padding: 1rem;
        width: 100%;
        text-align: center;
    }

    .card {
        min-width: 100%;
    }

    

    .container h1 {
        font-size: 2rem;
        margin: 1.5rem 0 2rem;
    }

    .container {
        padding: 1rem;
    }

    .features-intro {
        text-align: center;
    }

    .hamburger.active span:nth-child(1) {
        transform: rotate(45deg) translate(5px, 5px);
    }

    .hamburger.active span:nth-child(2) {
        opacity: 0;
    }

    .hamburger.active span:nth-child(3) {
        transform: rotate(-45deg) translate(5px, -5px);
    }
}

@media (max-width: 480px) {
    .hero h1 {
        font-size: 1.75rem;
    }

    .features-grid {
        grid-template-columns: 1fr;
    }

    .feature-card {
        text-align: center;
    }
}
    </style>
</head>
<body>
    <div class="overlay"></div>
    <nav>
        <div class="logo"><img src="{{ asset('9801253190.png') }}" alt=""></div>
        <div class="hamburger">
            <span></span>
            <span></span>
            <span></span>
        </div>
        <div class="nav-links">
            <a href="/dashboard" class="active">Beranda</a>
            <a href="/konsul">Konsultasi</a>
            <a href="/jurnal">Jurnal</a>
            <a href="/tentang">Tentang</a>

            <form method="POST" action="{{ route('logout') }}" class="d-inline-block">
                @csrf
                <button type="submit" class="btn btn-danger">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </form>
        </div>
    </nav>

@yield('content')
@endif