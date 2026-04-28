<?php include 'header.php' ?>

<section class="banner">
<div>
<h1>Password Reset</h1>
<p><a href="index.php">Home </a> <i class="bi bi-caret-right"></i> Reset</p>
</div>
</section>
<main class="container py-5">
<div class="row justify-content-center">
<div class="col-lg-4 col-md-6 col-sm-8 col-10 bg-white border rounded px-0">
<div class="p-4">
<h5 class="text-center">Reset Your Password</h5>
<p class="text-center text-muted mb-3">Enter Code to Reset Password</p>
<?php
if(isset($_POST['sbmt'])){
if($_SESSION['code']==$_POST['code'])
{
if($_POST['password']==$_POST['cpassword']){
$password=md5($_POST['password']);
$q="update user set password='$password' where email='$_GET[em]'";
  if($conn->query($q)){
  	unset($_SESSION['code']);
  	echo "<div class='alert alert-success mt-3'>Password Updated</div>";
    echo "<script> setTimeout(()=>{window.location='signin.php'},3000)</script>";

  }
}
else{
echo "<div class='alert alert-warning mt-3'>Confirm Password Does not Match</div>";	
}
}
else{
echo "<div class='alert alert-warning mt-3'>Incorrect Code</div>";	
}

}
?>
<form action="" method="post">
<input type="text" class="form-control mb-3" required placeholder="Verification Code" name="code">
<input type="password" class="form-control mb-3" required placeholder="Password" name="password">
<input type="password" class="form-control mb-3" required placeholder="Password" name="cpassword">

<button class="btn bg1 w-100" name="sbmt">Reset Password</button>                    
</form>

</div>
<div class="text-center bg-light py-2">
<p class="mb-0 small">Back To ?<a href="signin.php"
class="fg1 text-decoration-none fw-bold"> Sign In</a></p>

</div>
</div>
</div>
</div>
</main>


<?php include 'footer.php' ?>