<?php
require_once '../includes/database.php';
require_once '../includes/functions.php';
$pageTitle = "Privacy Policy - Chinese & Asian Home Cooking";

$categories = getCategories();
include '../includes/header.php';
?>

<!-- Header -->
<header class="py-5 bg-light">
    <div class="container px-5"></div>
</header>

<section class="py-5">
    <div class="container px-5">
        <h1 class="mb-4">Privacy Policy</h1>
        <p>Your privacy is important to us. We collect only necessary information to improve your experience on our website. We do not sell or share your personal information with third parties.</p>
        <p>We use cookies to enhance website functionality and user experience. You can manage your preferences using the cookie consent notice at the bottom of the page.</p>
    </div>
</section>

<?php include '../includes/footer.php'; ?>
