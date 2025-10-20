 <section class="py-5">
                <div class="container px-5 my-5">
                    <aside class="bg-primary bg-gradient rounded-3 p-4 p-sm-5 mt-5">
                        <div class="d-flex align-items-center justify-content-between flex-column flex-xl-row text-center text-xl-start">
                            <div class="mb-4 mb-xl-0">
                                <div class="fs-3 fw-bold text-white">Get Weekly Simple Asian Recipes & Cooking Tips</div>
                                <div class="text-white-50">     Sign up for our newsletter to receive the latest simple Chinese home food recipes and updates straight to your inbox.</div>
                            </div>
                            <div class="ms-xl-4">
                                <div class="input-group mb-2">
                                    <input class="form-control" id="email-input"  type="text" placeholder="Email address..." aria-label="Email address..." aria-describedby="button-newsletter" />
                                    <button class="btn btn-outline-light" id="button-newsletter" type="button">Sign up</button>
                                </div>
                                <div id="message-area" class="small text-white-50">We care about privacy, and will never share your data.</div>
                            </div>
                        </div>
                    </aside>
                </div>
            </section>


            

</main>
        <!-- Footer-->
        <footer class="bg-dark py-4 mt-auto">
            <div class="container px-5">
                <div class="row align-items-center justify-content-between flex-column flex-sm-row">
                    <div class="col-auto"><div class="small m-0 text-white">Copyright &copy; Your Website 2023</div></div>
                    <div class="col-auto">
                        <a class="link-light small" href="/privacy-policy">Privacy</a>
                        <span class="text-white mx-1">&middot;</span>
                        <a class="link-light small" href="/terms-conditions">Terms</a>
                        <span class="text-white mx-1">&middot;</span>
                        <a class="link-light small" href="/contact-us">Contact</a>
                    </div>
                </div>
            </div>
        </footer>
        <!-- Bootstrap core JS-->
        <script src="/js/bootstrap.bundle.min.js"></script>
        <!-- Core theme JS-->
        <script src="/js/scripts.js"></script>

          <script>
        document.getElementById('button-newsletter').addEventListener('click', async function() {
            const emailInput = document.getElementById('email-input');
            const messageArea = document.getElementById('message-area');
            const email = emailInput.value.trim();

            // Simple Email Validation
            if (!email || !email.includes('@') || !email.includes('.')) {
                messageArea.textContent = 'Please enter a valid email address.';
                messageArea.classList.remove('text-green-300');
                messageArea.classList.add('text-yellow-300');
                return;
            }

            // Show Loading State
            this.disabled = true;
            this.textContent = 'Sending...';
            messageArea.textContent = 'Subscribing you now...';
            messageArea.classList.remove('text-yellow-300', 'text-green-300');
            messageArea.classList.add('text-white');


            try {
                // AJAX Request using Fetch
                const response = await fetch('save_newsletter.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({ email: email })
                });

                const result = await response.json();

                if (response.ok && result.success) {
                    messageArea.textContent = result.message || 'Success! Check your inbox for your first recipe.';
                    messageArea.classList.remove('text-white');
                    messageArea.classList.add('text-green-300');
                    emailInput.value = ''; // Clear input on success
                } else {
                    throw new Error(result.message || 'Subscription failed due to a server error.');
                }

            } catch (error) {
                console.error('AJAX Error:', error);
                messageArea.textContent = error.message;
                messageArea.classList.remove('text-white', 'text-green-300');
                messageArea.classList.add('text-yellow-300');
            } finally {
                // Restore button state
                document.getElementById('button-newsletter').disabled = false;
                document.getElementById('button-newsletter').textContent = 'Sign up';
            }
        });
    </script>


<!-- Cookie Consent Alert -->
<div id="cookieConsent" class="position-fixed bottom-0 start-0 end-0 bg-dark text-white py-3 px-4 d-flex justify-content-between align-items-center" style="display:none; z-index:9999;">
    <div>
        This website uses cookies to ensure you get the best experience on our website.
    </div>
    <button id="acceptCookies" class="btn btn-primary btn-sm">Got it!</button>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    if(!localStorage.getItem('cookiesAccepted')) {
        document.getElementById('cookieConsent').style.display = 'flex';
    }

    document.getElementById('acceptCookies').addEventListener('click', function(){
        localStorage.setItem('cookiesAccepted', true);
        document.getElementById('cookieConsent').style.display = 'none';
    });
});
</script>


    </body>
</html>
