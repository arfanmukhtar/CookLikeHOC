<?php
// includes/functions.php
function getAdContent() {
    return '
    <div class="ad-sidebar">
        <h3>Special Offer</h3>
        <p>Get 20% off on cooking utensils!</p>
        <a href="#" class="ad-link">Shop Now</a>
    </div>
    ';
}

function truncateText($text, $length = 100) {
    if (strlen($text) > $length) {
        $text = substr($text, 0, $length) . '...';
    }
    return $text;
}
?>