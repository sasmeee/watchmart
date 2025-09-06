<?php
$business_email = "contact@watchmart.lk";
$phone = "+94 77 123 4567";
$address = "No. 45, Galle Road, Colombo 03, Sri Lanka";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Contact us - WatchMart</title>
    <link rel="stylesheet" href="styles/globals.css">
    <link rel="stylesheet" href="styles/contact.css">
</head>
<body>
    <?php include './components/navbar.php' ?>

    <main>
            <section class="contact-section">
        <h2>Contact Us</h2>
        <p class="subtitle">We’re here to help! Reach us anytime.</p>

        <div class="contact-cards">
            <div class="card">
                <div class="icon">📍</div>
                <h3>Our Address</h3>
                <p><?php echo $address; ?></p>
            </div>

            <div class="card">
                <div class="icon">📧</div>
                <h3>Email Us</h3>
                <p><a href="mailto:<?php echo $business_email; ?>"><?php echo $business_email; ?></a></p>
            </div>

            <div class="card">
                <div class="icon">📞</div>
                <h3>Call Us</h3>
                <p><a href="tel:<?php echo $phone; ?>"><?php echo $phone; ?></a></p>
            </div>
        </div>

        <div class="map-container">
            <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d6336.337861272024!2d79.847049!3d6.906579!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ae2596f1d54a4b9%3A0xbfd1b1afcd52d3e2!2sGalle%20Rd%2C%20Colombo%2003%2C%20Sri%20Lanka!5e0!3m2!1sen!2slk!4v1693950000000!5m2!1sen!2slk" 
                width="100%" height="300" style="border:0;" allowfullscreen="" loading="lazy">
            </iframe>
        </div>
    </section>
    </main>

    <?php include './components/footer.php' ?>
</body>
</html>