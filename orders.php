<?php

include 'components/connect.php';

session_start();

if(isset($_SESSION['user_id'])){
   $user_id = $_SESSION['user_id'];
}else{
   $user_id = '';
   header('location:home.php');
};

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>orders</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style.css">

</head>
<body>
   
<!-- header section starts  -->
<?php include 'components/user_header.php'; ?>
<!-- header section ends -->

<div class="heading">
   <h3>orders</h3>
   <p><a href="html.php">home</a> <span> / orders</span></p>
</div>

<section class="orders">

   <h1 class="title">your orders</h1>

   <div class="box-container">

   <?php
      if($user_id == ''){
         echo '<p class="empty">please login to see your orders</p>';
      }else{
         $select_orders = $conn->prepare("SELECT * FROM `orders` WHERE user_id = ?");
         $select_orders->execute([$user_id]);
         if($select_orders->rowCount() > 0){
            while($fetch_orders = $select_orders->fetch(PDO::FETCH_ASSOC)){
   ?>
   <div class="box">
      <p>placed on : <span><?= $fetch_orders['placed_on']; ?></span></p>
      <p>name : <span><?= $fetch_orders['name']; ?></span></p>
      <p>email : <span><?= $fetch_orders['email']; ?></span></p>
      <p>number : <span><?= $fetch_orders['number']; ?></span></p>
      <p>address : <span><?= $fetch_orders['address']; ?></span></p>
      <p>payment method : <span><?= $fetch_orders['method']; ?></span></p>
      <p>your orders : <span><?= $fetch_orders['total_products']; ?></span></p>
      <p>total price : <span>₹<?= $fetch_orders['total_price']; ?>/-</span></p>
      <p> payment status : <span style="color:<?php if($fetch_orders['payment_status'] == 'pending'){ echo 'red'; }else{ echo 'green'; }; ?>"><?= $fetch_orders['payment_status']; ?></span> </p>
   </div>
   <?php
      }
      }else{
         echo '<p class="empty">no orders placed yet!</p>';
      }
      }
   ?>

   </div>

</section>

<div class="WA_Chat_Widget" data-position="bottom-right">
        <div class="WA_ChatBox">
            <div class="WA_ChatBox_Header">
                <div class="avatarBox">
                    <img src="logo.png" alt="Chat Avatar">
                </div>
                <div class="infoBox">
                    <h4 class="name">Lavanya Silk Saree</h4>
                    <span class="answer_time">Typically replies within a day</span>
                </div>
                <button class="WA_Close" onclick="hideChatbox()">
                    <i class="fa fa-times-circle" ></i>
                </button>
            </div>
            <div class="WA_ChatBox_Body">
                <div class="message">
                    <h4 class="username">Lavanya Silk Saree</h4>
                    <div class="message_content">
                        <p>Hey There, How can I help you?</p>
                    </div>
                </div>
            </div>
            <div class="WA_ChatBox_Footer">
              <a class="btn btn-whatsapp" 
                href="http://wa.me/+918530112066" target="_blank">Start Chat</a>
                
            </div>
        </div>
        <div class="WA_FloatingButton" onclick="toggleChatbox()">
          <i class="fa fa-whatsapp" style="color:green; font-size: 45px;"></i>
        </div>
    </div>
    <script>
        let isChatboxVisible = false;
        const chatbox = document.querySelector(".WA_Chat_Widget .WA_ChatBox");
        function hideChatbox() {
            isChatboxVisible = false;
            chatbox.style.display = "none";
        }

        function toggleChatbox() {
            isChatboxVisible = !isChatboxVisible;
            chatbox.style.display = isChatboxVisible ? "block" : "none";
        }


    </script>


<!-- footer section starts  -->
<?php include 'components/footer.php'; ?>
<!-- footer section ends -->


<!-- custom js file link  -->
<script src="js/script.js"></script>

</body>
</html>