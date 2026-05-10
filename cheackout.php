<?php 

session_start();

if (empty($_SESSION['cart'])) {
    header('location: index.php');
    exit();
}


?>



<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <title>Shop Sell Shirt For Man</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/css/bootstrap.min.css"
      rel="stylesheet"
    />

    <link
      rel="stylesheet"
      href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css"
    />

    <link rel="stylesheet" href="assets/css/style.css" />
        
    



  </head>
  <body>
    <nav class="navbar navbar-expand-lg navbar-light bg-white py-3 fixed-top">
      
      <div class="container">
        
        <a class="navbar-brand" href="#">
          
          <img src="assets/imgs/image copy 28.png" alt="logo"  class="brand">SHOP FOR MAN
          
        </a>

        <button
          class="navbar-toggler"
          type="button"
          data-bs-toggle="collapse"
          data-bs-target="#navbarContent"
        >
          <span class="navbar-toggler-icon"></span>
        </button>

        <div
          class="collapse navbar-collapse nav-buttons justify-content-end"
          id="navbarContent"
        >
          <ul class="navbar-nav ms-auto">
            <li class="nav-item mx-3">
              <a class="nav-link" href="">Home</a>
            </li>

            <li class="nav-item mx-3">
              <a class="nav-link" href="Shop.html">Shop</a>
            </li>

            <li class="nav-item mx-3">
              <a class="nav-link" href="#">Blog</a>
            </li>

            <li class="nav-item mx-3">
              <a class="nav-link" href="#">Contact Us</a>
            </li>

            <li class="nav-item mx-3">
              <a class="nav-link" href="#">
                <i class="far fa-shopping-bag"></i>
              </a>
            </li>

            <li class="nav-item mx-3">
              <a class="nav-link" href="#">
                <i class="far fa-user"></i>
              </a>
            </li>
          </ul>
        </div>
      </div>
    </nav>




<section id="checkout">
  <div class="container text-center mt-5 py-5">
        <h3>CHECK OUT</h3>
        <hr class="mx-auto" />

    <form method="POST" action="server/place_order.php">

<input type="text" name="name" placeholder="Name" required>
<input type="email" name="email" placeholder="Email" required>
<input type="text" name="phone" placeholder="Phone" required>
<input type="text" name="city" placeholder="City" required>
<input type="text" name="address" placeholder="Address" required>

<?php
$total = 0;

if (!empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $total += $item['product_price'] * $item['product_quantity'];
    }
}

$_SESSION['total'] = $total;
?>

<div class="btn-box d-flex flex-column align-items-end">

  <p class="mb-1">
    Total amount: $<?php echo number_format($total, 0); ?>
  </p>

  <button type="submit" name="place_order" class="btn btn-primary">
    Place Order
  </button>

</div>

</form>
  </div>
</section>

  </form>
</section>








 <footer class="copyright mt-5 py-5">
      <div class="row container mx-auto pt-5">
        <div class="footer-one col-lg-3 col-md-6 col-sm-12">
          <img src="assets/imgs/image copy .png" />
          <p class="pt-3">
            We provide the best products for the most affordable prices
          </p>
        </div>
        <div class="footer-one col-lg-3 col-md-6 col-sm-12">
          <h5 class="pb-2">Featured</h5>
          <ul class="text-upprcase">
            <li><a href="#">MAN</a></li>
            <li><a href="#">WOMEN</a></li>
            <li><a href="#">BOYS</a></li>
            <li><a href="#">GILRS</a></li>
            <li><a href="#">NEW ARRIVALS</a></li>
            <li><a href="#">CLOTHES</a></li>
          </ul>
        </div>

        <div class="footer-one col-lg-3 col-md-6 col-sm-12">
          <h5 class="pb-2">Contact Us</h5>
          <div>
            <h6 class="text-upprcase">Address</h6>
            <p>1234 Street koraka, PhnomPhenh</p>
          </div>
          <div>
            <h6 class="text-upprcase">Phone</h6>
            <p>+855966136605</p>
          </div>
          <div>
            <h6 class="text-upprcase">Email</h6>
            <p>bunrayuth43@gmail.com</p>
          </div>
        </div>
        <div class="footer-one col-lg-3 col-md-6 col-sm-12">
          <h5 class="pb-2">Instgram</h5>
          <div class="row">
            <img
              src="assets/imgs/image copy 29.png"
              class="img-fluid w-25 h-100 m-2"
            />
            <img
              src="assets/imgs/image copy 30.png"
              class="img-fluid w-25 h-100 m-2"
            />
            <img
              src="assets/imgs/image copy 31.png"
              class="img-fluid w-25 h-100 m-2"
            />
            <img
              src="assets/imgs/image copy 32.png"
              class="img-fluid w-25 h-100 m-2"
            />
            <img
              src="assets/imgs/image copy 33.png"
              class="img-fluid w-25 h-100 m-2"
            />
          </div>
        </div>
      </div>

      <div class="copyright mt-5">
        <div class="row container mx-auto">
          <div class="col-lg-3 col-md-5 col-sm-12 mb-4">
            <img src="assets/imgs/image copy 27.png" />
          </div>
          <div class="col-lg-3 col-md-5 col-sm-12 mb-4">
            <p>eCommerce @ 2026 ALL Right Reserved</p>
          </div>
          <div class="col-lg-3 col-md-5 col-sm-12 mb-4">
            <a
              href="https://www.facebook.com/share/1BXxASuEtg/?mibextid=wwXIfr"
              target="_blank"
              ><i class="fab fa-facebook"></i
            ></a>
            <a
              href="https://www.instagram.com/rayuthboysad?igsh=djczczBienpkbXhn&utm_source=qr"
              target="_blank"
              ><i class="fab fa-instagram"></i
            ></a>
            <a href="https://t.me/Bunrayuth" target="_blank"
              ><i class="fab fa-telegram"></i
            ></a>
          </div>
        </div>
      </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/js/bootstrap.bundle.min.js"></script>
    <script>