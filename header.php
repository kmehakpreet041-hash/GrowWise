<?php include 'connect.php' ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GrowWise</title>
        <link rel="stylesheet" href="./assets/css/bootstrap.min.css">
        <link rel="stylesheet" href="./assets/css/bootstrap-icons.min.css">
        <link rel="stylesheet" href="./assets/css/style.css">
       <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
</head>
<body>
<div class="row bg1 pt-3 justify-content-center">
<div class="col-lg-5">
<p class="">Embrace New Skills For Better Future</p>
</div>
<div class="col-lg-5 text-end">
<a href="" target="_blank" class="text-white text-decoration-none"><i class="bi bi-facebook"></i></a> &nbsp;&nbsp;
<a href="" target="_blank" class="text-white text-decoration-none"><i class="bi bi-twitter"></i></a> &nbsp;&nbsp;
<a href="" target="_blank" class="text-white text-decoration-none"><i class="bi bi-linkedin"></i></a> &nbsp;&nbsp;
<a href="" target="_blank" class="text-white text-decoration-none"><i class="bi bi-youtube"></i></a> &nbsp;&nbsp;
</div>
</div>
<div class="row justify-content-center">
    <div class="col-lg-4">
        <h1> <i class="bi bi-laptop fs-1 fg2"></i> GRO<span class='fg2'>W</span>ISE </h1>
    </div>
    <div class="col-lg-2 pt-2">
        <h6><i class="bi bi-telephone-fill fg2 fw-bold fs-0"></i> Call <p> +91 92486 96587 </p></h6>
    </div>
    <div class="col-lg-2 pt-2">
        <h6><i class="bi bi-envelope-at-fill fg2 fw-bold fs-0"></i> Email <p> info@growwise.com </p></h6>
    </div>
    <div class="col-lg-2 pt-2">
        <h6><i class="bi bi-geo-alt-fill fg2 fw-bold fs-0"></i> Address <p> 23km,Amritsar,Punjab </p></h6>
    </div>
</div>

 <nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container">
    <a class="navbar-brand" href="#"></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link" href="index.php">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="about.php">About</a>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Courses
          </a>
          <ul class="dropdown-menu">
          <?php $result=$conn->query("Select * from category");
          while($row=$result->fetch_assoc()){ ?>
          <li><a class="dropdown-item" href="courses.php?course=<?php echo $row['category_id']; ?>"><?php echo $row['category_name']; ?></a></li>
          <?php  } ?>
          </ul>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="blog.php">Blog</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="contact.php">Contact</a>
        </li>
      </ul>
    <ul class="navbar-nav ms-auto mb-2 mb-lg-0">    

<li class="nav-item">
<?php if(isset($_SESSION['user_id'])) { ?>
<a class="nav-link bg2" href="user/profile.php">Hi.  <?php echo $_SESSION['user_nm']?> !</a>

<?php } else if(isset($_SESSION['admin_id'])) { ?>
<a class="nav-link bg2" href="admin/dashboard.php">Admin Dashboard!</a>
<?php } else { ?>
<a class="nav-link bg2" href="signin.php">Register / Login</a>

<?php } ?>
</li>
</ul>
    </div>
  </div>
</nav>
