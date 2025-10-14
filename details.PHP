<?php
include './inc/header.php';
?>

<?php
include './inc/data.php';
?>

<?php
include './components/nav.php';

$id = $_GET['id'];
$books = $book[$id];

?>

<div class="container py-5">
    <div class="row">
        <!--  Images -->
        <div class="col-md-6 mb-4">
            <div class="card">
                <img src="./Img/<?php echo $books['image']; ?>" class="card-img-top" alt=" Image">
            </div>
        </div>

        <!--  Details -->
        <div class="col-md-6">
            <h1 class="h2 mb-3"><?php echo $books['title']; ?></h1>



            <p class="mb-4"><?php echo $books['book']; ?></p>


            <!-- Quantity -->
            <div class="mb-4">
                <div class="d-flex align-items-center">
                    <label class="me-2">Id Num:</label>
                    <select class="form-select w-auto">
                        <option><?= $id ?></option>
                    </select>
                </div>
            </div>

            <!-- Actions -->
            <div class="d-grid gap-2">
   <a href="./index.php" class="btn btn-primary">GO to Library </a>
                <button class="btn btn-outline-secondary" type="button">
                    <i class="far fa-heart me-2"></i>Back To Home
                </button>
            </div>

        </div>
    </div>
</div>


<?php
include './inc/footer.php';
?>