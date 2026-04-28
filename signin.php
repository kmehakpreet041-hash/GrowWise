<?php include 'header.php' ?>

<section class="banner">
    <div>
        <h1>Signin</h1>
        <p><a href="index.php">Home </a> <i class="bi bi-caret-right"></i> Signin</p>
    </div>
</section>
<main class="container py-5">
    <div class="row justify-content-center">
            <div class="col-lg-4 col-md-6 col-sm-8 col-10 bg-white border rounded px-0">
                <div class="p-4">
                    <h5 class="text-center">Welcome Back</h5>
                    <p class="text-center text-muted mb-3"> Login in</p>
                    <form action="" method="post">
                        <input type="email" class="form-control mb-3" required placeholder="Email Address"  name="email">
                        <input type="password" class="form-control mb-3" required placeholder="Password"  name="password">
                        <p class='text-end small'><a href='forgot.php' class='fg2'>Forgot Password ? </a></p>
                        <button class="btn bg1 w-100" name="login" type="submit">Sign In</button>                    
                    </form>
                    <?php
if(isset($_POST['login'])){
$p=md5($_POST['password']);
$q="select * from user where email='$_POST[email]' and password='$p'"; 
$result=$conn->query($q);
if($result->num_rows>0){
$row=$result->fetch_assoc();
if($row['user_type']=='user')
{
$_SESSION['user_id']=$row['user_id'];
$_SESSION['user_nm']=$row['first_name'];
$_SESSION['user_email']=$row['email'];
if(isset($_GET['id']))
echo"<script>window.location='course.php?id=".$_GET['id']."';</script>";
else
echo"<script>window.location='index.php';</script>";
}
else{
$_SESSION['admin_id']=$row['user_id'];
$_SESSION['admin_nm']=$row['first_name'];
echo"<script>window.location='admin/dashboard.php';</script>";
}

}
else{
echo"<div class='alert alert-success mt-3'>Incorrect Email or Password</div>";
}
}
?>
                    </div>
                    <div class="text-center bg-light py-2">
                        <p class="mb-0 small">Don't have a account ?<a href="signup.php"
                        class="fg1 text-decoration-none fw-bold"> Sign Up</a></p>
                    </div>
                </div>
            </div>
        </div>
</main>

<?php include 'footer.php' ?>