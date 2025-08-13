<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<link rel="icon" type="image/png" href="<?= base_url(); ?>assets/img/logo-stask.png">
	<title>
		Input Data Keberangkatan Kapal
	</title>
	<!--     Fonts and icons     -->
	<link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet" />
	<!-- Font Awesome Icons -->
	<link href="<?= base_url(); ?>assets/fontawesome/css/all.css" rel="stylesheet" />
	<script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
	<!-- CSS Files -->
	<link id="pagestyle" href="<?= base_url(); ?>assets/css/soft-ui-dashboard.css" rel="stylesheet" />
	<link href="<?= base_url(); ?>assets/css/style.css" rel="stylesheet">
</head>

<body class="g-sidenav-show">
	<!--Navbar Left-->
	<aside class="sidenav navbar navbar-vertical navbar-expand-xs border-0 border-radius-xl my-3 fixed-start ms-3" id="sidenav-main">
		<div class="sidenav-header">
			<i class="fas fa-times p-3 cursor-pointer text-secondary opacity-5 position-absolute end-0 top-0 d-none d-xl-none" aria-hidden="true" id="iconSidenav"></i>
			<a class="navbar-brand m-0" href="">
				<img src="<?= base_url(); ?>assets/img/logo-stask.png" class="navbar-brand-img h-100" alt="main_logo">
				<span class="ms-1 font-weight-bold text-dark">Syahbandar Task</span>
			</a>
		</div>
		<hr class="horizontal dark mt-0">
		<div class="collapse navbar-collapse  w-auto  max-height-vh-100 h-100" id="sidenav-collapse-main">
			<ul class="navbar-nav">
				<li class="nav-item">
					<a class="nav-link" href="<?= base_url(); ?>home">
						<div class="icon icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
							<i class="fas fa-home" style="color:#457B9D"></i>
						</div>
						<span class="nav-link-text ms-1">Dashboard</span>
					</a>
				</li>
				<li class="nav-item mt-3">
					<h6 class="ps-4 ms-2 text-uppercase text-xs font-weight-bolder opacity-6">Pendataan Kapal</h6>
				</li>
				<li class="nav-item">
					<a class="nav-link" href="<?= base_url(); ?>kedatangan">
						<div class="icon icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
							<i class="fas fa-anchor" style="color:#457B9D"></i>
						</div>
						<span class="nav-link-text ms-1">Kedatangan</span>
					</a>
				</li>
				<li class="nav-item">
					<a class="nav-link active" href="<?= base_url(); ?>keberangkatan">
						<div class="icon icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
							<i class="fas fa-flag" style="color:#fff"></i>
						</div>
						<span class="nav-link-text ms-1">Keberangkatan</span>
					</a>
				</li>
				<li class="nav-item mt-3">
					<h6 class="ps-4 ms-2 text-uppercase text-xs font-weight-bolder opacity-6">Data Tersimpan</h6>
				</li>
				<li class="nav-item">
					<a class="nav-link  " href="<?= base_url(); ?>user/datakapal_user">
						<div class="icon icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
							<i class="fas fa-ship " style="color:#457B9D"></i>
						</div>
						<span class="nav-link-text ms-1">Data Kapal</span>
					</a>
				</li>
				<li class="nav-item">
					<div class="nav-link navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navbardata" aria-controls="navbardata" aria-expanded="false" aria-label="Toggle navigation">
						<div class="icon icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
							<i class="fas fa-folder" style="color:#457B9D"></i>
						</div>
						<span class="nav-link-text ms-1">Data Lapangan</span>
					</div>
					<div class="collapse ms-5" id="navbardata">
						<a class="nav-link" href="<?= base_url(); ?>dataout">
							<div class="icon icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
								<i class="fas fa-arrow-alt-circle-up" style="color:#457B9D"></i>
							</div>
							<span class="nav-link-text ms-1">Keberangkatan</span>
						</a>
						<a class="nav-link" href="<?= base_url(); ?>datain">
							<div class="icon icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
								<i class="fas fa-arrow-alt-circle-down" style="color:#457B9D"></i>
							</div>
							<span class="nav-link-text ms-1">Kedatangan</span>
						</a>
					</div>
				</li>
				<li class="nav-item">
					<a class="nav-link  " href="<?= base_url(); ?>daftar_ikan">
						<div class="icon icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
							<i class="fas fa-fish" style="color:#457B9D"></i>
						</div>
						<span class="nav-link-text ms-1">Data Produksi</span>
					</a>
				</li>
			</ul>
		</div>
	</aside>
	<!-- Navbar Left End-->
	<main class="main-content position-relative max-height-vh-100 h-100 mt-1 border-radius-lg ">
		<!-- Navbar -->
		<nav class="navbar navbar-main navbar-expand-lg px-0 mx-4 shadow-none border-radius-xl mt-4 justify-content-end" id="navbarBlur" navbar-scroll="true">
			<!--Navbar Atas-->
			<div class="collapse navbar-collapse mt-sm-0 mt-2 me-md-0 me-sm-4 justify-content-end" id="navbar">
				<ul class="navbar-nav justify-content-end">
					<li class="nav-item d-xl-none d-flex align-items-center">
						<a href="javascript:;" class="nav-link text-body p-0" id="iconNavbarSidenav">
							<div class="sidenav-toggler-inner">
								<i class="sidenav-toggler-line"></i>
								<i class="sidenav-toggler-line"></i>
								<i class="sidenav-toggler-line"></i>
							</div>
						</a>
					</li>
					<li class="nav-item d-flex align-items-center px-3 pe-0">
						<a href="" class="nav-link text-body font-weight-bold px-0" data-bs-toggle="modal" data-bs-target="#kapal_baru">
							<i class="fa fa-ship me-sm-1"></i>
							<span class="d-sm-inline d-none">Kedatangan Kapal Baru</span>
						</a>
					</li>
					<li class="nav-item d-flex align-items-center px-3">
						<a href="<?= base_url(); ?>profile_user" class="nav-link text-body font-weight-bold px-0">
							<i class="fa fa-user me-sm-1"></i>
							<span class="d-sm-inline d-none">Profil</span>
						</a>
					</li>
					<li class="nav-item d-flex align-items-center">
						<a href="<?= base_url(); ?>logout" class="nav-link text-body font-weight-bold px-0">
							<i class="fas fa-sign-out-alt me-sm-1"></i>
							<span class="d-sm-inline d-none me-3">Logout</span>
						</a>
					</li>
				</ul>
			</div>
		</nav>
		<!-- End Navbar -->
		<!--Content-->
		<div class="container-fluid py-4">
			<div class="row">
				<div class="card">
					<div class="card-header pb-0 p-sm-5">
						<h6 class="montserrat">Masukkan Data Keberangkatan Kapal</h6>
						<form action="<?php echo base_url().'user/insert_dataout'; ?>" method="post">
							<div class="container p-4 pe-0 pt-0">
								<div class="row">
									<div class="container-fluid">
										<div class="row border-bottom">
											<div class="card-profile-image mt-0">
												<input type="hidden" name="status_keberangkatan" id="status_keberangkatan" value="Sudah" />
												<input type="hidden" name="id_in" id="id_in" value="<?php echo $kapal->id_in; ?>" />
												<input type="text" name="id_kapal" id="" class="form-control text-center border-0 m-0 p-0 opacity-0" style="pointer-events: none;" placeholder="" value="<?php echo $kapal->id_kapal; ?>">
												<div class="mb-5">
													<h2 class="text-center mt-2 mb-0 p-0"><?php echo $kapal->nama_kapal; ?></h2>
													<h3 class="text-center mt-0 p-0"><?php echo $kapal->GT; ?> GT</h3>
													<div class="text-center">
														<p class="mt-1 text-secondary text-xs font-weight-bolder opacity-7 mb-0">
															Nama Pemilik / Perusahaan :
															<p class="font-weight-bold opacity-8"><?php echo $kapal->nama_pemilik; ?></p>
														</p>
													</div>
												</div>
											</div>
										</div>
									</div>									
									<div class="row">
										<label for="" class="mt-4">Waktu Keberangkatan</label>
										<div class="col-md mb-3">
											<input type="date" class="form-control" name="tanggal_out" id="tanggal_out" placeholder="" required="">
										</div>
										<div class="col-md mb-3">
											<input type="time" class="form-control" name="waktu_out" id="waktu_out" placeholder="" required="">
										</div>
									</div>									
									<div class="row">
										<div class="col-md mb-3">
											<label for="no_SPB" class="">No SPB</label>
											<input type="text" class="form-control" name="no_SPB" id="no_SPB" placeholder="">
										</div>
										<div class="col-md mb-3">
											<label for="no_STBLKK" class="">No STBLKK</label>
											<input type="text" class="form-control" name="no_STBLKK" id="no_STBLKK" placeholder="">
										</div>
									</div>
									<div class="row">
										<div class="col-md mb-3">
											<label for="tujuan_berangkat" class="">Tujuan Keberangkatan</label>
											<input type="text" class="form-control" name="tujuan_berangkat" id="tujuan_berangkat"
												placeholder="" required="">
										</div>
										<div class="col-md mb-3">
											<label for="daerah_asal" class="">Daerah Asal</label>
											<input type="text" class="form-control" name="daerah_asal" id="daerah_asal" placeholder="" required="">
										</div>
									</div>
									<div class="row mb-3">
										<div class="col-md mb-3">
											<label for="lokasi" class="">Lokasi</label>
											<select class="form-select" name="lokasi" placeholder="" required="">
												<option></option>
												<option value="Kolam 1">Kolam 1</option>
												<option value="Kolam 2">Kolam 2</option>
											</select>
										</div>
										<div class="col-md mb-3">
											<label for="plb_tujuan" class="">Tujuan</label>
											<input type="text" class="form-control" name="plb_tujuan" id="plb_tujuan" placeholder="" required="">
										</div>
									</div>
									<h6 class="mt-2 text-uppercase text-xs font-weight-bolder opacity-6">Perbekalan yang Dibawa</h6>
									<div class="row">
										<div class="col-md-6 mb-3">
											<div class="d-flex flex-row">
												<label for="bbm" class="mb-0">BBM</label>
												<p for="" class="abk">*Liter</p>
											</div>
											<input type="text" class="form-control px-0 ps-2" name="bbm" id="bbm" placeholder="">
										</div>
										<div class="col-md-6 mb-3">
											<div class="d-flex flex-row">
												<label for="solar" class="mb-0">Solar</label>
												<p for="" class="abk">*Liter</p>
											</div>
											<input type="text" class="form-control px-0 ps-2" name="solar" id="solar" placeholder="">
										</div>
									</div>
									<div class="row">
										<div class="col-md-6 mb-3">
											<div class="d-flex flex-row">
												<label for="minyak_or_gas" class="mb-0">Minyak Tanah / Gas</label>
												<p for="" class="abk">*Liter</p>
											</div>
											<input type="text" class="form-control px-0 ps-2" name="minyak_or_gas" id="minyak_or_gas"
												placeholder="">
										</div>
										<div class="col-md-6 mb-3">
											<div class="d-flex flex-row">
												<label for="es" class="mb-0">Es</label>
												<p for="" class="abk">*Kg</p>
											</div>
											<input type="text" class="form-control px-0 ps-2" name="es" id="es" placeholder="">
										</div>
									</div>
									<div class="row">
										<div class="col-md-6 mb-3">
											<div class="d-flex flex-row">
												<label for="air" class="mb-0">Air</label>
												<p for="" class="abk">*Liter</p>
											</div>
											<input type="text" class="form-control px-0 ps-2" name="air" id="air" placeholder="">
										</div>
										<div class="col-md-6 mb-3">
											<div class="d-flex flex-row">
												<label for="bensin" class="mb-0">Bensin</label>
												<p for="" class="abk">*Liter</p>
											</div>
											<input type="text" class="form-control px-0 ps-2" name="bensin" id="bensin" placeholder="">
										</div>
									</div>
									<div class="row">
										<div class="col-md-6 mb-3">
											<div class="d-flex flex-row">
												<label for="beras" class="mb-0">Beras</label>
												<p for="" class="abk">*Liter</p>
											</div>
											<input type="text" class="form-control px-0 ps-2" name="beras" id="beras"
												placeholder="">
										</div>
										<div class="col-md-6 mb-3">
											<div class="d-flex flex-row">
												<label for="lainnya_rp" class="mb-0">Lainnya</label>
												<p for="" class="abk">*Rp</p>
											</div>
											<input type="text" class="form-control px-0 ps-2" name="lainnya_rp" id="lainnya_rp"
												placeholder="Contoh : 500000">
										</div>
										<div class="col-md-6 mb-3">
											<div class="d-flex flex-row">
												<label for="oli" class="mb-0">Oli</label>
												<p for="" class="abk">*Liter</p>
											</div>
											<input type="text" class="form-control px-0 ps-2" name="oli" id="oli" placeholder="">
										</div>
										<div class="col-md-6 mb-3">
											<div class="d-flex flex-row">
												<label for="garam" class="mb-0">Garam</label>
												<p for="" class="abk">*Kg</p>
											</div>
											<input type="text" class="form-control px-0 ps-2" name="garam" id="garam" placeholder="">
										</div>
									</div>
									<div class="row">
										<div class="col-md-6 mb-3">
											<div class="d-flex flex-row">
												<label for="umpan" class="mb-0">Umpan</label>
												<p for="" class="abk">*Liter</p>
											</div>
											<input type="text" class="form-control px-0 ps-2" name="umpan" id="umpan" placeholder="">
										</div>
									</div>
									<div class="d-flex flex-row">
										<div class="">
											<label for="bekal_lainnya" class="label-lainnya me-2">Perbekalan Lainnya :</label>
										</div>
										<div class="col-md-4">
											<input type="text" class="form-login " name="bekal_lainnya" id="bekal_lainnya">
										</div>
									</div>
									<div class="col-md mb-3">
										<button class="btn bg-dark text-white mt-3 rounded-pill float-end" type="submit" value="" name="inputdataout1">SAVE</button>
										<button class="btn bt-reset mt-3 me-2 rounded-pill float-end" type="reset" value="reset" name="reset">RESET</button>
									</div>
								</div>
							</div>
						</form>
					</div>
				</div>
			</div>
		</div>
		<!--End Content-->
		<footer class="footer pt-3  ">
			<div class="container-fluid">
				<div class="row align-items-center">
					<div class=" mb-lg-0 mb-4">
						<div class="copyright text-center text-sm text-muted text-center">
							© <script>
								document.write(new Date().getFullYear())
							</script>,
							<a href="http://www.pipp.djpt.kkp.go.id/profil_pelabuhan/1174/informasi" class="font-weight-bold" target="_blank">Pelabuhan Perikanan Nusantara Palabuhanratu</a>
						</div>
					</div>
				</div>
			</div>
		</footer>
		<!-- Modal -->
		<div class="modal fade" id="kapal_baru" tabindex="-1" aria-labelledby="kapal_baru" aria-hidden="true">
			<div class="modal-dialog modal-dialog-centered modal-xl">
				<div class="modal-content">
					<div class="modal-body">
						<i class="fas fa-times float-end p-2" style="color:#355070" data-bs-dismiss="modal" aria-label="Close"></i>
						<img src="<?= base_url(); ?>assets/img/logo-stask.png" alt="" width="10%" height="10%" class="d-inline-block align-text-top d-block mx-auto mt-3">
						<div class="mt-4">
							<div class="card h-100 mb-4">
								<div class="card-header pb-0 px-5">
									<div class="row">
										<div class="text-center mb-5">
											<h4 class="mb-0 fw-bolder">KEDATANGAN KAPAL BARU</h4>
										</div>
									</div>
									<div class="row">
										<div class="col-md">
											<h6 class="text-uppercase text-body text-xs font-weight-bolder mb-0 opacity-5">*Isi Form ini
												untuk Kedatangan Kapal Baru
											</h6>
										</div>
									</div>
								</div>
								<div class="card-body pb-0 px-5">
									<form action="<?php echo base_url().'user/insert_kapal'; ?>" method="post">
										<div class="row">
											<div class="col-sm-6 mb-3">
												<label for="nama_kapal" class="">Nama Kapal</label>
												<input type="text" class="form-control" name="nama_kapal" id="nama_kapal" placeholder="" aria-label="First name" required="">
											</div>
											<div class="col-sm-3 mb-3">
												<label for="gt" class="">GT Kapal</label>
												<input type="text" class="form-control" name="gt" id="gt" placeholder="" aria-label="Last name" required="">
											</div>
											<div class="col-sm-3 mb-3">
												<label for="kelompok_gt" class="">Kelompok GT</label>
												<select class="form-select" name="kelompok_gt">
													<option value="<5 GT"><5 GT</option> 
													<option value="5-10 GT">5-10 GT</option>
													<option value="11-20 GT">11-20 GT</option>
													<option value="20-30 GT">20-30 GT</option>
													<option value="31-50 GT">31-50 GT</option>
													<option value="51-100 GT">51-100 GT</option>
													<option value=">100 GT">>100 GT</option>
												</select>
											</div>
										</div>
										<div class="row">
											<div class=" col-sm-6 mb-3">
												<label for="nama_pemilik" class="">Nama Pemilik</label>
												<input type="text" class="form-control" name="nama_pemilik" id="nama_pemilik" placeholder="" required="">
											</div>
											<div class="col-sm-6 mb-3">
												<label for="no_hp_pemilik" class="">No. HP Pemilik</label>
												<input type="text" class="form-control" name="no_hp_pemilik" id="no_hp_pemilik" placeholder="" required="">
											</div>
										</div>
										<div class="row mb-3">
											<div class="col-md-6">
												<label for="nama_nahkoda" class="">Nama Nahkoda</label>
												<input type="text" class="form-control" name="nama_nahkoda" id="nama_nahkoda" placeholder="" required="">
											</div>
											<div class="col-md-6">
												<div class="d-flex flex-row">
													<label for="abk" class="">Jumlah ABK</label>
													<p for="" class="abk">*Anak Buah Kapal</p>
												</div>
												<input type="number" class="form-control" name="abk" id="abk" placeholder="" required="">
											</div>
										</div>
										<h6 class="mt-2 text-uppercase text-xs font-weight-bolder opacity-6">Operasi Penangkapan</h6>
										<div class="row d-flex">
											<div class="col-md-6 mb-3">
												<label for="alat_tangkap" class="">Alat Tangkap</label>
												<select class="form-select" name="alat_tangkap" placeholder="Pilih Alat Tangkap" required="">
													<option></option>
													<option value="Payang">Payang</option>
													<option value="Pancing Ulur">Pancing Ulur</option>
													<option value="Jaring Rampus">Jaring Rampus</option>
													<option value="Payang">Tramel Net</option>
													<option value="Payang">Bagan</option>
													<option value="Payang">Pancing Tonda</option>
													<option value="Payang">Rawai Tuna (Long Line)</option>
													<option value="Payang">Purse Seine</option>
												</select>
												<div class="mt-2 d-flex flex-row">
													<div class="col-md-4">
														<label for="alat_tangkap2" class="label-lainnya me-2">Alat Tangkap lainnya :</label>
													</div>
													<div class="col-md-8">
														<input type="text" class="form-login" name="alat_tangkap2" id="alat_tangkap2">
													</div>
												</div>
											</div>
											<div class="col-md-6">
												<label for="alat_bantu_tangkap" class="">Alat Bantu Tangkap</label>
												<input type="text" class="form-control" name="alat_bantu_tangkap" id="alat_bantu_tangkap" placeholder="">
											</div>
										</div>
										<div class="row">
											<div class="col-sm-6 mb-3">
												<label for="status_mesin_kapal" class="">Status Mesin Kapal</label>
												<select class="form-select" name="status_mesin_kapal">
													<option value="Motor Tempel">Motor Tempel</option>
													<option value="Kapal Motor">Kapal Motor</option>
												</select>
											</div>
											<div class="col-sm-3 mb-3">
												<div class="d-flex flex-row">
													<label for="panjang_kapal" class="">Panjang Kapal</label>
													<p for="" class="abk">*Meter</p>
												</div>
												<input type="text" class="form-control" name="panjang_kapal" id="panjang_kapal" placeholder="">
											</div>
											<div class="col-sm-3 mb-3">
												<label for="jenis_kapal" class="">Jenis Kapal</label>
												<input type="text" class="form-control" name="jenis_kapal" id="jenis_kapal" placeholder="" required="">
											</div>
										</div>
										<div class="row ">
											<div class="col-sm-6 mb-3">
												<label for="mesin_utama" class="">Mesin Utama (PK)</label>
												<input type="text" class="form-control" name="mesin_utama" id="mesin_utama" placeholder="">
											</div>
											<div class="col-sm-6 mb-3">
												<label for="tanda_selar" class="">Tanda Selar</label>
												<input type="text" class="form-control" name="tanda_selar" id="tanda_selar" placeholder="">
											</div>
										</div>
										<div class="row">
											<div class="col-sm-6 mb-3">
												<label for="jenis_izin" class="">Jenis Izin</label>
												<input type="text" class="form-control" name="jenis_izin" id="jenis_izin" placeholder="Cont: Daerah/Pusat">
											</div>
											<div class="col-sm-6 mb-3">
												<label for="izin_WPP" class="">Izin WPP</label>
												<input type="text" class="form-control" name="izin_WPP" id="izin_WPP" placeholder="">
											</div>
										</div>
										<div class="row">
											<div class="col-sm-6 mb-3">
												<label for="izin_PP" class="">Izin Pelabuhan Pangkalan</label>
												<input type="text" class="form-control" name="izin_PP" id="izin_PP" placeholder="">
											</div>
											<div class="col-sm-6 mb-3">
												<label for="izin_AT" class="">Izin Alat Tangkap</label>
												<input type="text" class="form-control" name="izin_AT" id="izin_AT" placeholder="">
											</div>
										</div>
										<div me-3>
											<button class="btn bg-dark text-white mt-3 rounded-pill float-end" type="submit" value="register" name="daftar_kapal">SAVE</button>
										</div>
										<button class="btn bt-reset mt-3 me-2 rounded-pill float-end" type="reset" value="reset" name="reset">RESET</button>
									</form>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<!--End modal-->
	</main>
	<!--   Core JS Files   -->
	<script src="<?= base_url(); ?>assets/js/core/popper.min.js"></script>
	<script src="<?= base_url(); ?>assets/js/core/bootstrap.min.js"></script>
	<script src="<?= base_url(); ?>assets/js/plugins/perfect-scrollbar.min.js"></script>
	<script src="<?= base_url(); ?>assets/js/plugins/smooth-scrollbar.min.js"></script>
	<script src="<?= base_url(); ?>assets/js/plugins/chartjs.min.js"></script>
	</script>
	<script>
		var win = navigator.platform.indexOf('Win') > -1;
		if (win && document.querySelector('#sidenav-scrollbar')) {
			var options = {
				damping: '0.5'
			}
			Scrollbar.init(document.querySelector('#sidenav-scrollbar'), options);
		}
	</script>
	<!-- Github buttons -->
	<script async defer src="https://buttons.github.io/buttons.js"></script>
	<script src="<?= base_url(); ?>assets/js/soft-ui-dashboard.min.js?v=1.0.3"></script>
</body>

</html>
