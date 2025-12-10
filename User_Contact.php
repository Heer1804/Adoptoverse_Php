
<?php
include 'UHeader.php';
?>

<style>
.contact-section {
    background: #f9f9f9;
    padding: 60px 0;
}
.contact-card {
    background: #fff;
    border-radius: 18px;
    box-shadow: 0 6px 25px rgba(0,0,0,0.08);
    padding: 30px;
}
.contact-title {
    font-size: 2rem;
    font-weight: 700;
    color: #2e7d32;
    margin-bottom: 15px;
}
.contact-info p {
    font-size: 1rem;
    color: #444;
    margin-bottom: 8px;
}
.contact-info i {
    color: #2e7d32;
    margin-right: 10px;
}
.form-control {
    border-radius: 12px;
    padding: 12px;
    border: 1px solid #ccc;
}
.form-control:focus {
    border-color: #2e7d32;
    box-shadow: 0 0 0 0.2rem rgba(46,125,50,0.25);
}
.btn-submit {
    background: linear-gradient(135deg, #43a047, #2e7d32);
    border: none;
    padding: 12px 20px;
    border-radius: 25px;
    color: #fff;
    font-weight: 600;
    transition: all 0.3s ease;
}
.btn-submit:hover {
    background: linear-gradient(135deg, #388e3c, #1b5e20);
    transform: translateY(-2px);
    box-shadow: 0 6px 15px rgba(0,0,0,0.15);
}
</style>

<section class="contact-section">
    <div class="container">
        <div class="row justify-content-center mb-5 text-center">
            <div class="col-md-8">
                <h2 class="contact-title">📬 Contact Us</h2>
                <p>We'd love to hear from you! Whether you have a question about adoption, volunteering, or donations, we’re here to help.</p>
            </div>
        </div>

        <div class="row g-4">
            <!-- Contact Information -->
            <div class="col-md-5">
                <div class="contact-card h-100">
                    <h4 class="mb-3" style="color:#006400;">Get in Touch</h4>
                    <div class="contact-info">
                        <p><i class="fa fa-map-marker"></i> A 501 Pet Street, Green City, Surat</p>
                        <p><i class="fa fa-phone"></i> +91 9972882628</p>
                        <p><i class="fa fa-envelope"></i> info@petadoption.com</p>
                    </div>
                    <h5 class="mt-4" style="color:#006400;">Working Hours</h5>
                    <p>Mon - Fri: 9:00 AM - 6:00 PM</p>
                    <p>Sat: 10:00 AM - 4:00 PM</p>
                    <p>Sun: Closed</p>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="col-md-7">
                <div class="contact-card">
                    <form method="post">
                        <div class="mb-3">
                            <input type="text" name="name" class="form-control" placeholder="Your Name" required>
                        </div>
                        <div class="mb-3">
                            <input type="email" name="email" class="form-control" placeholder="Your Email" required>
                        </div>
                        <div class="mb-3">
                            <input type="text" name="subject" class="form-control" placeholder="Subject" required>
                        </div>
                        <div class="mb-3">
                            <textarea name="message" rows="5" class="form-control" placeholder="Your Message" required></textarea>
                        </div>
                        <button type="submit" class="btn-submit">📩 Send Message</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'UFooter.php'; ?>
