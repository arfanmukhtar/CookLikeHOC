<?php
require_once '../includes/database.php';
require_once '../includes/functions.php';
$pageTitle = "Cookie Policy - Chinese & Asian Home Cooking";

$categories = getCategories();
include '../includes/header.php';
?>

<header class="py-5 bg-light">
    <div class="container px-5"></div>
</header>

<section class="py-5">
    <div class="container px-5">
        <h1 class="mb-4">Cookie Policy</h1>
        <p>We use cookies to ensure you get the best experience on our website. Cookies help us improve site performance, analyze traffic, and provide relevant content.</p>
        <p>You can accept cookies using the banner at the bottom of the page. You may also disable cookies in your browser settings, but some features may not function properly.</p>
    </div>
</section>

<?php include '../includes/footer.php'; ?>
