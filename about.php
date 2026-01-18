<?php

include 'components/connect.php';

session_start();

if(isset($_SESSION['user_id'])){
   $user_id = $_SESSION['user_id'];
}else{
   $user_id = '';
};

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>about</title>

   <link rel="stylesheet" href="https://unpkg.com/swiper@8/swiper-bundle.min.css" />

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
   <h3>about us</h3>
   <p><a href="home.php">home</a> <span> / about</span></p>
</div>

<section class="first">
      <!-- <div class="start">
      <p>Free delivery on orders over Rs.3000</p>
    </div> -->

      <div class="ab">
        <div class="a">
          <video
            width="550px"
            height="500px"
            autoplay
            loop
            muted
            src="video.mp4"
          ></video>
        </div>
        <div class="b">
          <h2>Wrap yourself in timeless elegance with our</h2>
          <img src="lavanya silk saree.png" alt="" />

          <div class="box">
            <p>
              "Where tradition echoes in every fold, elegance graces every
              thread, and festivals become vibrant and majestic!"
            </p>

            <p>
              Welcome to <span>Lavanya Silk Sarees</span> , where our curated
              collections showcase the artistry of Kanjeevaram, Banarasi,
              Patola, Pure Silk, Madurai Cotton, Leelan Fancy Sarees, and the
              illustrious Paithani. Your journey to timeless elegance starts
              here.
            </p>
          </div>
        </div>
      </div>
    </section>

    <!-- organization -->
    <section class="org">
      <div class="box1">
        <h1>Organization Details</h1>

        <div class="info">
          <div class="minbox">
            <div class="i1"><hr class="v" /></div>
            <div class="i2">
              <h3>Name of Enterprise</h3>
              <p>Lavanya Silk Sarees</p>
            </div>
          </div>

          <div class="minbox">
            <div class="i1"><hr class="v" /></div>
            <div class="i2">
              <h3>Type of Enterprise</h3>
              <p>
                Micro 2022-23 (26-Jun-2022) <br />
                Micro 2021-22 (03-Sep-2021)
              </p>
            </div>
          </div>

          <div class="minbox">
            <div class="i1"><hr class="v" /></div>
            <div class="i2">
              <h3>Organisation Type</h3>
              <p>Proprietary</p>
            </div>
          </div>

          <div class="minbox">
            <div class="i1"><hr class="v" /></div>
            <div class="i2">
              <h3>Date of Incorporation</h3>
              <p>01-Sep-2021</p>
            </div>
          </div>

          <div class="minbox">
            <div class="i1"><hr class="v" /></div>
            <div class="i2">
              <h3>Major Activity</h3>
              <p>Services</p>
            </div>
          </div>

          <div class="minbox">
            <div class="i1"><hr class="v" /></div>
            <div class="i2">
              <h3>Social Category</h3>
              <p>General</p>
            </div>
          </div>
        </div>
      </div>
    </section>


    <!-- 2ndpart -->
    <section class="welcome">
      <div class="wel">
        <div class="log-wel">
          <i class="fa fa-leaf" aria-hidden="true"></i>
        </div>
        <div class="wel-info">
          <h3>Journey of</h3>
          <h1>Lavanya Sarees</h1>
          <hr />
          <p class="paragra">
            At Lavanya Saree Shop, we take pride in curating and delivering an
            exquisite collection of elegant sarees since September 1, 2021. Our
            journey has been a source of inspiration, evolving from a local
            saree shop to establishing our own store. This transformation has
            been a deeply emotional and overwhelming experience. At our store,
            we are committed to providing high-quality sarees crafted from
            premium fabrics. Our dedication to excellence is reflected in the
            continuous enhancement of our collection, as we consistently
            introduce new and distinctive elements. We invite you to visit
            Lavanya Saree Shop and experience the epitome of timeless elegance.
            Wrap yourself in the allure of our lavishly curated saree
            collection, where each piece embodies sophistication and grace..
          </p>
        </div>
      </div>
    </section>


    <!-- about -->
    <section class="about-us">
      <div class="main-img">
        <img src="shop.jpeg" alt="" />
      </div>

      <div class="text">
        <h4>About</h4>
        <h1>
          We Guarantee Your Business <br />
          Suceess - Love to Help you
        </h1>
        <hr />
        <p>
          Lavanya Silk Sarees is a 2 years 4 months old Proprietorship Firm
          incorporated on 01-Sep-2021, having its registered office located at
          Shop No. 15, Ground Floor Mayur Park Chs. Ltd., Plot No. 01 And 22,
          Sector 36, Kamothe Panvel, Navi Mumbai, Maharashtra.
        </p>

        <div class="last-text">
          <div class="text1">
            <h3>500+</h3>
            <h5>Orders Done</h5>
          </div>

          <div class="text2">
            <h3>1k</h3>
            <h5>Happy Customers</h5>
          </div>
        </div>
      </div>
    </section>

     <!--contact -->
     <section class="contact">
      <div class="content">
        <h2>Get In Touch</h2>
        <p>Adorn yourself in the threads of tradition</p>
      </div>
      <div class="container">
        <div class="contactInfo">
          <div class="box">
            <div class="icon">
              <i class="fa fa-map-marker" aria-hidden="true"></i>
            </div>
            <div class="text">
              <h3>Address</h3>
              <p>
                Shop No 03, Vista Corner Building, Vista Corner, Kamothe, Navi
                Mumbai - 410209
              </p>
            </div>
          </div>

          <div class="box">
            <div class="icon">
              <i class="fa fa-envelope" aria-hidden="true"></i>
            </div>
            <div class="text">
              <h3>Email</h3>
              <p>lavanya@gmail.com</p>
            </div>
          </div>

          <div class="box">
            <div class="icon">
              <i class="fa fa-phone" aria-hidden="true"></i>
            </div>
            <div class="text">
              <h3>Phone</h3>
              <p>088796 08285</p>
            </div>
          </div>
        </div>

        <div class="contactForm">
          <iframe
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3771.9329591532855!2d73.0904007!3d19.022675599999996!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be7e9ea90fa024d%3A0x87bd3be1d4457309!2sLavanya%20silk%20saree!5e0!3m2!1sen!2sin!4v1705425367761!5m2!1sen!2sin"
            style="border: 0"
            allowfullscreen=""
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"
          ></iframe>
          <!-- <form action="">
              <h2>Send Message</h2>
              <div class="inputBox">
                <input type="text" name="" required="required">
                <span>Full Name</span>
              </div>

              <div class="inputBox">
                <input type="text" name="" required="required">
                <span>Email</span>
              </div>

              <div class="inputBox">
                <textarea required="required"></textarea>
                <span>Type Your Message..</span>
              </div>

              <div class="inputBox">
               <input type="submit" value="send ">
              </div>
            </form> -->
        </div>
      </div>
    </section>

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

</body>
</html>
</body>
</html>