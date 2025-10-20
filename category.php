<?php
// category.php
require_once 'includes/database.php';
require_once 'includes/functions.php';

if (!isset($_GET['slug'])) {
    header('Location: index.php');
    exit;
}

$slug = $_GET['slug'];
$category = getCategoryBySlug($slug);

if (!$category) {
    header('Location: index.php');
    exit;
}

$recipes = getRecipesByCategory($category['id']);
$pageTitle = $category['title'] . " Recipes";

include 'includes/header.php';
?>



    <section class="py-5">
    <div class="container px-5 my-5">
        <div class="row gx-5 justify-content-center">
            <div class="col-lg-8 col-xl-6">
                <div class="text-center">
                    <h2 class="fw-bolder"><?php echo ucwords($pageTitle); ?></h2>
                    <p class="lead fw-normal text-muted mb-5">
                        Explore  delicious <?php echo $category['title']; ?> recipes below
                    </p>
                </div>
            </div>
        </div>

        <div class="row gx-4 gy-4">
            <?php foreach ($recipes as $recipe): 
                $slug = $recipe['slug'];
            ?>
            <div class="col-6 col-md-4 col-lg-3 d-flex justify-content-center">
                <div class="card h-100  border-0 text-center">
                    <a href="/recipe/<?php echo $slug; ?>" class="d-block mx-auto mt-3">
                        <img class="rounded-circle img-fluid"
                             src="/assets/images/<?php echo $recipe['image']; ?>"
                             alt="<?php echo htmlspecialchars($recipe['title']); ?>"
                             style="width: 100%; height: 200px; object-fit: cover;">
                    </a>
                    <div class="card-body">
                        <h5 class="card-title mb-3"><?php echo ucwords($recipe['title']); ?></h5>
                        <a href="/recipe/<?php echo $slug; ?>" class="btn btn-primary">
                            View Recipe
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>




<?php include 'includes/footer.php'; ?>