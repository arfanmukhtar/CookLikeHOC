<?php
require_once '../includes/database.php';
require_once '../includes/functions.php';

$pageTitle = "Contact Us - Chinese & Asian Home Cooking";
$categories = getCategories();
include '../includes/header.php';
?>

<section class="py-5">
    <div class="container px-5">
        <h1 class="mb-4">Contact Us</h1>
        <p>If you have questions, feedback, or suggestions, feel free to reach out to us using the form below.</p>

        <div id="contactAlert" class="alert d-none"></div>

        <form id="contactForm" class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Name</label>
                <input type="text" class="form-control" name="name" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Email</label>
                <input type="email" class="form-control" name="email" required>
            </div>
            <div class="col-12">
                <label class="form-label">Message</label>
                <textarea class="form-control" name="message" rows="5" required></textarea>
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary">Send Message</button>
            </div>
        </form>
    </div>
</section>

<script>
document.getElementById('contactForm').addEventListener('submit', function(e) {
    e.preventDefault(); // prevent default form submission

    const formData = new FormData(this);
    const alertBox = document.getElementById('contactAlert');

    fetch('contact-submit.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        alertBox.classList.remove('d-none', 'alert-success', 'alert-danger');
        if(data.success) {
            alertBox.classList.add('alert-success');
            alertBox.innerText = data.message;
            document.getElementById('contactForm').reset();
        } else {
            alertBox.classList.add('alert-danger');
            alertBox.innerText = data.message;
        }
    })
    .catch(err => {
        alertBox.classList.remove('d-none', 'alert-success');
        alertBox.classList.add('alert-danger');
        alertBox.innerText = "Something went wrong. Please try again later.";
    });
});
</script>

<?php include '../includes/footer.php'; ?>
