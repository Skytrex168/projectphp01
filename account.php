<?php 
session_start();

if(!isset($_SESSION['logged_in'])){
  header('location: login.php');
  exit;
}


if(isset($_GET['logout'])){
  if(isset($_SESSION['logged_in'])){
    unset($_SESSION['logged_in']);
    unset($_SESSION['user_email']);
    unset($_SESSION['user_name']);
    header('location: login.php');
    exit;
  }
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
          <img
            src="assets/imgs/image copy 28.png"
            alt="logo"
            class="brand"
          />SHOP FOR MAN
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
              <a class="nav-link" href="index.php">Home</a>
            </li>

            <li class="nav-item mx-3">
              <a class="nav-link" href="Shop.html">Shop</a>
            </li>

            <li class="nav-item mx-3">
              <a class="nav-link" href="#">Blog</a>
            </li>

            <li class="nav-item mx-3">
              <a class="nav-link" href="contact.html">Contact Us</a>
            </li>

            <li class="nav-item mx-3">
              <a class="nav-link" href="cart.php">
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

    <section class="my-5 py-5">
      <div class="container mt-5 pt-5 text-center">
        <div class="row">
          <!-- Account Info -->
          <div class="col-lg-6 col-md-12 col-sm-12">
            <h3>Account info</h3>
            <hr class="mx-auto" />

            <p>Name:<span><?php if(isset($_SESSION['user_name'])){echo $_SESSION['user_name'];} ?></span></p>
            <p><strong>Email:</strong> <?php if(isset($_SESSION['user_email'])){echo $_SESSION['user_email'];} ?></p>

            <a href="#orders">Your Orders</a><br /><br />

            <a href="account.php?logout=1" style="color: #fb774b">Logout</a>
          </div>

          <!-- Change Password -->
          <div class="col-lg-6 col-md-12 col-sm-12">
            <h3>Change Password</h3>
            <hr class="mx-auto" />

            <form id="account-form">
              <div class="form-group">
                <label>Password</label>
                <input
                  type="password"
                  class="form-control"
                  placeholder="Password"
                />
              </div>

              <div class="form-group">
                <label>Confirm Password</label>
                <input
                  type="password"
                  class="form-control"
                  placeholder="Confirm Password"
                />
              </div>

              <div class="form-group">
                <input
                  type="submit"
                  class="btn"
                  id="change-pass-btn"
                  value="Change Password"
                />
              </div>
            </form>
          </div>
        </div>
      </div>
    </section>

    <section id="orders" class="orders container my-5 py-5 text-center">
      <div class="container mt-5">
        <h2 class="font-weight-bolde">Your Orders</h2>
        <hr class="mx-auto" />
      </div>
      <table class="orders-table mt-5">
  <thead>
    <tr>
      <th>Product</th>
      <th class="text-end">Date</th>
    </tr>
  </thead>

  <tbody>
    <tr>
      <td>
        <div class="product-info d-flex align-items-center">
          <img src="assets/imgs/image copy 48.png" class="me-3" />
          <p class="mb-0">White Shoes</p>
        </div>
      </td>

      <td class="text-end">
        2036-5-8
      </td>
    </tr>
  </tbody>
</table>
      </div>

      <div class="checkout-container">
        <button class="btn btn-primary">Checkout</button>
      </div>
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
  </body>
</html>
