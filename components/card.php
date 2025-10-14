<?php 
include './inc/data.php';
?>
<!-- Cards -->
 <h4 class="text-center ">SCHOOL LIBRARY</h4>

 
<div class="d-flex gap-5 py-5 text-center justify-content-center">
    
<?php
foreach ($book as $id => $books) {
?>
<div class="card" style="width: 18rem;">
  <img src="./Img/<?php echo $books['image']; ?>" class="card-img-top" alt="...">
  <div class="card-body">
    <h5 class="card-title"><?php echo $books['title']; ?></h5>
    <p class="card-text"><?php echo $books['book']; ?></p>
    <a href="details.php?id=<?= $id?>" class="btn btn-primary">more books</a>
  </div>
</div>
<?php } ?>
</div>