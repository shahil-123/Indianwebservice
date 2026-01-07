<?php

include('dbconnection.php');

if(isset($_POST['submit']))
{
   $name = $_POST['username'];
   $mobile=$_POST['mobile'];
   $email=$_POST['email'];
   $password=$_POST['password'];
   
   $check ="SELECT Email FROM `student` where Email='$email'";
   $q = mysqli_query($con,$check);
   $num = mysqli_num_rows($q);
   echo $num;
   
  if($num==1)
  {
        echo "<script>alert('Email id already exist');</script>";   
  }else{
      
        $sql ="INSERT INTO `student` (`id`, `Name`, `Mobile`, `Email`, `Password`) VALUES (NULL, '$name', '$mobile', '$email', '$password')";
   
          if(mysqli_query($con,$sql))
          {
              echo "<script>alert('Registration Done!!');</script>";
              header("Location:login.php");
          }
          
        
  }

  

}


?>
<!DOCTYPE html>
<html lang="en">
<head>
  <!-- Design by foolishdeveloper.com -->
    <title>Signup Page</title>
 
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;600&display=swap" rel="stylesheet">
    <!--Stylesheet-->
    <style media="screen">
      *,
*:before,
*:after{
    padding: 0;
    margin: 0;
    box-sizing: border-box;
}
body{
    background-color: #080710;
}
.background{
    width: 430px;
    height: 520px;
    position: absolute;
    transform: translate(-50%,-50%);
    left: 50%;
    top: 50%;
}
.background .shape{
    height: 200px;
    width: 200px;
    position: absolute;
    border-radius: 50%;
}
.shape:first-child{
    background: linear-gradient(
        #1845ad,
        #23a2f6
    );
    left: -80px;
    top: -80px;
}
.shape:last-child{
    background: linear-gradient(
        to right,
        #ff512f,
        #f09819
    );
    right: -30px;
    bottom: -80px;
}
form{
    height: 620px;
    width: 450px;
    background-color: rgba(255,255,255,0.13);
    position: absolute;
    transform: translate(-50%,-50%);
    top: 50%;
    left: 50%;
    border-radius: 10px;
    backdrop-filter: blur(10px);
    border: 2px solid rgba(255,255,255,0.1);
    box-shadow: 0 0 40px rgba(8,7,16,0.6);
    padding: 50px 35px;
}
form *{
    font-family: 'Poppins',sans-serif;
    color: #ffffff;
    letter-spacing: 0.5px;
    outline: none;
    border: none;
}
form h3{
    font-size: 32px;
    font-weight: 500;
    line-height: 42px;
    text-align: center;
}

label{
    display: block;
    margin-top: 25px;
    font-size: 16px;
    font-weight: 500;
}
input{
    display: block;
    height: 40px;
    width: 100%;
    background-color: rgba(255,255,255,0.07);
    border-radius: 3px;
    padding: 0 10px;
    margin-top: 2px;
    font-size: 14px;
    font-weight: 300;
}
::placeholder{
    color: #e5e5e5;
}
/*.submitbtn{*/
/*    background:#F8F8F8 !important;*/
/*}*/
.submitbtn{
    margin-top: 24px;
    margin-bottom:25px;
    width: 100%;
    background-color: #16d8ab;
    color: #fff;
   
    font-size: 18px;
    font-weight: 600;
    border-radius: 5px;
    cursor: pointer;
}
.social{
  margin-top: 30px;
  display: flex;
}
.social div{
  background: red;
  width: 150px;
  border-radius: 3px;
  padding: 5px 10px 10px 5px;
  background-color: rgba(255,255,255,0.27);
  color: #eaf0fb;
  text-align: center;
}
.social div:hover{
  background-color: rgba(255,255,255,0.47);
}
.social .fb{
  margin-left: 25px;
}
.social i{
  margin-right: 4px;
}
@media only screen and (max-width: 764px) {
 form {
     height: 80%;
    width: 85%;
  }
  .background{
      top:32%;
  }
}

    </style>
</head>
<body>
    <div class="background">
        <div class="shape"></div>
        <div class="shape"></div>
    </div>
   
    <form action="" method="POST" enctype="multipart/form-data">
       
        <h3>Signup Here</h3>

        <label for="username">Name</label>
        <input type="text" placeholder="Full Name" name="username" id="username">
        
        <label for="mobile">Mobile Number</label>
        <input type="number" placeholder="Mobile Number.." name="mobile" id="mobile">

        <label for="email">Email</label>
        <input type="email" placeholder="Email" name="email" id="email">

        <label for="password">Password</label>
        <input type="password" placeholder="Password" id="password" name="password">


        <input type="submit" class="btn btn-primary my-3 submitbtn" name="submit" value="Submit">
        
        <a href="login.php" >i have already account</a>
    </form>
</body>
</html>
