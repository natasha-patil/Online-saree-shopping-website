<?php

include 'components/connect.php';

session_start();

if(isset($_SESSION['user_id'])){
   $user_id = $_SESSION['user_id'];
}else{
   $user_id = '';
};

if(isset($_POST['send'])){

   $name = $_POST['name'];
   $name = filter_var($name, FILTER_SANITIZE_STRING);
   $email = $_POST['email'];
   $email = filter_var($email, FILTER_SANITIZE_STRING);
   $number = $_POST['number'];
   $number = filter_var($number, FILTER_SANITIZE_STRING);
   $msg = $_POST['msg'];
   $msg = filter_var($msg, FILTER_SANITIZE_STRING);

   $select_message = $conn->prepare("SELECT * FROM `messages` WHERE name = ? AND email = ? AND number = ? AND message = ?");
   $select_message->execute([$name, $email, $number, $msg]);

   if($select_message->rowCount() > 0){
      $message[] = 'already sent message!';
   }else{

      $insert_message = $conn->prepare("INSERT INTO `messages`(user_id, name, email, number, message) VALUES(?,?,?,?,?)");
      $insert_message->execute([$user_id, $name, $email, $number, $msg]);

      $message[] = 'sent message successfully!';

   }

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>contact</title>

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
   <h3>contact us</h3>
   <p><a href="home.php">home</a> <span> / contact</span></p>
</div>

<!-- contact section starts  -->

<section class="contact">

   <div class="row">
<h2 >
        "We're always striving to enhance your shopping experience at Lavanya
        Saree Shop.<br />
        Your Message is incredibly valuable to us.<br />
        If you have any suggestions or ideas on how we can improve our website
        to better serve your needs, please share them with us.<br />
        Your suggestions helps us create a better shopping experience for you
        and our future customers !!"
      </h2>
      <div class="image">
         <img src="images/contact-img.svg" alt="">
      </div>

      <form action="" method="post">
         <h3>tell us something!</h3>
         <input type="text" name="name" maxlength="50" class="box" placeholder="enter your name" required>
         <input type="number" name="number" min="0" max="9999999999" class="box" placeholder="enter your number" required maxlength="10">
         <input type="email" name="email" maxlength="50" class="box" placeholder="enter your email" required>
         <textarea name="msg" class="box" required placeholder="enter your message" maxlength="500" cols="30" rows="10"></textarea>
         <input type="submit" value="send message" name="send" class="btn">
         <h3 style="color:white">Thank you for helping us and making Lavanya Saree Shop even better!!</h3>
      </form>

   </div>
 
</section>

<!-- contact section ends -->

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