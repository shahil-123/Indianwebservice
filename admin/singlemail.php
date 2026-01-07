<?php

$mailone = $_POST['onemail'];


        
$to = "$mailone";

         $subject = "";
         
         $message = '<!DOCTYPE html>
<html  xmlns="http://www.w3.org/1999/xhtml" lang="en" >
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Indian Web Service - Exclusive Offers</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0;
      background-color: #f4f4f4;
    }

    #email-container {
      max-width: 600px;
      margin: 20px auto;
      padding: 20px;
      background-color: #ffffff;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    img {
      max-width: 100%;
      height: auto;
    }

    h1 {
      color: #333333;
    }

    p {
      color: #666666;
    }

    .cta-button {
      display: inline-block;
      padding: 10px 20px;
      font-size: 16px;
      text-align: center;
      text-decoration: none;
      background-color: #4CAF50;
      color: #ffffff;
      border-radius: 5px;
    }
  </style>
</head>
<body style="background: #f2f2f2;">
  <a href="https://indianwebservice.com/" style="text-decoration: none;">
   <div id="email-container">
     <div style="display:flex; background-color: #7f98ff; padding: 0px 15px !important; ">
     <!-- <img src="https://indianwebservice.com/images/lion-white.png" alt="Company Logo" style="margin-bottom: 20px; height: 100px; width:100px" > -->
    <!-- &nbsp;&nbsp; -->
     <h1 style="color: white;">Exclusive Software Development Offers!</h1>
    </div>
    <p>We are excited to share some exclusive offers with you! As a leading software development company, we strive to provide innovative solutions tailored to your needs.</p>

    <!-- <img src="your_offer_image_url" alt="Special Offer" style="margin-bottom: 20px;"> -->
    <div class="plans" style="display: flex; color: #666666;">
      <div class="img-card" style="height: 100%; width: 50%; border: 1px solid  rgb(234, 227, 227); outline: none; margin: 10px; text-align: center;">
          <img src="https://indianwebservice.com/images/template/silver-plan-temp.jpg" alt=""   style="height: 100%; width: 90%; padding-top: 10px;">
          <h2>Silver plan</h2>
      </div>
      <div class="img-card" style="height: 100%; width: 50%; border: 1px solid rgb(234, 227, 227); outline: none; margin: 10px; text-align: center;">
          <img src="https://indianwebservice.com/images/template/platinum-plan-temp.png" alt=""  style="height: 80%; width: 90%; padding-top: 10px;">
          <h2>Platinum plan</h2>
      </div></div>
      <div class="plans" style="display: flex; color: #666666;">
      <div class="img-card" style="height: 100%; width: 50%; border: 1px solid rgb(234, 227, 227); outline: none; margin: 10px; text-align: center;">
          <img src="https://indianwebservice.com/images/template/gold-plan-temp.jpg" alt=""  style="height: 100%; width: 90%; padding-top: 10px;">
          <h2>Gold plan</h2>
      </div>
      <div class="img-card" style="height: 100%; width: 50%; border: 1px solid rgb(234, 227, 227); outline: none; margin: 10px; text-align: center;">
          <img src="https://indianwebservice.com/images/template/diamond-plan-temp.jpg" alt=""  style="height: 100%; width: 90%; padding-top: 10px;">
          <h2>Diamond plan</h2>
      </div>
   </div>

    <p style="background: blue; color: white; padding: 20px 0px 15px 10px;">Take advantage of our limited-time offers to enhance your digital presence and streamline your business processes. Our team of experienced developers is ready to bring your ideas to life.</p>

    <p>Key Features:</p>
    <ul style="color: blue; text-decoration: none;">
     <a href="https://indianwebservice.com/code.php" style="color: blue; text-decoration: none;"><li>Custom Software Development</li></a> 
     <a href="https://indianwebservice.com/" style="color: blue; text-decoration: none;"> <li>Web Development</li></a>
     <a href="https://indianwebservice.com/code.php" style="color: blue; text-decoration: none;"><li>software Maintenance</li></a> 
     <a href="https://indianwebservice.com/digitalmarketing.php" style="color: blue; text-decoration: none;"><li>Digital Marketing</li></a> 
     <a href="https://indianwebservice.com/shopify-final.php" style="color: blue; text-decoration: none;"> <li>Shopify Project</li></a>
     <a href="https://indianwebservice.com/wordpress.php" style="color: blue; text-decoration: none;"><li>Wordpress Development</li></a> 
    </ul>
    
    

    <p>Do not miss out! Contact us today to discuss your project and unlock the potential of cutting-edge software solutions.</p>

  
<div class="section-footer" style="background: #E3F2FF;">
  
    <div class="logo-footer" style="display: flex; justify-content: space-around; list-style: none;">
      <img src="https://indianwebservice.com/images/web-logo2.png" alt="">
      <!-- <p>Thank you for choosing Your Software Company!</p> -->
      <li>
      <a href="https://indianwebservice.com/" class="cta-button" style="margin-top: 20px;">Get Start Today</a>
    </li>
    </div>
    <div class="col-md-12 pb-5 text-center" style="text-align: center; padding: 30px 0px;">
      <span class=" text-current">© 2024 All Right Reserved<a class="text-gray-700" style="text-decoration: none; color: blue;" href="https://indianwebservice.com/" target="_blank" rel="noopener noreferrer">
              &nbsp;indianwebservice.com</a></span>
  </div>
</div>
  </div>
</a>
</body>
</html>
';
         
         
         $header = "From:shahil@houseofmusa.com \r\n";
        
         $header .= "MIME-Version: 1.0\r\n";
         $header .= "Content-type: text/html\r\n";
         
         mail($to,$subject,$message,$header);




   
    






?>