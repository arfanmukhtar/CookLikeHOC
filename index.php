<?php
// index.php
require_once 'includes/database.php';
require_once 'includes/functions.php';

$pageTitle = "Chinese & Asian Home Cooking";
$categories = getCategories();

include 'includes/header.php';
?>

  <!-- Header-->
            <header class="py-5">
                <div class="container px-5">
                    <div class="row gx-5 align-items-center justify-content-center">
                        <div class="col-lg-8 col-xl-7 col-xxl-6">
                            <div class="my-5 text-center text-xl-start" >
                                <h1 class="display-5 fw-bolder  mb-2">Cook like Lao Xiang Ji is Everyday Chinese & Asian Home Cooking</h1>
                                <p class="lead fw-normal text-dark-50 mb-4"> Craving authentic Chinese and Asian flavors? Discover easy-to-follow, simple recipes for delicious home-style meals. Perfect for beginners and busy cooks alike.</p>
                                <div class="d-grid gap-3 d-sm-flex justify-content-sm-center justify-content-xl-start">
                                    <a class="btn btn-primary btn-lg px-4 me-sm-3" href="#features">View All Categories</a>
                                    <!-- <a class="btn btn-outline-light btn-lg px-4" href="#!">Learn More</a> -->
                                </div>
                            </div>
                        </div>
                        <div style="margin-top:30px" class="col-xl-5 col-xxl-6 d-none d-xl-block text-center"><img class="img-fluid rounded-3 my-5" src="assets/homepage.jpg" alt="..." /></div>
                    </div>
                </div>
            </header>




<section class="py-5">
    <div class="container px-5 my-5">
        <div class="row gx-5 justify-content-center">
            <div class="col-lg-8 col-xl-6">
                <div class="text-center">
                    <h2 class="fw-bolder">Our Recipe Categories</h2>
                    <p class="lead fw-normal text-muted mb-5">
                        Explore our delicious collections of simple, everyday Chinese and Asian recipes.
                    </p>
                </div>
            </div>
        </div>

        <div class="row gx-4 gy-4 justify-content-center">
            <?php foreach ($categories as $category): 
                $slug = $category['slug'];
            ?> 
            <div class="col-6 col-md-4 col-lg-2 d-flex justify-content-center">
                <a href="category/<?php echo $slug; ?>" 
                   class="d-flex align-items-center justify-content-center text-center 
                          text-decoration-none bg-light shadow rounded-circle 
                          border border-2 border-primary"
                   style="width:150px; height:150px;">
                    <span class="fw-bold text-dark px-2">
                        <?php echo ucwords($category['title']); ?>
                    </span>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>






<?php 
$latestBlogs = getBlogsLatest();
?>


<!-- Blog preview section-->
            <section class="py-5">
                <div class="container px-5 my-5">
                    <div class="row gx-5 justify-content-center">
                        <div class="col-lg-8 col-xl-6">
                            <div class="text-center">

                                <h2 class="fw-bolder">From Our Blog</h2>
                                <p class="lead fw-normal text-muted mb-5">
    Discover simple, everyday recipes and cooking tips for delicious Chinese and Asian home-style food on our blog.</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row gx-5">
                         <?php foreach ($latestBlogs as $blog): 
                        $slug = $blog['slug'];
                    ?> 
                        <div class="col-lg-4 mb-5">
                            <div class="card h-100 shadow border-0">
                                <img class="card-img-top"  src="/cookwithjxl/assets/images/<?php echo $blog['image']; ?>" alt="<?php echo $blog["title"]; ?>" />
                                <div class="card-body p-4">
                                    <div class="badge bg-primary bg-gradient rounded-pill mb-2">News</div>
                                    <a class="text-decoration-none link-dark stretched-link" href="<?php echo "/blog/" . $slug; ?>"><h5 class="card-title mb-3"><?php echo $blog["title"]; ?></h5></a>
                                    </div>
                                <div class="card-footer p-4 pt-0 bg-transparent border-top-0">
                                    <div class="d-flex align-items-end justify-content-between">
                                        <div class="d-flex align-items-center">
                                            <div class="small">
                                                <div class="fw-bold">Leo Ji</div>
                                                <div class="text-muted"><?php echo  date('D, M d, Y' , strtotime($blog['created_at'])); ?> &middot; 6 min read</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php  endforeach;?>
                       
                    </div>
                    <!-- Call to action-->
                  
                </div>
            </section>


          

<?php include 'includes/footer.php'; ?>