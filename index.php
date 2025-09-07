<!-- this is for the db connection -->
<?php include 'utils/db.php'; ?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>WatchMart</title>
  <link rel="stylesheet" href="styles/globals.css">
  <link href="css/bootstrap-4.4.1.css" rel="stylesheet" type="text/css">

  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #C0C0C0;
      display: flex;
      justify-content: center;
      padding: 20px;
    }

    .container {
      width: 1400px;
      height: 1350px;
      background: white;
      border: 2px solid #ccc;
      border-radius: 10px;
      padding: 15px;
      color: #800000;
      background-color: #ADD8E6;
    }

    /* Hero Section */
    .hero {
      display: flex;
      justify-content: space-between;
      align-items: center;
      border: 2px solid #ccc;
      border-radius: 100px;
      padding: 150px;
      margin-bottom: 20px;
      background-color: black;
    }

    .hero-text {
      font-size: 50px;
      font-weight: bold;
      color: red;
      align-content: flex-end;
    }

    .hero-image {
      width: 200px;
      height: 150px;
      border: 2px solid #ccc;
      border-radius: 10px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 12px;
      text-align: center;
    }

    /* Section Titles */
    .section-title {
      font-weight: bold;
      margin-bottom: 10px;
    }

    /* Content Boxes */
    .content-box {
      border: 2px solid #ccc;
      border-radius: 10px;
      height: 350px;
      margin-bottom: 20px;
      color: #000000;
    }
  </style>
</head>

<body>
  <?php include 'components/navbar.php' ?>

  <main>
    <div class="container">
      <!-- Hero Section -->
      <div class="hero">
        <div class="hero-text">GRAB YOUR DREAM WATCH NOW! <br>
        </div>
        <div class="hero-image"><img src="images/top-20.webp" width="300" height="300" alt="" />
        </div>
      </div>
    </div>

</main>

<?php include 'components/footer.php' ?>
<script src="js/jquery-3.4.1.min.js"></script>
<script src="js/popper.min.js"></script>
<script src="js/bootstrap-4.4.1.js"></script>
</body>

</html>