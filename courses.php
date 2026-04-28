<?php include 'header.php' ?>
<section class="banner">
    <div>
        <h1>Courses</h1>
        <p><a href="index.php">Home </a> <i class="bi bi-caret-right"></i> Courses</p>
    </div>
</section>
<div class="banner-footer"></div>
<main class="container py-5">

<div class="row text-start mt-5">
<?php 
if(isset($_GET['course']))
$result=$conn->query("Select * from course Where category='$_GET[course]' order by  course_id DESC ");
else
$result=$conn->query("Select * from course  order by  course_id DESC ");

while($row=$result->fetch_assoc()){ ?>

<div class="col-lg-4 mb-3 text-center"  data-aos="zoom-in" data-aos-duration="3000">
<div class="card">
<a href="course.php?id=<?php echo $row['course_id']; ?>" class="text-dark">
<img src="admin/<?php echo $row['course_image']; ?>" class="card-img-top" alt="..." height="300px">
<div class="card-body">
<p class="card-title fw-bold"><?php echo $row['course_name']; ?></p>
</div>
</a>
</div>
</div>
<?php } ?>
<!-- col ends -->
</div>


</main>

<?php include 'footer.php' ?>