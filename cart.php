<?php

session_start();

if(isset($_POST['add_to_cart'])){

if(isset($_SESSION['cart'])){


  $products_array_ids = array_column($_SESSION['cart'],"product_id");
  
  if( !in_array($_POST['product_id'],$products_array_ids) ){

        $product_id = $_POST['product_id'];

        $product_array = array(
                        'product_id' => $_POST['product_id'],
                        'product_name' => $_POST['product_name'],
                        'product_price' => $_POST['product_price'],
                        'product_image' => $_POST['product_image'],
                        'product_quantity' => $_POST['product_quantity']
       );

      $_SESSION['cart'][$product_id] = $product_array;
  }else{
    echo '<script>alert("product was already to cart")</script>';
    //echo '<script>window.location="index.php"</script>';//
  }


}else{
  $product_id = $_POST['product_id'];
  $product_name = $_POST['product_name'];
  $product_price = $_POST['product_price'];
  $product_image = $_POST['product_image'];
  $product_quantity = $_POST['product_quantity'];

  $product_array = array(
                  'product_id' => $product_id,
                  'product_name' => $product_name,
                  'product_price' => $product_price,
                  'product_image' => $product_image,
                  'product_quantity' => $product_quantity
  );

  $_SESSION['cart'][$product_id] = $product_array;







  }
  










}else if(isset($_POST['remove_product'])){

$product_id = $_POST['product_id'];
unset($_SESSION['cart'][$product_id]);





}else if(isset($_POST['edit_quantity'])){

    $product_id = $_POST['product_id'];
    $product_quantity = (int) $_POST['product_quantity'];

    if($product_quantity < 1){
        $product_quantity = 1;
    }

    // ✅ DIRECTLY UPDATE SESSION (NO TEMP ARRAY NEEDED)
    $_SESSION['cart'][$product_id]['product_quantity'] = $product_quantity;




}else{
  //header('location: index.php');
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
              <a class="nav-link" href="account.html">
                <i class="far fa-user"></i>
              </a>
            </li>
          </ul>
        </div>
      </div>
    </nav>

    <section class="cart container my-5 py-5">
      <div class="container mt-5">
        <h2 class="font-weight-bolde">Your Cart</h2>
        <hr />
      </div>
      <table class="mt-5 pt-5">
        <tr>
          <th>Product</th>
          <th>Quantity</th>
          <th>Subtotal</th>
        </tr>

              <?php $total = 0; ?>

<?php foreach($_SESSION['cart'] as $key => $value){ 

    $subtotal = $value['product_quantity'] * $value['product_price'];
    $total += $subtotal;
?>


        <tr>
          <td>
            <div class="product-info d-flex align-items-center">
              <img src="assets/imgs/<?php echo $value['product_image']; ?>" class="me-3" />
              <div>
                <p class="mb-1"><?php echo $value['product_name']; ?></p>
                <small><span>$</span><?php echo $value['product_price']; ?></small>
                <br />
                <form method="POST" action="cart.php">
                  <input type="hidden" name="product_id" value="<?php echo $value['product_id']; ?>" />
                  <input type="submit" name="remove_product" class="remove-btn" value="remove" >
                </form>
                
              </div>
            </div>
          </td>

          <td>
    <form method="POST" action="cart.php">
        <input type="hidden" name="product_id" value="<?php echo $value['product_id'];?>"/>

        <!-- ✅ FIXED -->
        <input type="number"
               name="product_quantity"
               value="<?php echo $value['product_quantity'];?>"
               min="1" />

        <input type="submit" class="edit-btn" value="edit" name="edit_quantity" />
    </form>
</td>

<td>
    <span class="product-price">
        $ <?php echo $value['product_quantity'] * $value['product_price']; ?>
    </span>
</td>
        </tr>

          <?php } ?>
        
        </table>
      </div>


          <div class="cart-total">
  <table>
    <tr>
      <td>Total</td>
      <td>$ <?php echo $total; ?></td>
    </tr>
  </table>
</div>
            <tr>
              
                

              
            </tr>
          </table>
        </div>

      <div class="checkout-container">
  <form method="POST" action="cheackout.php">
    <input type="submit" class="btn checkout-btn btn-primary" value="Checkout" name="checkout">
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
