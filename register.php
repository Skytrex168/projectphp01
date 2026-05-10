<?php

session_start();

include('server/connection.php');

if(isset($_SESSION['logged_in'])){
  header('location: account.php');
  exit;
}



if(isset($_POST['register'])) {

$name =  $_POST['name'];
$email =  $_POST['email'];
$passowrd =  $_POST['password'];
$confirmPassword =  $_POST['confirmPassword'];

if($passowrd !== $confirmPassword){
  header('location: register.php?error=passwords dont match');

}else if(strlen($passowrd) < 6){
  header('location: register.php?error=pasword must be at least 6 charachters');

}else{

                      $stmt1= $conn->prepare("SELECT count(*) FROM users where user_email=?");
                      $stmt1->bind_param('s',$email);
                      $stmt1->execute();
                      $stmt1->bind_result($num_rows);
                      $stmt1->store_result();
                      $stmt1->fetch();

                      if($num_rows != 0){
                        header('location: register.php?error=user with this email already exists');
                      }else{


                              $stmt = $conn->prepare("INSERT INTO users (user_name,user_email,user_password)
                                                VALUES (?,?,?)");

                              $stmt->bind_param('sss',$name,$email,md5($passowrd));


                             if($stmt->execute()){
                                $_SESSION['user_email'] = $email;
                                $_SESSION['user_name'] = $name;
                                $_SESSION['logged_in'] = true;
                                header('location: account.php?register=You registered successfully');



                             }else{
                                  header('location: register.php?error=could not create an account at the moment');

                             }

                  }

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

    <style>
      #register-form {
        max-width: 400px;
        margin: auto;
      }

      #register-form input {
        margin-bottom: 15px;
      }

      #register-btn {
        background: #fb774b;
        color: white;
        border: none;
        width: 100%;
      }

      #register-btn:hover {
        background: black;
      }

      #login-url {
        text-decoration: none;
        color: #fb774b;
      }
    </style>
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

    <section class="my-5 py-5">
      <div class="container text-center mt-5 pt-5">
        <h2 class="fw-bold">Register</h2>
        <hr class="mx-auto" />
      </div>

      <div class="container">
        <form id="register-form" method="POST" action="register.php">
          <p style="color: red;"><?php if(isset($_GET['error'])){ echo $_GET['error']; }?></p>
          <div class="form-group">
            <label>Name</label>
            <input
              type="text"
              class="form-control"
              placeholder="Name"
              name="name"
              required
            />
          </div>

          <div class="form-group">
            <label>Email</label>
            <input
              type="email"
              name="email"
              class="form-control"
              placeholder="Email"
              required
            />
          </div>

                      <div class="form-group">
              <label>Password</label>
              <input
                type="password"
                name="password"
                class="form-control"
                placeholder="Password"
                required
              />
            </div>

          <div class="form-group">
            <label>Confirm Password</label>
            <input
              type="password"
              name="confirmPassword"
              class="form-control"
              placeholder="Confirm Password"
              required
            />
          </div>

          <div class="form-group text-center">
            <input
              type="submit"
              id="register-btn"
              value="Register"
              name="register"
              class="btn"
            />
          </div>

          <div class="text-center">
            <a href="login.php" id="login-url"
              >Do you have an account? Login</a
            >
          </div>
        </form>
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
