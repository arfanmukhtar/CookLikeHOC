<?php
require_once '../includes/database.php';
require_once '../includes/functions.php';
$pageTitle = "About Us - Chinese & Asian Home Cooking";

$categories = getCategories();
include '../includes/header.php';
?>


<!-- Header -->
<header class="py-5 bg-light">
    <div class="container px-5">
        <div class="row gx-5 align-items-center justify-content-center">
            
        </div>
    </div>
</header>

<section class="py-5">
    <div class="container px-5">
        <h1 class="mb-4">About Us</h1>
        <p>Welcome to Cook Like Lao Xiang Ji! We are passionate about bringing authentic Chinese and Asian home cooking recipes to your kitchen. Our mission is to make cooking easy, fun, and delicious for everyone.</p>
        <p>We share step-by-step recipes, tips, and culinary inspiration to help you master the flavors of Asia right at home.</p>
    </div>
</section>

<?php include '../includes/footer.php'; ?>
