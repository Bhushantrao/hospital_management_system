<?php include("header.php"); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>About Us - PRIME Hospitals</title>

<link href="https://fonts.googleapis.com/css?family=IBM+Plex+Sans&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
<link rel="stylesheet" href="vendor/fontawesome/css/font-awesome.min.css">

<style>
body {
    font-family: 'IBM Plex Sans', sans-serif;
}

.navbar {
    background: linear-gradient(to right, #313131, #889092);
}

.section-bg {
    background: linear-gradient(to right, #313131, #889092);
    color: white;
    padding: 60px 0;
}

.box {
    text-align: center;
    padding: 20px;
}

.footer {
    background: linear-gradient(to right, #3931af, #00c6ff);
    color: white;
    padding: 40px 0;
}
</style>

</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
  <div class="container">
    <a class="navbar-brand" href="index.php">PRIME HOSPITALS</a>

    <button class="navbar-toggler" data-toggle="collapse" data-target="#nav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav ml-auto">
        <li class="nav-item"><a class="nav-link" href="index.php">HOME</a></li>
        <li class="nav-item"><a class="nav-link" href="services.php">ABOUT US</a></li>
        <li class="nav-item"><a class="nav-link" href="contact.php">CONTACT</a></li>
      </ul>
    </div>
  </div>
</nav>

<br><br><br>

<!-- INTRO -->
<section class="section-bg">
<div class="container">
<h2>PRIME HOSPITALS</h2>
<h4>Provide best quality healthcare for you</h4>

<ul>
<li><strong>Affordable monthly premium packages</strong><br>Lorem ipsum dolor sit amet</li>
<li><strong>Choose your favourite services</strong><br>Lorem ipsum dolor sit amet</li>
<li><strong>Only use friendly environment</strong><br>Lorem ipsum dolor sit amet</li>
</ul>

<button class="btn btn-light">Learn more</button>
</div>
</section>

<!-- FEATURES -->
<section class="section-bg">
<div class="container">
<div class="row">

<div class="col-md-3 box">
<i class="fa fa-check fa-2x"></i>
<h4>Make an appointment</h4>
<p>Lorem ipsum dolor sit amet</p>
</div>

<div class="col-md-3 box">
<i class="fa fa-list-alt fa-2x"></i>
<h4>Choose your package</h4>
<p>Lorem ipsum dolor sit amet</p>
</div>

<div class="col-md-3 box">
<i class="fa fa-user-md fa-2x"></i>
<h4>Help by specialist</h4>
<p>Lorem ipsum dolor sit amet</p>
</div>

<div class="col-md-3 box">
<i class="fa fa-hospital-o fa-2x"></i>
<h4>Get diagnostic report</h4>
<p>Lorem ipsum dolor sit amet</p>
</div>

</div>
</div>
</section>

<!-- SERVICES -->
<section class="section-bg">
<div class="container">
<div class="row">

<div class="col-md-4">
<h5>Medical checkup</h5>
<p>Vestibulum tincidunt enim in pharetra malesuada.</p>

<h5>Nursing Services</h5>
<p>Vestibulum tincidunt enim in pharetra malesuada.</p>

<h5>Pharmacy</h5>
<p>Vestibulum tincidunt enim in pharetra malesuada.</p>
</div>

<div class="col-md-4">
<h5>Gyn Care</h5>
<p>Vestibulum tincidunt enim in pharetra malesuada.</p>

<h5>Neurology</h5>
<p>Vestibulum tincidunt enim in pharetra malesuada.</p>

<h5>Sleep Center</h5>
<p>Vestibulum tincidunt enim in pharetra malesuada.</p>
</div>

</div>
</div>
</section>

<!-- FOOTER -->
<footer class="footer">
<div class="container">
<div class="row">

<div class="col-md-4">
<h5>About Global Hospitals</h5>
<p>Lorem ipsum dolor sit amet</p>

<h5>Information</h5>
<ul>
<li>Home</li>
<li>Laboratory</li>
<li>Medical treatment</li>
<li>Terms & conditions</li>
</ul>
</div>

<div class="col-md-4">
<h5>Global Hospitals</h5>
<p>Nam leo lorem, tincidunt id risus ut</p>

<p>Monday - Saturday, 8am to 10pm</p>
<p>+62 0888 904 711</p>
<p>prime@hospitals.com</p>
</div>

<div class="col-md-4">
<h5>Our location</h5>
<p>Karnataka, India</p>

<h5>Follow us</h5>
<i class="fa fa-facebook"></i>
<i class="fa fa-twitter"></i>
<i class="fa fa-google"></i>
</div>

</div>
</div>
</footer>

<!-- JS -->
<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>

</body>
</html>