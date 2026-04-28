<?php include 'header.php' ?>

<section class="banner">
    <div>
        <h1>Blog </h1>
        <p><a href="index.php">Home </a> <i class="bi bi-caret-right"></i> Blog</p>
    </div>
</section>
<main class="container py-5">

<div class="row  mt-5 text-justify">
<?php $result=$conn->query("Select * from article a, category c where a.category=c.category_id 
order by article_id DESC ");
while($row=$result->fetch_assoc()){ ?>
<div class="col-lg-4 mb-3"  data-aos="zoom-out" data-aos-duration="3000">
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
</main>

<?php include 'footer.php' ?>