<?php include 'includes/header.php'; ?>

<div class="container my-5">
    <h1 class="text-center mb-5" style="color: var(--gaming-accent);">Contact Us</h1>

    <div class="row g-5">
        <div class="col-lg-6">
            <div class="contact-card p-4">
                <h3>Get In Touch</h3>
                <div class="mb-4">
                    <h5 class="text-light">📧 Email</h5>
                    <p class="text-secondary">support@gamehubstore.com</p>
                </div>
                <div class="mb-4">
                    <h5 class="text-light">📞 Phone</h5>
                    <p class="text-secondary">(555) 123-GAME</p>
                </div>
                <div class="mb-4">
                    <h5 class="text-light">📍 Address</h5>
                    <p class="text-secondary">123 Gaming Street<br>Gamer City, GC 12345</p>
                </div>
                <div class="mb-4">
                    <h5 class="text-light">⏰ Hours</h5>
                    <p class="text-secondary">Mon-Fri: 9AM - 8PM<br>Sat-Sun: 10AM - 6PM</p>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <form>
                <div class="contact-card p-4">
                    <h3>Send Message</h3>
                    <div class="mb-3">
                        <input type="text" class="form-control" placeholder="Your Name">
                    </div>
                    <div class="mb-3">
                        <input type="email" class="form-control" placeholder="Your Email">
                    </div>
                    <div class="mb-3">
                        <textarea class="form-control" rows="5" placeholder="Your Message"></textarea>
                    </div>
                    <button type="submit" class="btn contact-btn">
                        Send Message
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>