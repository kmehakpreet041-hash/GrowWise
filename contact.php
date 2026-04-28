
<?php include 'header.php' ?>
<section class="banner">
    <div>
        <h1>Get In Touch</h1>
        <p><a href="index.php">Home </a> <i class="bi bi-caret-right"></i> Contact</p>
    </div>
</section>
<div class="banner-footer"></div>

<main class="container py-5">
    <section class="text-center mb-5">
        <h1>Leave A Message </h1>
        <p>If you have any type quarry regarding courses, our faculty or our plans then, leave us a <br> message here we will kep in touch with you as soon as possible .</p>
    </section>
    <section>
        <div class="row gap-3">
            <div class="col-md-6">
                <div class="bg-white rounded p-4 shadow">
                <form action="" method="post">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="">First Name</label>
                            <input type="text" class="form-control" name="first_name" required >
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="">Last Name</label>
                            <input type="text" class="form-control" name="last_name" required >
                        </div>
                         <div class="col-md-6 mb-3">
                            <label for="">Email</label>
                            <input type="email" class="form-control" name="email" required >
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="">Phone</label>
                            <input type="text" class="form-control" name="phone" required  pattern="[0-9]{10}"
                            title='Enter 10 Digit Valid Phone No'>
                        </div>
                         <div class="col-md-12 mb-3">
                            <label for="">Message</label>
                            <textarea type="text" class="form-control" name="message" rows=4></textarea>
                        </div>
                        <div class="col-md-12 mb-3">
                        <button class="btn btn-dark bg2 " type="submit" name="save">Submit</button>
                            </div>
                    </div>  
                </form>
<?php  
if(isset($_POST['save'])){
$q="INSERT INTO contact (first_name,last_name,email,phone,description)
VALUES ('$_POST[first_name]','$_POST[last_name]','$_POST[email]','$_POST[phone]','$_POST[message]')";
if($conn->query($q))
{
$toId=$_POST['email'];
$toName=$_POST['first_name'];
$subject="We've received your message, ".$_POST['first_name']."!";
$message="<p> Hi ".$_POST['first_name']."</p><p>Thank you for reaching out to us. We have received your inquiry from the contact form and appreciate you taking the time to connect.</p><p>A member of our team will be in touch with you shortly to assist you further. In the meantime, please feel free to reply to this email if you have any additional questions.</p><p>We look forward to speaking with you!</p><p>Best regards,</p><p>Growwise</p>";
$successmsg="<div class='alert alert-success mt-3'> Thanks For Message </div>";
include 'mailer.php';
}
}
?>

        </div>
            </div>
            <div class="col-md-5 p-2">
                <div class="p-2 bg-white shadow rounded row mb-3">
                    <div class="col-2"><i class="bi bi-geo-alt fs-2 fg2"></i></div>
                    <div class="col">12km stone, Amritsar-GT-Road , Amritsar-punjab pin-code</div>
                </div>
                <div class="p-2 bg-white shadow rounded row mb-3">
                    <div class="col-2"><i class="bi bi-telephone fs-2 fg2"></i></div>
                    <div class="col"> +91 78956 21412</div>
                </div>
                 <div class="p-2 bg-white shadow rounded row mb-3">
                    <div class="col-2"><i class="bi bi-envelope fs-2 fg2"></i></div>
                    <div class="col"> growwise@gmail.com.</div>
                </div>
                <div class="p-2 bg-white shadow rounded row mb-3">
                    <div class="col-2"><i class="bi bi-phone fs-2 fg2"></i></div>
                    <div class="col">+91 65489 58974</div>
                </div>
            </div>
        </div>
    </section>

</main>

<?php include 'footer.php' ?>
