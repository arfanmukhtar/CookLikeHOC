<?php
require_once 'includes/database.php';
require_once 'includes/functions.php';
// Get blog by slug
$slug = isset($_GET['slug']) ? $_GET['slug'] : '';
$blog = getBlogBySlug($slug);


$pageTitle = $blog['title'];
$pageDescription = "Explore our collection of easy-to-follow Chinese & Asian home cooking recipes. Search by keywords or filter by categories to find the perfect dish for any occasion.";



$descriptionText = strip_tags($blog['description']);
$wordCount = str_word_count($descriptionText);
$minutesRead = max(1, ceil($wordCount / 200)); // at least 1 minute

if (!$blog) {
    header("HTTP/1.0 404 Not Found");
    echo "Blog not found.";
    exit;
}

// Top image fallback
$blogImagePath = $_SERVER['DOCUMENT_ROOT'] . "/assets/images/" . $blog['image'];
if (!empty($blog['image']) && file_exists($blogImagePath)) {
    $blogImage = "/assets/images/" . $blog['image'];
} else {
    $blogImage = "/assets/no-image.jpg";
}

// Related blogs (same category, limit 6)
$relatedBlogs = getRelatedBlogs($blog['id'], $blog['category_id'], 6);

include 'includes/header.php';
?>

<!-- Header -->
<header class="py-5 bg-light">
    <div class="container px-5">
        <div class="row gx-5 align-items-center justify-content-center">
            
        </div>
    </div>
</header>


<!-- Blog Top Section -->
<section class="py-5 bg-light">
    <div class="container px-5">
        <div class="row gx-5">
            <div class="col-lg-8">
                <h1 class="fw-bolder mb-3"><?php echo htmlspecialchars($blog['title']); ?></h1>
                <div class="text-muted mb-3">
                     <?php echo date('D, M d, Y', strtotime($blog['created_at'])); ?> &middot; <?php echo $minutesRead; ?> min read
                </div>
                <img src="<?php echo $blogImage; ?>" alt="<?php echo htmlspecialchars($blog['title']); ?>" class="img-fluid mb-4" style="width:100%; max-height:400px; object-fit:cover;">
                
                <!-- Blog Content -->
                <div class="mb-4">
                    <p><?php echo nl2br($blog['description']); ?></p>
                </div>

                <?php if(!empty($blog['content_zh'])): ?>
                <div class="mb-4">
                    <h4>中文</h4>
                    <p><?php echo nl2br($blog['content_zh']); ?></p>
                </div>
                <?php endif; ?>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <div class="sticky-top" style="top: 80px;">
                    <h5 class="mb-3">Sponsored</h5>
                    <div class="mb-3">
                        <img src="/assets/ads/ad1.jpg" class="img-fluid mb-2" alt="Ad 1">
                        <p class="small text-muted">Buy the best woks for your home cooking!</p>
                    </div>
                    <div class="mb-3">
                        <img src="/assets/ads/ad2.jpg" class="img-fluid mb-2" alt="Ad 2">
                        <p class="small text-muted">Premium soy sauce for authentic flavors.</p>
                    </div>
                    <div class="mb-3">
                        <img src="/assets/ads/ad3.jpg" class="img-fluid mb-2" alt="Ad 3">
                        <p class="small text-muted">Check out our new recipe ebook!</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Related Blogs -->
        <?php if(!empty($relatedBlogs)): ?>
        <div class="mt-5">
            <h3 class="fw-bolder mb-4">Related Recipes</h3>
            <div class="row gx-5">
                <?php foreach($relatedBlogs as $rBlog): 
                    $rSlug = $rBlog['slug'];
                    $rImagePath = $_SERVER['DOCUMENT_ROOT'] . "/cookwithjxl/assets/images/" . $rBlog['image'];
                    if (!empty($rBlog['image']) && file_exists($rImagePath)) {
                        $rImage = "/cookwithjxl/assets/images/" . $rBlog['image'];
                    } else {
                        $rImage = "/cookwithjxl/assets/no-image.jpg";
                    }
                ?>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow border-0">
                        <img src="<?php echo $rImage; ?>" class="card-img-top" style="height:180px; object-fit:cover;" alt="<?php echo htmlspecialchars($rBlog['title']); ?>">
                        <div class="card-body">
                            <a href="/blog/<?php echo $rSlug; ?>" class="text-decoration-none link-dark">
                                <h6 class="card-title"><?php echo $rBlog['title']; ?></h6>
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
