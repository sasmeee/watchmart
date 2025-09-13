<!DOCTYPE html>
<html lang="en">

<head>
    <title>Contact us - WatchMart</title>
    <link rel="stylesheet" href="styles/globals.css">
    <link rel="stylesheet" href="styles/form.css">
    <link rel="stylesheet" href="styles/button.css">
    <link rel="stylesheet" href="styles/contact.css">
    <link rel="stylesheet" href="styles/card.css">
</head>

<body>
    <?php include './components/navbar.php' ?>

    <main>
        <div class="contact-grid">
            <div></div>

            <div class="contact-container">
                <div class="contact-header">
                    <h1>Contact us</h1>
                    <p>If you have any questions, feel free to reach out to us!</p>
                </div>

                <div class="contact-content">
                    <div class="card contact-form">
                        <form method="POST" action="./actions/contact-us.php" class="form-content">
                            <label for="name">Full Name</label>
                            <input type="text" id="name" name="name" placeholder="Enter your name" required>

                            <label for="email">Email</label>
                            <input type="email" id="email" name="email" placeholder="Enter your email" required>

                            <label for="message">Message</label>
                            <textarea id="message" name="message" rows="10" placeholder="Enter your message" required></textarea>

                            <button type="submit" class="btn btn-primary">Send Message</button>
                        </form>
                    </div>
                    <div class="card contact-map">
                        <div class="contact-header">
                            <h2>Find Us at Our Store Location</h2>
                        </div>
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d6336.337861272024!2d79.847049!3d6.906579!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ae2596f1d54a4b9%3A0xbfd1b1afcd52d3e2!2sGalle%20Rd%2C%20Colombo%2003%2C%20Sri%20Lanka!5e0!3m2!1sen!2slk!4v1693950000000!5m2!1sen!2slk"
                            width="100%" height="300" style="border:0;" allowfullscreen="" loading="lazy">
                        </iframe>
                    </div>
                </div>


            </div>

            <div></div>
        </div>
    </main>

    <?php include './components/footer.php' ?>
</body>

</html>