<?php include 'header.php' ?>

<section class="banner">
<div>
<h1>Signup</h1>
<p><a href="index.php">Home </a> <i class="bi bi-caret-right"></i> Signup</p>
</div>
</section>
<main class="container py-5">
<div class="row justify-content-center">
<div class="col-lg-4 col-md-6 col-sm-8 col-10 bg-white border rounded px-0">
<div class="p-4">
<h5 class="text-center">Welcome User</h5>
<p class="text-center text-muted mb-3">Create An Account</p>
<form action="" method="post">
<input type="text" class="form-control mb-3" required placeholder="First Name" name="first_name">
<input type="text" class="form-control mb-3" required placeholder="Last Name" name="last_name">
<input type="email" class="form-control mb-3" required placeholder="Email Address" name="email">
<input type="password" class="form-control mb-3" required placeholder="Password" name="password">
<input type="password" class="form-control mb-3" required placeholder="Password" name="cpassword">

<button class="btn bg1 w-100" name="save">Sign Up</button>                    
</form>
<?php  
if(isset($_POST['save'])){

if($_POST['password']==$_POST['cpassword']){
$p=md5($_POST['password']);
$q="select * from user where email='$_POST[email]'"; 
$result=$conn->query($q);
if($result->num_rows<=0){
$q="INSERT INTO user (first_name,last_name,email,password)
VALUES ('$_POST[first_name]','$_POST[last_name]','$_POST[email]','$p')";
if($conn->query($q))
{

$toId=$_POST['email'];
$toName=$_POST['first_name'];
$subject="Welcome to Growise,  ".$_POST['first_name']."! Your learning journey starts now.";
$message="<p> Hi ".$_POST['first_name']."</p><p>You've just taken the first step towards expanding your skills with our free programming, development, and software courses.</p><p>You can browse all of our available courses in the Course Libray </p><p>If you have any questions, don't hesitate to reach out to our support team.</p><p>Happy learning!</p><p>Best regards,</p><p>Growwise</p>";
$successmsg="<div class='alert alert-success mt-3'> Account Created </div><script> setTimeout(()=>{window.location='signin.php'},3000)</script>";
include 'mailer.php';

}
}
else{
  echo"<div class='alert alert-warning mt-3'>Account Already Exist. <a href='signin.php' class='fg1'>Login<a></div>";  
  
} 
}
else{
echo"<div class='alert alert-warning mt-3'>Password does not Match</div>";  
}
}
?>
</div>
<div class="text-center bg-light py-2">
<p class="mb-0 small">Have a account ?<a href="signin.php"
class="fg1 text-decoration-none fw-bold"> Sign In</a></p>
</div>
</div>
</div>
</div>
</main>


<?php include 'footer.php' ?>