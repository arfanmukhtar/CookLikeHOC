<?php
require_once 'includes/database.php';
require_once 'includes/functions.php';

// Page SEO
$pageTitle = "Chinese & Asian Home Cooking Recipes From Our Blog";
$pageDescription = "Explore our collection of easy-to-follow Chinese & Asian home cooking recipes. Search by keywords or filter by categories to find the perfect dish for any occasion.";

// Get categories
$categories = getCategories();

// Pagination and filters
$limit = 6; // blogs per page
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$page = max($page, 1);
$offset = ($page - 1) * $limit;

// Search & category filters
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$catId = isset($_GET['category']) ? trim($_GET['category']) : '';

// Get blogs
$latestBlogs = getBlogsFiltered($search, $catId, $limit, $offset);
$totalBlogs = getBlogsCount($search, $catId);
$totalPages = ceil($totalBlogs / $limit);

include 'includes/header.php';
?>

<!-- Header -->
<header class="py-5 bg-light">
    <div class="container px-5">
        <div class="row gx-5 align-items-center justify-content-center">
            
        </div>
    </div>
</header>

<!-- Search & Category Filters -->
<section class="py-4 bg-white border-bottom">
    <div class="container px-5">
        <form method="GET" class="row g-3 align-items-center">
            <div class="col-md-6">
                <input type="text" name="search" class="form-control" placeholder="Search recipes... " value="<?php echo htmlspecialchars($search); ?>">
            </div>
            <div class="col-md-4">
                <select name="category" class="form-select">
                    <option value="">All Categories</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo $cat['id']; ?>" <?php if($catId == $cat['id']) echo 'selected'; ?>>
                            <?php echo $cat['title']; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">Filter</button>
            </div>
        </form>
    </div>
</section>

<!-- Blog Preview Section -->
<section id="blogs" class="py-5">
    <div class="container px-5 my-5">
        <div class="row gx-5 justify-content-center mb-4">
            <div class="col-lg-8 col-xl-6 text-center">
                <h2 class="fw-bolder">From Our Blog</h2>
                <p class="lead fw-normal text-muted">
                    Discover simple, everyday recipes and cooking tips for delicious Chinese and Asian home-style food on our blog.
                </p>
            </div>
        </div>

        <div class="row gx-5">
    <?php if (!empty($latestBlogs)) : ?>
        <?php foreach ($latestBlogs as $blog): 
            $slug = $blog['slug'];

            // Image handling
            $blogImagePath = $_SERVER['DOCUMENT_ROOT'] . "/assets/images/" . $blog['image'];
            if (!empty($blog['image']) && file_exists($blogImagePath)) {
                $blogImage = "/assets/images/" . $blog['image'];
            } else {
                $blogImage = "/assets/no-image.jpg";
            }

            // Short description (limit to 100 chars)
            $description = !empty($blog['description']) ? strip_tags($blog['description']) : "No description available.";
            $shortDesc = strlen($description) > 100 ? substr($description, 0, 100) . "..." : $description;

            $descriptionText = strip_tags($blog['description']);
            $wordCount = str_word_count($descriptionText);
            $minutesRead = max(1, ceil($wordCount / 200)); // at least 1 minute

        ?> 
        <div class="col-lg-4 mb-5">
            <div class="card h-100 shadow border-0">
                <!-- Image with fixed height and object-fit to maintain uniformity -->
                <img class="card-img-top" src="<?php echo $blogImage; ?>" alt="<?php echo htmlspecialchars($blog["title"]); ?>" style="height: 220px; object-fit: cover;" />
                
                <div class="card-body p-4">
                    <div class="badge bg-primary bg-gradient rounded-pill mb-2">
                        <?php echo $blog['category_name'] ?? 'News'; ?>
                    </div>
                    <a class="text-decoration-none link-dark stretched-link" href="<?php echo "/blog/" . $slug; ?>">
                        <h5 class="card-title mb-3"><?php echo $blog["title"]; ?></h5>
                    </a>
                    <p class="card-text"><?php echo $shortDesc; ?></p>
                </div>

                <div class="card-footer p-4 pt-0 bg-transparent border-top-0">
                    <div class="d-flex align-items-end justify-content-between">
                        <div class="d-flex align-items-center">
                            <div class="small text-muted">
                                <?php echo date('D, M d, Y', strtotime($blog['created_at'])); ?> &middot; <?php echo $minutesRead + (rand(0,2)); ?> min read
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="col-12 text-center">
            <p class="text-muted">No blogs found for your search or category filter.</p>
        </div>
    <?php endif; ?>
</div>


        <!-- Pagination -->
       <?php if ($totalPages > 1): ?>
<nav aria-label="Blog pagination">
    <ul class="pagination justify-content-center mt-4">

        <?php 
        $range = 2; // number of pages to show around current page
        $showItems = ($range * 2) + 1;

        // Previous button
        if ($page > 1):
        ?>
        <li class="page-item">
            <a class="page-link" href="?<?php $q = $_GET; $q['page'] = $page-1; echo http_build_query($q); ?>">&laquo;</a>
        </li>
        <?php endif; ?>

        <?php
        for ($i = 1; $i <= $totalPages; $i++) {
            if ($i == 1 || $i == $totalPages || ($i >= $page - $range && $i <= $page + $range)) {
                if ($i == $page) {
                    echo '<li class="page-item active"><span class="page-link">'.$i.'</span></li>';
                } else {
                    echo '<li class="page-item"><a class="page-link" href="?'.http_build_query(array_merge($_GET,['page'=>$i])).'">'.$i.'</a></li>';
                }
            } elseif ($i == $page - $range - 1 || $i == $page + $range + 1) {
                echo '<li class="page-item disabled"><span class="page-link">…</span></li>';
            }
        }
        ?>

        <!-- Next button -->
        <?php if ($page < $totalPages): ?>
        <li class="page-item">
            <a class="page-link" href="?<?php $q = $_GET; $q['page'] = $page+1; echo http_build_query($q); ?>">&raquo;</a>
        </li>
        <?php endif; ?>

    </ul>
</nav>
<?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
