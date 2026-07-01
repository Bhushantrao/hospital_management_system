<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Prime Hospitals - Login</title>

<link href="https://fonts.googleapis.com/css?family=IBM+Plex+Sans&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
<link rel="stylesheet" href="vendor/fontawesome/css/font-awesome.min.css">

<style>
body {
  font-family: 'IBM Plex Sans', sans-serif;
  background: linear-gradient(to right, #313131, #889092);
}

.card {
  border-radius: 10px;
  padding: 20px;
}

.navbar {
  background: linear-gradient(to right, #313131, #889092);
}

.nav-tabs .nav-link {
  cursor: pointer;
}
</style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
  <div class="container">
    <a class="navbar-brand" href="index.php">
      <i class="fa fa-hospital-o"></i> PRIME HOSPITALS
    </a>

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

<br><br><br><br>

<!-- LOGIN CARD -->
<div class="container">
<div class="row justify-content-center">

<div class="col-md-8">
<div class="card">

<!-- TABS -->
<ul class="nav nav-tabs" role="tablist">

  <li class="nav-item">
    <a class="nav-link active" data-toggle="tab" href="#patient">Patient</a>
  </li>

  <li class="nav-item">
    <a class="nav-link" data-toggle="tab" href="#doctor">Doctor</a>
  </li>

  <li class="nav-item">
    <a class="nav-link" data-toggle="tab" href="#admin">Admin</a>
  </li>

</ul>

<!-- TAB CONTENT -->
<div class="tab-content mt-3">

<!-- PATIENT LOGIN -->
<div class="tab-pane fade show active" id="patient">
  <h4>Patient Login</h4>
  <form method="POST" action="func.php">
    <input type="text" name="email" class="form-control" placeholder="Email" required><br>
    <input type="password" name="password2" class="form-control" placeholder="Password" required><br>
    <input type="submit" name="patsub" value="Login" class="btn btn-primary btn-block">
  </form>
</div>

<!-- DOCTOR LOGIN -->
<div class="tab-pane fade" id="doctor">
  <h4>Doctor Login</h4>
  <form method="POST" action="func1.php">
    <input type="text" name="username3" class="form-control" placeholder="Username" required><br>
    <input type="password" name="password3" class="form-control" placeholder="Password" required><br>
    <input type="submit" name="docsub1" value="Login" class="btn btn-success btn-block">
  </form>
</div>

<!-- ADMIN LOGIN -->
<div class="tab-pane fade" id="admin">
  <h4>Admin Login</h4>
  <form method="POST" action="func3.php">
    <input type="text" name="username1" class="form-control" placeholder="Username" required><br>
    <input type="password" name="password2" class="form-control" placeholder="Password" required><br>
    <input type="submit" name="adsub" value="Login" class="btn btn-danger btn-block">
  </form>
</div>

</div>

<br>
<center>
<a href="index.php">New user? Register here</a>
</center>

</div>
</div>

</div>
</div>


<!-- JS (IMPORTANT FOR TABS) -->
<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>

<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>

</body>
</html>