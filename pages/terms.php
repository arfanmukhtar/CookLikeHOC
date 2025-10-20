<?php
require_once '../includes/database.php';
require_once '../includes/functions.php';
$pageTitle = "Terms & Conditions - Chinese & Asian Home Cooking";

$categories = getCategories();
include '../includes/header.php';
?>

<header class="py-5 bg-light">
    <div class="container px-5"></div>
</header>

<section class="py-5">
    <div class="container px-5">
        <h1 class="mb-4">Terms & Conditions</h1>
        <p>By using our website, you agree to our terms and conditions. All content is for personal use and should not be copied or redistributed without permission.</p>
        <p>We reserve the right to modify these terms at any time. Continued use of the site implies acceptance of updated terms.</p>
    </div>
</section>

<?php include '../includes/footer.php'; ?>
