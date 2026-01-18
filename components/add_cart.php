<?php

if(isset($_POST['add_to_cart'])){

   if($user_id == ''){
      header('location:login.php');
   }else{

      $pid = $_POST['pid'];
      $pid = filter_var($pid, FILTER_SANITIZE_STRING);
      $name = $_POST['name'];
      $name = filter_var($name, FILTER_SANITIZE_STRING);
      $price = $_POST['price'];
      $price = filter_var($price, FILTER_SANITIZE_STRING);
      $image = $_POST['image'];
      $image = filter_var($image, FILTER_SANITIZE_STRING);
      $qty = $_POST['qty'];
      $qty = filter_var($qty, FILTER_SANITIZE_STRING);

      $check_cart_numbers = $conn->prepare("SELECT * FROM `cart` WHERE name = ? AND user_id = ?");
      $check_cart_numbers->execute([$name, $user_id]);

      if($check_cart_numbers->rowCount() > 0){
         $message[] = 'already added to cart!';
      }else{
         $insert_cart = $conn->prepare("INSERT INTO `cart`(user_id, pid, name, price, quantity, image) VALUES(?,?,?,?,?,?)");
         $insert_cart->execute([$user_id, $pid, $name, $price, $qty, $image]);
         $message[] = 'added to cart!';
         
      }

   }

}

?>

<?php
include 'connect.php'; // Include the database connection file

if(isset($_POST['add_to_cart'])){
   // Get product details from the form
   $product_id = $_POST['pid'];
   $product_name = $_POST['name'];
   $product_price = $_POST['price'];
   $product_image = $_POST['image'];
   $product_quantity = $_POST['qty'];

   // Check if the product is already in the cart
   if(isset($_SESSION['cart'][$product_id])){
      // If product already exists, update the quantity
      $_SESSION['cart'][$product_id]['quantity'] += $product_quantity;
   }else{
      // If product is not in the cart, add it
      $_SESSION['cart'][$product_id] = array(
         'name' => $product_name,
         'price' => $product_price,
         'image' => $product_image,
         'quantity' => $product_quantity
      );
   }

   // Update quantity in the database
   $update_quantity = $conn->prepare("UPDATE products SET quantity = quantity - :quantity WHERE id = :product_id");
   $update_quantity->bindParam(':quantity', $product_quantity);
   $update_quantity->bindParam(':product_id', $product_id);
   $update_quantity->execute();
}

?>
