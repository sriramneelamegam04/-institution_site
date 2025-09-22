<!DOCTYPE html>
<html lang="en">

<head>
    <?php include 'head.php' ?>
</head>

<body>
    <?php include 'header.php' ?>

    <!-- Breadcrumb Section -->
    <section class="breadcrump-section">
        <div class="overlay"></div>
        <div class="container-fluid h-100 d-flex align-items-center">
            <div class="breadcrumb-content px-5">
                <ul class="breadcrumb mb-0">
                    <li><a href="index.php">Home</a></li>
                    <li><span class="mx-2">></span></li>
                    <li>Curriculum in Action</li>
                </ul>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="contact-section">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">Contact</h2>
            </div>
            <div class="row">
                <!-- Contact Form -->
                <div class="col-lg-6 col-12">
                    <form action="#" class="contact-form row">
                        <div class="col-12 mb-3">
                            <input type="text" name="name" class="form-control" placeholder="Name" required>
                        </div>
                        <div class="col-md-6 col-12 mb-3">
                            <input type="email" name="email" class="form-control" placeholder="Email" required>
                        </div>
                        <div class="col-md-6 col-12 mb-3">
                            <input type="text" name="phone" class="form-control" placeholder="Phone" required>
                        </div>
                        <div class="col-md-6 col-12 mb-3">
                            <input type="text" name="city" class="form-control" placeholder="City">
                        </div>
                        <div class="col-md-6 col-12 mb-3">
                            <input type="text" name="zip" class="form-control" placeholder="Zip Code">
                        </div>
                        <div class="col-12 mb-3">
                            <textarea name="message" rows="4" class="form-control" placeholder="Your Message"></textarea>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="contact-submit">Submit</button>
                        </div>
                    </form>
                </div>

                <!-- Google Map and Contact Info -->
                <div class="col-lg-6 col-12 mt-4 mt-lg-0">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3928.31381162603!2d78.771991075079!3d10.073352490035814!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3b0067fae7e9cff7%3A0x4708481a066012af!2sQ%20Ads%20-%20Digital%20Marketing%20Agency!5e0!3m2!1sen!2sin!4v1748504150494!5m2!1sen!2sin"
                        allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>

                    <div class="address-detail mt-4 mb-2">
                        <i class="bi bi-geo-alt me-2"></i>22, Periyar Silai, Karaikudi - 622407.
                    </div>
                    <div class="address-detail mb-3">
                        <i class="bi bi-telephone-plus me-2"></i>+91 88382 02508
                    </div>
                    <p class="text-uppercase mt-3 mb-2">Find us on</p>
                    <ul class="contact-media">
                        <li><a><i class="bi bi-facebook"></i></a></li>
                        <li><a><i class="bi bi-whatsapp"></i></a></li>
                        <li><a><i class="bi bi-instagram"></i></a></li>
                        <li><a><i class="bi bi-threads"></i></a></li>
                        <li><a><i class="bi bi-twitter-x"></i></a></li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <?php include 'footer.php'; ?>
</body>

</html>