<?php include 'header.php' ?>
<?php $result=$conn->query("Select * from article a, category c where a.category=c.category_id and article_id='$_GET[id]'");
$row=$result->fetch_assoc();?>
<section class="banner">
    <div>
        <h4><?php echo $row['article_title']; ?></h4>
        <p><a href="index.php">Home </a> <i class="bi bi-caret-right"></i> Article</p>
    </div>
</section>
<main class="container py-5">
<h1><?php echo $row['article_title']; ?></h1>
<p><?php echo $row['article_subtitle']; ?></p>
<img src="admin/<?php echo $row['article_image']; ?>" class="w-75 border p-2" alt="..." height="550px">
<div class='my-3 small'>
<span class='p-1 px-2 bg2'> <i class="bi bi-calendar"></i> &nbsp; Published On :<?php echo substr($row['added_date'],0,10); ?></span>    
<span class='p-1 px-2 bg2'> Category : <?php echo $row['category_name']; ?></span></div>

<div class='mt-3'>
    <?php echo $row['content']; ?>
</div>
</main>

<?php include 'footer.php' ?>