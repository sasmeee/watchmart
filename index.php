<!-- this is for the db connection -->
<?php include 'utils/db.php'; ?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content= "IE=edge">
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

      <!-- New Arrivals -->
      <div class="section">
        <div class="section-title">New Arrivals</div>
        <div class="content-box">
          <div class="row">
            <div class="col-md-3">
              <div class="card col-md-12"> <img class="card-img-top img-fluid" src="images/8.png" alt="Card image cap">
                <div class="card-body">
                  <h5 class="card-title">Datejust 41</h5>
                  <p class="card-text">&nbsp;</p>
                  <a href="https://zaeger.com.au/rolex-daytona-18k-rose-gold-oysterflex-rubber-strap-116515ln/"
                    class="btn btn-primary">Click here</a>
                </div>
              </div>
            </div>
            <div class="col-md-3">
              <div class="card col-md-12"> <img class="card-img-top" src="images/6.png" alt="Card image cap">
                <div class="card-body">
                  <h5 class="card-title">Datejust watch Oysterstee</h5>
                  <p class="card-text">&nbsp;</p>
                  <a href="https://www.reddit.com/r/rolex/comments/72nzh4/the_ultimate_guide_to_rolex_bracelets_bands_and/"
                    class="btn btn-primary">Click here</a>
                </div>
              </div>
            </div>
            <div class="col-md-3">
              <div class="card col-md-12"> <img class="card-img-top" src="images/5.png" alt="Card image cap">
                <div class="card-body">
                  <h5 class="card-title">Rolex GMT-Master II Stainless steel Black</h5>
                  <p class="card-text">&nbsp;</p>
                  <a href="https://everywatch.com/rolex/gmt-master-ii/126710/watch-15186242"
                    class="btn btn-primary">Click here</a>
                </div>
              </div>
            </div>
            <div class="col-md-3">
              <div class="card col-md-12"> <img class="card-img-top" src="images/12.png" alt="Card image cap">
                <div class="card-body">
                  <h5 class="card-title">Luxury Solid Stainless Steel Watch</h5>
                  <p class="card-text">.</p>
                  <a href="https://everywatch.com/rolex/116203/watch-15189129" class="btn btn-primary">Click here</a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Best Deals -->
      <div class="section">
        <div class="section-title">Best Deals</div>
        <div class="content-box">
          <div class="row">
            <div class="col-md-3">
              <div class="card col-md-12"> <img class="card-img-top" src="images/11.png" alt="Card image cap">
                <div class="card-body">
                  <h5 class="card-title">Chrono Chime watches</h5>
                  <p class="card-text">&nbsp;</p>
                  <a href="https://www.watchtime.in/articles/news/1343/omega-chrono-chime-new-watches"
                    class="btn btn-primary">Click here</a> 
                </div>
              </div>
            </div>
            <div class="col-md-3">
              <div class="card col-md-12"> <img class="card-img-top" src="images/10.png" alt="Card image cap">
                <div class="card-body">
                  <h5 class="card-title">Seamaster Planet Ocean watches</h5>
                  <p class="card-text">&nbsp;</p>
                  <a href="https://www.watches-of-switzerland.co.uk/Omega-Seamaster-Planet-Ocean-600M-Mens-43.5mm-Automatic-Co+Axial-Divers-Watch/p/17331284/"
                    class="btn btn-primary">Click here</a>
                </div>
              </div>
            </div>
            <div class="col-md-3">
              <div class="card col-md-12"> <img class="card-img-top" src="images/9.png" alt="Card image cap">
                <div class="card-body">
                  <h5 class="card-title">OMEGA - Vintage 1970s</h5>
                  <p class="card-text">&nbsp;</p>
                  <a href="https://www.pinterest.com/pin/omega-vintage-1970s-omega-automatic-de-ville-solid-18k-gold-etsy--675117800376895249/"
                    class="btn btn-primary">Click here</a>
                </div>
              </div>
            </div>
            <div class="col-md-3">
              <div class="card col-md-12"> <img class="card-img-top" src="images/3.png" alt="Card image cap">
                <div class="card-body">
                  <h5 class="card-title">CASIO Lineage Titanium</h5>
                  <p class="card-text">&nbsp;</p>
                  <a href="https://www.amazon.ca/CASIO-LINEAGE-TITANIUM-LIN-164-2AVEF-WATCH/dp/B005KLCPBQ"
                    class="btn btn-primary">Click here</a>
                </div>
              </div>
            </div>
          </div>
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