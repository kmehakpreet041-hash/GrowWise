<?php include 'header.php' ?>
<?php $result=$conn->query("Select * from course a, category c where a.category=c.category_id and
course_id='$_GET[id]'");
$row=$result->fetch_assoc();?>
<section class="banner">
<div>
<h4><?php echo $row['course_name']; ?></h4>
<p><a href="index.php">Home </a> <i class="bi bi-caret-right"></i> Course</p>
</div>
</section>
<div class="banner-footer"></div>
<main class="container py-5">
<div class="row justify-content-center">
<div class="col-md-7">
<img src="admin/<?php echo $row['course_image']; ?>" class="w-100 p-2 border" height="400px">
</div>
<div class="col-md-4">
<div class="border p-3 bg-white shadow">


<?php  
if(isset($_POST['enroll'])){
$q="INSERT INTO enrollments (student,course)
VALUES ('$_SESSION[user_id]','$_GET[id]')";
if($conn->query($q))
{
$d=$_GET['id'];
$toId=$_SESSION['user_email'];
$toName=$_SESSION['user_nm'];
$subject="You're enrolled in  ".$row['course_name']." !";
$message="<p> Hi ".$_SESSION['user_nm']."</p><p>This is a quick confirmation to let you know that you are officially enrolled in the <b>".$row['course_name']."</b> course. Congratulations!</p><p>You can start learning whenever you're ready. If you have any questions, please feel free to reach out to our support team.</p><p>We're excited to see what you'll accomplish</p><p>Best regards,</p><p>Growwise</p>";
$successmsg="<div class='alert alert-success mt-3'> Enrolled </div> 
<script> setTimeout(()=>{window.location='course.php?id=".$d."'},3000)</script>";
include 'mailer.php';




}
}
?>

<table class='table'>
<tr>
<td><i class="bi bi-star fg2"></i></td>
<td>Course Fee</td>
<td>Free</td>
</tr>
<tr>
<td><i class="bi bi-star fg2"></i></td>
<td>Category</td>
<td><?php echo $row['category_name']; ?></td>
</tr>
<tr>
<td><i class="bi bi-star fg2"></i></td>
<td>Course level</td>
<td><?php echo $row['course_level']; ?></td>
</tr>
<tr>
<td><i class="bi bi-star fg2"></i></td>
<td>Added On</td>
<td><?php echo substr($row['added_date'],0,10); ?></td>
</tr>
<tr>
<td><i class="bi bi-star fg2"></i></td>
<td>Language</td>
<td>English</td>
</tr>
</table>

 <?php if(!isset($_SESSION['user_id'])) { ?>
  <a class="btn btn-warning w-100 btn-lg" href="signin.php?id=<?php echo $_GET['id']?>">Login To Enroll </a>
  <?php } else { 
    $q="select * from enrollments where student='$_SESSION[user_id]' and course='$_GET[id]'"; 
    $eresult=$conn->query($q);
    if($eresult->num_rows>0){ ?>
      <a class="btn btn-warning w-100 btn-lg" href="user/course.php?id=<?php echo $_GET['id']?>">Go To Course </a>
     <?php } else{    ?>  
      <form action="" class='mt-5' method='post'>
      <button class='btn btn-warning w-100 btn-lg' name='enroll'>Enroll Now</button>
      </form>


  <?php } } ?>


</div>
</div>
<div class="col-11 mt-3">
<div class='border p-5'>
<h2><?php echo $row['course_name']; ?></h2>
<div class="accordion" id="accordionExample">
<div class="accordion-item">
<h2 class="accordion-header">
<button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
About Course
</button>
</h2>
<div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#accordionExample">
<div class="accordion-body">
<?php echo $row['course_overview']; ?>
</div>
</div>
</div>
<div class="accordion-item">
<h2 class="accordion-header">
<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
Course Outline     
</button>
</h2>
<div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
<div class="accordion-body">
<?php echo $row['course_outline']; ?>
</div>
</div>
</div>

</div>
</div>
</div>
</main>

<?php include 'footer.php' ?>