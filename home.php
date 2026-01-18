<?php

include 'components/connect.php';

session_start();

if(isset($_SESSION['user_id'])){
   $user_id = $_SESSION['user_id'];
}else{
   $user_id = '';
};

include 'components/add_cart.php';

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>home</title>

   <link rel="stylesheet" href="https://unpkg.com/swiper@8/swiper-bundle.min.css" />

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style.css">

</head>
<body>

<?php include 'components/user_header.php'; ?>



<section class="hero">

   <div class="swiper hero-slider">

      <div class="swiper-wrapper">

         <div class="swiper-slide slide">
            <div class="content">
               <h3>Sarees Define Style</h3>
               <a href="menu.php" class="btn">shop now</a>
            </div>
            <div class="image">
               <img src="images/himg1.png" alt="">
            </div>
         </div>

         <div class="swiper-slide slide">
            <div class="content">
               <span></span>
               <h3>Sarees Reflect Tradition</h3>
               <a href="menu.php" class="btn">shop now</a>
            </div>
            <div class="image">
               <img src="images/himg2.png" alt="">
            </div>
         </div>

         <div class="swiper-slide slide">
            <div class="content">
              
               <h3>Sarees Whisper Elegance</h3>
               <a href="menu.php" class="btn">shop now</a>
            </div>
            <div class="image">
               <img src="images/himg3.png" alt="">
            </div>
         </div>

      </div>

      <div class="swiper-pagination"></div>

   </div>

</section>

<section class="category">

   <h1 class="title">SAREE COLLECTION</h1>

   <div class="box-container">

      <a href="category.php?category=patola saree" class="box">
         <img src="images/linen3.jpg" alt="">
         <h3>PATOLA SAREE</h3>
      </a>

      <a href="category.php?category=banarasi saree" class="box">
         <img src="images/banarasi.jpg" alt="">
         <h3>BANARASI SAREE</h3>
      </a>

      <a href="category.php?category=paithani saree" class="box">
         <img src="images/bridalsilksaree.jpg" alt="">
         <h3>PAITHANI SAREE</h3>
      </a>

      <a href="category.php?category=pure silk saree" class="box">
         <img src="images/handloomsarre.jpg" alt="">
         <h3>PURE SILK SAREE</h3>
      </a>

       <a href="category.php?category=ready made blouse" class="box">
         <img src="images/bloude.jpg" alt="">
         <h3>READY MADE BLOUSE </h3>
      </a>

       <a href="category.php?category=kanjiwaram saree" class="box">
         <img src="images/kanjivaram.jpg" alt="">
         <h3>KANJIWARAM SAREE</h3>
      </a>

       <a href="category.php?category=ikkat saree" class="box">
         <img src="images/ikaat20.jpg" alt="">
         <h3>IKKAT SAREE </h3>
      </a>

       <a href="category.php?category=maheshwari saree" class="box">
         <img src="images/maheshwari.jpg" alt="">
         <h3>MAHESHWARI SAREE</h3>
      </a>

   </div>

</section>




<section class="products">

   <h1 class="title">latest collections</h1>

   <div class="box-container">

      <?php
         $select_products = $conn->prepare("SELECT * FROM `products` LIMIT 6");
         $select_products->execute();
         if($select_products->rowCount() > 0){
            while($fetch_products = $select_products->fetch(PDO::FETCH_ASSOC)){
      ?>
      <form action="" method="post" class="box">
         <input type="hidden" name="pid" value="<?= $fetch_products['id']; ?>">
         <input type="hidden" name="name" value="<?= $fetch_products['name']; ?>">
         <input type="hidden" name="price" value="<?= $fetch_products['price']; ?>">
         <input type="hidden" name="image" value="<?= $fetch_products['image']; ?>">
         <a href="quick_view.php?pid=<?= $fetch_products['id']; ?>" class="fas fa-eye"></a>
         <button type="submit" class="fas fa-shopping-cart" name="add_to_cart"></button>
         <img src="uploaded_img/<?= $fetch_products['image']; ?>" alt="">
         <a href="category.php?category=<?= $fetch_products['category']; ?>" class="cat"><?= $fetch_products['category']; ?></a>
         <div class="name"><?= $fetch_products['name']; ?></div>
         <div class="flex">
            <div class="price"><span>₹</span><?= $fetch_products['price']; ?></div>
            <input type="number" name="qty" class="qty" min="1" max="99" value="1" maxlength="2">
         </div>
      </form>
      <?php
            }
         }else{
            echo '<p class="empty">no products added yet!</p>';
         }
      ?>

   </div>

   <div class="more-btn">
      <a href="menu.php" class="btn">veiw all</a>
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

<?php include 'components/footer.php'; ?>


<script src="https://unpkg.com/swiper@8/swiper-bundle.min.js"></script>

<!-- custom js file link  -->
<script src="js/script.js"></script>

<script>

var swiper = new Swiper(".hero-slider", {
   loop:true,
   grabCursor: true,
   effect: "flip",
   pagination: {
      el: ".swiper-pagination",
      clickable:true,
   },
});

</script>

</body>
</html>