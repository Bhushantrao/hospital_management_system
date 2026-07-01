<?php 
$con = mysqli_connect("localhost","root","","myhmsdb");

if(isset($_POST['btnSubmit']))
{
    $name = $_POST['txtName'];
    $email = $_POST['txtEmail'];
    $contact = $_POST['txtPhone'];
    $message = $_POST['txtMsg'];

    $query = "INSERT INTO contact(name,email,contact,message) 
              VALUES('$name','$email','$contact','$message')";
    
    $result = mysqli_query($con,$query);

    if($result)
    {
        echo "<script>
            alert('Message sent successfully!');
            window.location.href='contact.php';
        </script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Contact Us</title>

<link href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="vendor/fontawesome/css/font-awesome.min.css">
<link href="https://fonts.googleapis.com/css?family=IBM+Plex+Sans&display=swap" rel="stylesheet">

<style>
body {
    background: linear-gradient(to right, #313131, #889092);
    font-family: 'IBM Plex Sans' , sans-serif;
}

.navbar {
    background: linear-gradient(to right, #313131, #889092);
}

.contact-form {
    background: #f8f9fa;
    border-radius: 20px;
    padding: 30px;
    margin-top: 100px;
}
</style>

<script>
function alphaOnly(event) {
  var key = event.keyCode;
  return ((key >= 65 && key <= 90) || key == 8 || key == 32);
}
</script>

</head>

<body>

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

<!-- CONTACT FORM -->
<div class="container contact-form">
    <h3>Drop Us a Message</h3>

    <form method="post" action="">
        <div class="row">

            <div class="col-md-6">
                <input type="text" name="txtName" class="form-control" placeholder="Your Name *" onkeydown="return alphaOnly(event);" required><br>

                <input type="email" name="txtEmail" class="form-control" placeholder="Your Email *" required><br>

                <input type="tel" name="txtPhone" class="form-control" placeholder="Phone *" minlength="10" maxlength="10" required><br>

                <input type="submit" name="btnSubmit" class="btn btn-primary" value="Send Message">
            </div>

            <div class="col-md-6">
                <textarea name="txtMsg" class="form-control" placeholder="Your Message *" style="height:150px;" required></textarea>
            </div>

        </div>
    </form>
</div>

</body>
</html>