<?php include 'header.php' ?>

<section class="banner">
    <div>
        <h1>Request A Link</h1>
        <p><a href="index.php">Home </a> <i class="bi bi-caret-right"></i> Forgot </p>
    </div>
</section>
<main class="container py-5">
    <div class="row justify-content-center">
            <div class="col-lg-4 col-md-6 col-sm-8 col-10 bg-white border rounded px-0">
                <div class="p-4">
                    <h5 class="text-center"> Forgot Password </h5>
                    <p class="text-center text-muted mb-3"> Enter Your Email Address</p>
                    <form action="" method="post">
                        <input type="email" class="form-control mb-3" required placeholder="Email Address"  name="email">
                        <button class="btn bg1 w-100" name="sbmt" type="submit">Send Request </button>                    
                    </form>
<?php
if(isset($_POST['sbmt'])){
$q="select * from user where email='$_POST[email]'";
$result=$conn->query($q);
if ($result->num_rows>0)
{
$row=$result->fetch_assoc();
$toId=$row['email'];
$toName=$row['first_name'];
$_SESSION['code']=rand(1111,9999);
$subject="Password Reset Request - OTP Verification";
$message="<p>Dear ".$toName.",</p>
<p>We received a request to reset your password for your easystay account associated with the email address .</p><p>To reset your password, please use the following One-Time Password (OTP):</p>
<strong>".$_SESSION['code']."</strong><p>If you did not request a password reset, please ignore this email. Your account security is important to us.</p><br>
<p>Thank you,</p>
<p>The Growise Team</p>";
$successmsg="<script>window.location='reset.php?em=".$toId."';</script>";
include 'mailer.php';
}
else{
echo"<div class='alert alert-warning mt-3'>Account Does not Exist</div>";
}
}
?>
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