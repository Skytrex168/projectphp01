<?php 
session_start();
include('connection.php');

if (isset($_POST['place_order'])) {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $city = $_POST['city'];
    $address = $_POST['address'];

    $order_cost = isset($_SESSION['total']) ? $_SESSION['total'] : 0;

    $order_status = "on_hold";
    $user_id = 1;
    $order_date = date('Y-m-d H:i:s');

    $stmt = $conn->prepare("INSERT INTO orders 
    (order_cost, order_status, user_id, user_phone, user_city, user_address, order_date)
    VALUES (?, ?, ?, ?, ?, ?, ?)");

    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param('isiisss', $order_cost, $order_status, $user_id, $phone, $city, $address, $order_date);

    $stmt->execute();

    if ($stmt->error) {
        die("Execute failed: " . $stmt->error);
    }

    $order_id = $stmt->insert_id;

    echo $order_id;



    header('location: ../payment.php?order_status=order placed successfully');
}






?>