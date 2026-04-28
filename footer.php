<div class="footer-footer"></div>

<footer class="bg1">

 <section class="container py-5">
    <div class="row">
    <div class="col-md-4 py-5">
        <h1> <i class="bi bi-laptop fs-1 fg2"></i> GRO<span class='fg2'>W</span>ISE </h1>
        <p>We believe that education should be accessible, affordable, and engaging.</p>
    </div>
     <div class="col py-5">
        <h5>Quick Links</h5>
        <ul class="lh-lg">
        <li><a href="index.php" class="text-white">Home</a></li>
        <li><a href="about.php" class="text-white">About</a></li>
        <li><a href="blog.php" class="text-white">Blog</a></li>
        <li><a href="contact.php" class="text-white">Contact</a></li>
        <li><a href="signin.php" class="text-white">Register</a></li>
        <li><a href="signup.php" class="text-white">Login</a></li>
        </ul>
    </div>
     <div class="col py-5">
        <h5>Courses</h5>
        <ul class="lh-lg">
        <?php $result=$conn->query("Select * from category");
        while($row=$result->fetch_assoc()){ ?>
        <li><a href="courses.php?course=<?php echo $row['category_id']; ?>" class="text-white"><?php echo $row['category_name']; ?></a></li>
        <?php  } ?>  
        </ul>
    </div>
     <div class="col py-5">
        <h5>Contact Us</h5>
        <i class="bi bi-telephone-fill fg2 fw-bold fs-0"></i> Call <p> +91 92486 96587 </p>
        <i class="bi bi-envelope-at-fill fg2 fw-bold fs-0"></i> Email <p> info@growwise.com </p>
        <i class="bi bi-geo-alt-fill fg2 fw-bold fs-0"></i> Address <p> 23km,Amritsar,Punjab </p>
</div>
    
</div>
 </section>   
</footer>
<script src="assets/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
  AOS.init();
</script> 
</body>
</html>