<?php
// recipe.php
require_once 'includes/database.php';
require_once 'includes/functions.php';

if (!isset($_GET['slug'])) {
    header('Location: index.php');
    exit;
}

$slug = $_GET['slug'];
$recipe = getRecipeBySlug($slug);

if (!$recipe) {
    header('Location: index.php');
    exit;
}

$pageTitle = $recipe['title'];

include 'includes/header.php';
?>

<section class="py-5">
    <div class="container px-5 my-5">
        <div class="row gx-5">
            
            <!-- Left Sidebar (Ads) -->
            <div class="col-lg-3 d-none d-lg-block">
                <div class="sticky-top" style="top: 100px;">
                    <!-- <div class="mb-4 p-3 bg-light border rounded text-center">
                        <p class="fw-bold">Ad Space</p>
                        <div style="height:250px; background:#e9ecef;"></div>
                    </div>
                    <div class="mb-4 p-3 bg-light border rounded text-center">
                        <p class="fw-bold">Ad Space</p>
                        <div style="height:250px; background:#e9ecef;"></div>
                    </div> -->
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-lg-6">
                <div class="text-center mb-5">
                    <h1 class="fw-bolder"><?php echo htmlspecialchars($recipe['title']); ?></h1>
                </div>

                <div class="mb-5">
                    <img class="img-fluid rounded-3 mb-4"
                         src="/cookwithjxl/assets/images/<?php echo $recipe['image']; ?>"
                         alt="<?php echo htmlspecialchars($recipe['title']); ?>" />
                </div>

                <div class="mb-5">
                    <!-- Render description as HTML -->
                    <div class="lead fw-normal text-muted text-start">
                        <?php echo $recipe['description']; ?>
                    </div>
                </div>

                <div class="recipe-meta row text-center">
                    <div class="col-4">
                        <div class="meta-label fw-bold">Prep Time</div>
                        <div class="meta-value"><?php echo $recipe['cook_time'] + 2  . ' min'; ?></div>
                    </div>
                    <div class="col-4">
                        <div class="meta-label fw-bold">Cook Time</div>
                        <div class="meta-value"><?php echo $recipe['cook_time'] . ' min'; ?></div>
                    </div>
                    <div class="col-4">
                        <div class="meta-label fw-bold">Difficulty</div>
                        <div class="meta-value"><?php echo $recipe['difficulty'] ?? 'N/A'; ?></div>
                    </div>
                </div>
            </div>

            <!-- Right Sidebar (Ads) -->
            <div class="col-lg-3 d-none d-lg-block">
                <!-- <div class="sticky-top" style="top: 100px;">
                    <div class="mb-4 p-3 bg-light border rounded text-center">
                        <p class="fw-bold">Ad Space</p>
                        <div style="height:250px; background:#e9ecef;"></div>
                    </div>
                    <div class="mb-4 p-3 bg-light border rounded text-center">
                        <p class="fw-bold">Ad Space</p>
                        <div style="height:250px; background:#e9ecef;"></div>
                    </div>
                </div> -->
            </div>

        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
