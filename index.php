<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Prime Hospitals - Register</title>

<link rel="stylesheet" href="style1.css">
<link href="https://fonts.googleapis.com/css?family=IBM+Plex+Sans&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
<link rel="stylesheet" href="vendor/fontawesome/css/font-awesome.min.css">


<style>
body { font-family: 'IBM Plex Sans', sans-serif; }
.navbar { background: linear-gradient(to right, #313131, #889092); }
.form-control { border-radius: 0.75rem; }
</style>

<script>
function check() {
  if (document.getElementById('password').value ==
      document.getElementById('cpassword').value) {
    document.getElementById('message').style.color = 'green';
    document.getElementById('message').innerHTML = 'Matched';
  } else {
    document.getElementById('message').style.color = 'red';
    document.getElementById('message').innerHTML = 'Not Matching';
  }
}
</script>
</head>

<body>
<!-- CHAT BUTTON -->
<div class="chat-toggle" onclick="toggleChat()">
  💬
</div>


<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
  <div class="container">
    <a class="navbar-brand" href="index.php">PRIME HOSPITALS</a>

    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ml-auto">
        <li class="nav-item"><a class="nav-link" href="index.php">HOME</a></li>
        <li class="nav-item"><a class="nav-link" href="services.php">ABOUT US</a></li>
        <li class="nav-item"><a class="nav-link" href="contact.php">CONTACT</a></li>
      </ul>
    </div>
  </div>
</nav>

<br><br><br>

<div class="container">
<h3>Register as Patient</h3>

<form method="post" action="func2.php">
<div class="row">

<div class="col-md-6">
<input type="text" class="form-control" name="fname" placeholder="First Name" required><br>
<input type="email" class="form-control" name="email" placeholder="Email"><br>
<input type="password" class="form-control" id="password" name="password" placeholder="Password" onkeyup="check()" required><br>

<label><input type="radio" name="gender" value="Male" checked> Male</label>
<label><input type="radio" name="gender" value="Female"> Female</label><br>

<a href="index1.php">Already have account? Login</a>
</div>

<div class="col-md-6">
<input type="text" class="form-control" name="lname" placeholder="Last Name" required><br>
<input type="text" class="form-control" name="contact" placeholder="Phone"><br>
<input type="password" class="form-control" id="cpassword" name="cpassword" placeholder="Confirm Password" onkeyup="check()" required>
<span id="message"></span><br>

<input type="submit" class="btn btn-primary mt-2" name="patsub1" value="Register">
</div>

</div>
</form>


<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>


</body>
</html>