<?php include 'header.php' ?>

<section class="homebanner">
    <div class="">
<div class="row justify-content-between">
    <div class="col-lg-6 py-5" data-aos="fade-up" data-aos-duration="3000">
        <h1 class="pt-5">Start Learning And Embrance<br>New Skills For Better Future</h1>
        <p class="pt-2 lh-lg">With the help of E-learning, create your own path and drive on your<br> skills on your own to achieve what you seek.</p>
        <a class="btn btn-dark bg2 py-2 pe-3" href="courses.php">View All Courses</a>
    </div>
<div class="col-lg-5" data-aos="fade-down" data-aos-duration="3000">
<img src="assets/images/banner.png" alt="" class="w-100">
</div>
</div>
    </div>
</section>

<main class="container py-5">
<section class="text-center mb-5 py-5">
<h1 class="fg1"> Explore Our Courses </h1>
<div class="row  mt-5">
<?php $result=$conn->query("Select * from category order by category_id DESC limit 6");
while($row=$result->fetch_assoc()){ ?>
<div class="col-lg-4" data-aos="zoom-out" data-aos-duration="3000">
<div style="background-image:url('admin/<?php echo $row['category_image']; ?>'); 
padding-top:220px; background-size:100%;">
    <a href="courses.php?course=<?php echo $row['category_id']; ?>" class='text-dark'>
    <h5 class="bg1 py-4"><?php echo $row['category_name']; ?></h5>
    </a>
</div>
</div>
<?php  } ?>
</div>
</section>


    <section class="text-center mb-5 py-5">
        <h1 class="fg1"> Discover The Varitey of Courses Here </h1>
        <p class=''>Choose one appropriate course for you from over multifarious courses <br> available on this platform.</p>
        <div class="row text-start mt-5">
<?php $result=$conn->query("Select * from course a, category c 
where a.category=c.category_id order by  rand() limit 8");
while($row=$result->fetch_assoc()){ ?>

<div class="col-lg-3 mb-3 text-center" data-aos="zoom-in" data-aos-duration="3000">
<div class="card">
<a href="course.php?id=<?php echo $row['course_id']; ?>" class="text-dark">
<img src="admin/<?php echo $row['course_image']; ?>" class="card-img-top" alt="..." height="250px">
<div class="card-body">
<p class="card-title fw-bold"><?php echo $row['course_name']; ?></p>
</div>
</a>
</div>
</div>
<?php } ?>
<!-- col ends -->
</div>
    </section>
</main>

<div class="bg1 py-5">
 <section class="text-center mb-5">
        <h1 class="text-white">Why Choose E-learning </h1>
        <p >Look into yourself, know you're ambitious and keep moving forward until you get something in <br> return as your achievement.</p>
    </section>
    <section class="container text-dark" >
        <div class="row text-center">
            <div class="col-lg"data-aos="fade-right" data-aos-duration="3000">
                <div class="bg-white rounded p-3 pt-5 shadow">
                <i class="bi bi-journals fs-1 text-danger"></i>
                <h3 class="mt-2 mb-0">Course Accessibilty</h3>
                <p class="small p-4 pt-2">Select a suitable course from the vast area of other coursess and access it anytime and from anywhere.</p>
            </div></div>
            <div class="col-lg" data-aos="flip-up" data-aos-duration="3000">
                <div class="bg-white rounded p-3 pt-5 shadow">
                <i class="bi bi-headphones fs-1 fg2"></i>
                <h3 class="mt-2 mb-0">Schedule learning</h3>
                <p class="small py-4 pt-2">Learn at whatever and whenever at your suitable time and place. Get a part-time study degree.</p>
            </div></div>
            <div class="col-lg" data-aos="fade-left" data-aos-duration="3000">
                <div class="bg-white rounded p-3 pt-5 shadow">
                <i class="bi bi-laptop fs-1 text-info"></i>
                <h3 class="mt-2 mb-0">Practical learning</h3>
                <p class="small py-4 pt-2">Interact yourself with real-world while doing the real-world project and other things to master your skills.</p>
            </div></div>
        </div>
    </section>
</div>

    <section class="text-center pt-5  mt-5 container">
        <h1 class="fg1"> Our Blog </h1>
        <p >Read some of the words and know what skilled people work or what technology would become <br> revolutionary for the world.</p>

<div class="row  mt-5 text-justify">
<?php $result=$conn->query("Select * from article a, category c where a.category=c.category_id order by article_id DESC limit 3");
while($row=$result->fetch_assoc()){ ?>
<div class="col-lg-4" data-aos="zoom-out" data-aos-duration="3000">
<div class="card">
<img src="admin/<?php echo $row['article_image']; ?>" class="card-img-top" alt="..." height="300px">
<div class="card-body">
<div class='d-flex justify-content-between mb-2 small'>
<span class='p-1 px-2 bg2'> <i class="bi bi-calendar"></i> &nbsp; <?php echo substr($row['added_date'],0,10); ?></span>    
<span class='p-1 px-2 bg2'><?php echo $row['category_name']; ?></span></div>
<p class="card-title fw-bold"><?php echo $row['article_title']; ?></p>
<p class="card-text mb-3 small"><?php echo substr($row['article_subtitle'],0,180); ?></p>
<a href="article.php?id=<?php echo $row['article_id']; ?>" class="btn btn-dark bg1 small">Read Full Article</a>
</div>
</div>
</div>
<?php  } ?>
</div>

    </section>
</main>

<?php include 'footer.php' ?>
