<?php

include('config.php');

if(isset($_POST['submit']))
{
    $name = $_POST['fullname'];
    $code = $_POST['code'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $subject = $_POST['subject'];
    $message = $_POST['message5'];
    $date = $_POST['date'];


   $sql = "INSERT INTO `contactus` (`id`, `name`, `code`, `phone`, `email`, `subject`, `message`, `date`) VALUES (NULL, '$name', '$code', '$phone', '$email', '$subject', '$message', '$date')";
   mysqli_query($con,$sql);
 
  echo "<script type='text/javascript'>alert('Data Submitted');</script>";

}

?>

<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
   <title>Indian Web Service &#124; Contact us for professional website making services.</title>
    <!-- Required meta tags -->
<meta charset="utf-8">
<meta name="theme-color" content="#1D1E20">
<meta name="robots" content="contact,follow">
<meta name="googlebot" content="contact,follow,max-snippet:-1,max-image-preview:large,max-video-preview:-1">
<meta name="bingbot" content="contact,follow,max-snippet:-1,max-image-preview:large,max-video-preview:-1">
<meta name="description" content="Contact us for professional website making services.Affordable prices, custom solutions, and a dedicated team at your service.">
<meta name="keywords" content="professional website making, contact us, web development needs, affordable prices, custom solutions, dedicated team">
<!--<link rel="alternate" type="application/rss+xml" href="https://hyrrokkin.net/sitemap.xml" />-->
<link rel="shortcut icon" href="https://indianwebservice.com/images/lion-white.png" />
<link rel="apple-touch-icon" sizes="32x32" href="https://indianwebservice.com/images/lion-white32.png" />
<link rel="apple-touch-icon" sizes="76x76" href="https://indianwebservice.com/images/lion-white76.png" />
<link rel="apple-touch-icon" sizes="120x120" href="https://indianwebservice.com/images/lion-white120.png" />
<link rel="apple-touch-icon" sizes="152x152" href="https://indianwebservice.com/images/lion-white152.png" />
<meta name="dc.language" content="en-US" />
<meta name="dc.language.iso" content="en_US" />
<meta name="dc.publisher" content="Indian Web Service" />
<meta name="dc.title" content="Indian Web Service &#124; Contact us for professional website making services " />
<meta name="dc.description" content="Contact us for professional website making services &#124; Indian Web Service" />
<meta name="dc.date.issued" content="2024-01-25" />
<meta property="og:url" content="https://indianwebservice.com/contact" />
<meta property="og:title" content="Indian Web Service &#124; Contact us for professional website making services" />
<meta property="og:description" content="Contact us for professional website making services &#124; Indian Web Service " />
<meta property="og:image" content="https://indianwebservice.com/images/icon/support.png">
<meta property="og:type" content="website" />
<meta property="og:site_name" content="Indian Web Service" />
<meta property="og:locale" content="en_US" />
<meta property="fb:app_id" content="944394430613853" />
<!--<meta name="google-site-verification" content="google9b83406f7f975bfb.html" />-->
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="css/allpage-style.css">
    <!--<link rel="icon" type="image/x-icon" href="images/lion-white.png">-->
    <link rel="stylesheet" href="build/css/intlTelInput.css">
    <link rel="stylesheet" href="build/css/demo.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.1.4/dist/sweetalert2.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <!-- <link href="https://fonts.googleapis.com/css2?family=Lato&display=swap" rel="stylesheet"> -->
    <link href="https://fonts.googleapis.com/css2?family=Lato&family=Playfair+Display:wght@600;900&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.1.4/dist/sweetalert2.min.js"></script>
    <script src="build/js/intlTelInput.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

   

</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-white nav-sec">
        <a class="navbar-brand" href="https://indianwebservice.com/">
            <img class="razor-logo" src="images/web-logo2.png" alt="Indian Web Service Logo">
        </a>

        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse " id="navbarNav">
            <ul class="navbar-nav ml-auto mt-2">
                <li class="nav-item px-2 py-2">
                    <a class="nav-link" href="https://indianwebservice.com/">Home</a>
                </li>
                <li class="nav-item px-2 py-2">
                    <a class="nav-link" href="about">About</a>
                </li>
                <!-- <li class="nav-item px-2 py-2">
                    <a class="nav-link" href="#">Services</a>
                </li> -->
                <li class="nav-item dropdown nav-item-dropdown px-2 py-2">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button"
                        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        Services & solutions
                    </a>
                    <!-- <a class="nav-link">Services & solutions</a> -->
                    <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                        <a class="dropdown-item d-flex my-1 p-0 justify-content-around" href="digitalmarketing">
                           
                            <img src="images/icon/marketing-service.png" alt="Image 1" class="dropdown-icon img-fluid">
                          
                            <div class="dropdown-text py-4"> Digital Marketing Services</div> &nbsp;

                        </a>
                        <a class="dropdown-item d-flex my-1 p-0 justify-content-around" href="wordpress">
                         
                            <img src="images/icon/wordpress-icon.png" alt="Image 2" class="dropdown-icon">
                           
                            <div class="dropdown-text py-4"> Wordpress Website Services</div> &nbsp; &nbsp;


                        </a>
                        <a class="dropdown-item d-flex my-1 p-0 justify-content-around" href="code">
                         
                            <img src="images/icon/code-icon.png" alt="Image 3" class="dropdown-icon">
                            &nbsp;
                            <div class="dropdown-text py-4">
                               Coding Website Services
                            </div>
                            &nbsp;

                        </a>
                        <a class="dropdown-item d-flex my-1 p-0 justify-content-around" href="shopify">
                         
                            <img src="images/shopify-img/shopify-logo.png" alt="Image 3" class="dropdown-icon">
                            &nbsp;
                            <div class="dropdown-text py-4">
                               Shopify Website Services
                            </div>
                            &nbsp;

                        </a>
                       
                    </div>
                </li>
                <li class="nav-item px-2 py-2">
                    <a class="nav-link" href="pricing">Pricing</a>
                </li>
                <li class="nav-item  active px-2 py-2">
                    <a class="nav-link" href="contact">Contact</a>
                </li>
                <div class="search-sec d-flex  text-center">
                    <li class="design-link d-flex">
                        <i class="fa fa-empire py-1" aria-hidden="true"></i> <a href="design"
                            class="px-2 design-sec">Designs</a>
                        <span>|</span>
                    </li>
                    <input class="form-control mr-sm-2 search-box" type="search" placeholder="Search..."
                        aria-label="Search">
                    <!-- <button class="btn btn-outline-success my-2 my-sm-0" type="submit">Search</button> -->
                    <i class="fa fa-search mt-2" aria-hidden="true"></i>
                </div>
                <li class="nav-item text-center">
                    <a href="http://wa.me/+919801980699" target="blanket">
                    <img src="images/whatsapp2.png"  data-toggle="modal" alt="whatsapp-img" style="height: 40px;" class="whatsapp-img pt-2"></button> 
                    </a>
                    </li>
                </ul>
            </div>
           
              
        
        </nav>

   
    <section class="bg-dark">
        <div class="container">
            <div class="row gap-content-80">
                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 gap-content-80 pb-5">
                    <h1 class="text-white text-center m-auto join-cont">What's on your mind ?</h1>
                </div>
                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 gap-content-80 pb-5">
                    <h4 class="text-info text-center m-auto"> We’re here to help! Tell us what you’re looking for
                        and we’ll get you connected to the right people.</h4>
                </div>
            </div>

        </div>
    </section>

    <section class="">
        <div class="container-wrapper ">
            <div class="row m-0">
                <div class="col-md-6 col-sm-12 text-center">
                    <img class="img-fluid py-5 mt-2" src="images/india.png" alt="form image">

                </div>
                <div class="col-md-6 col-sm-12 bg-blue ">
                    <div class="col-md-10 col-sm-12 ">
                        <div class="home-contact-right text-white mt-2">
                            <h4>Contact Us</h4>
                        </div>
                        <form action=""   method="post">
                            <input type="hidden" value="<?php echo date("d-m-Y") ?>" name="date">
                            <div class="md-form mt-2 text-left text-white bg-transparent">
                                <label for="Form-name">Your Name</label>
                                <input type="text" id="name_contact" name="fullname" class="form-control  form-field " maxlength="50" required>
                            </div>


                            <div class="md-form mt-4 text-left d-inline">
                                <div class="mt-4"><label for="phone-number" class="text-white">Phone Number</label>
                                </div>
                                <input type="hidden" name="code" class="countrycode">
                                <input type="tel" id="phone" name="phone" placeholder="Phone number" class=" phone-response  form-field " maxlength="15">
                            </div>
                            <div class="md-form mt-4 text-left text-white bg-transparent ">
                                <label for="Form-email">Your Mail</label>
                                <input type="email" id="email_contact" name="email" class="form-control  form-field" maxlength="50" required>
                            </div>
                            <div class="md-form mt-4 text-white">
                                <label class="d-flex" for="Form-subject">Your Subject <div class="small-char">&nbsp;
                                        (Max 120 Character)</div> </label>
                                <input type="text" id="subject_contact" name="subject" class="form-control  form-field" maxlength="120" required>
                            </div>
                            <div class="md-form mt-4 text-white">
                                <label class="d-flex" for="message5">Your message <div class="text-white small-char">
                                        &nbsp; (Max 500 Character) </div> </label>
                                <textarea rows="3" type="text" id="message_contact" name="message5" class="md-textarea  form-field p-2 w-100" maxlength="500" required></textarea>
                            </div>
                            <input type="submit" value="Submit" name="submit" id="btn_contact" class="btn btn-info p-0 my-3 text-center">
                            <!-- <input type="button" id="myform" style="visibility: hidden;"> -->
                            
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </section>

  <footer>
        <div class='container-fluid footer-cont'>
            <div class='container '>
                <div class='row pt-2'>
                    <div class='col-md-2 col-sm-12 '>
                        <p> <b> Company</b></p>
                        <ul class="footer-links">
                            <li>
                                <a href="about" class='footer-lists'
                                    id="aboutUs-footerLink">About Us </a>
                            </li>
                            <li>
                                <a href="design" class='footer-lists' id="contributor-footerLink"> Design Templates</a>
                            </li>
                            <li>
                                <a href="contact" class='footer-lists'
                                    id="careers-footerLink">Careers</a>
                            </li>
                            <!-- <li>
                                <a href="#" class='footer-lists' id="blog-footerLink"> Blog </a>
                            </li> -->
                            <li>
                                <a href="index" class='footer-lists' id="sitemap-footerLink"> Site Map </a>
                            </li>
                            <li>
                                <a href="#" class='footer-lists'
                                    id="youtubeSolutions-footerLink"> YouTube Solutions </a>
                            </li>
                        </ul>
                    </div>
                    <div class='col-md-2 col-sm-12'>
                        <p> <b> Plans & Pricing</b></p>
                        <ul class="footer-links">
                            <li>
                                <a href="pricing" class='footer-lists'>Monthly Plans</a>
                            </li>
                            <li>
                                <a href="pricing" class='footer-lists'> project complition plans</a>
                            </li>
                        </ul>
                        <p> <b> Business Solutions</b></p>
                        <ul class="footer-links">
                            <li>
                                <a href="digitalmarketing" class='footer-lists'>Digital Marketing </a>
                            </li>
                            <li>
                                <a href="code" class='footer-lists'>Coding website </a>
                            </li>
                            <li>
                                <a href="wordpress" class='footer-lists'>Worpress website</a>
                            </li>
                            <li>
                                <a href="shopify" class='footer-lists'>Shopify project  </a>
                            </li>
                            <li>
                                <a href="#" class='footer-lists'> Indian web service API </a>
                            </li>
                         
                        </ul>
                    </div>
                    <div class='col-md-2 col-sm-12 '>
                        <p> <b> Customers Support</b></p>
                        <ul class="footer-links">
                            <li><a href="contact" class='footer-lists'>Contact Us</a></li>
                            <li>
                                <a href="index" rel="noopener" class='footer-lists'>FAQs </a>
                            </li>
                             <li>
                                <a href="allblog" rel="noopener" class='footer-lists active'>Blog</a>
                            </li>
                        </ul>
                    </div>
                      <div class='col-md-5 col-sm-12 text-center custom-icon'>
                    <a href="https://twitter.com/Indianwebsitein" target="_blank"><i
                            class="fa fa-twitter custom-icon"></i> </a>
                    <a href="https://www.linkedin.com/company/indianwebservice/" target="_blank"> <i
                            class="fa fa-linkedin custom-icon"></i></a>
                    <a href="https://www.facebook.com/people/Indian-Web-Service/61553942327921/" target="_blank"> <i
                            class="fa fa-facebook-square custom-icon"></i></a>
                    <a href="https://www.instagram.com/indianwebservice/" target="_blank"> <i
                            class="fa fa-instagram custom-icon"></i></a>
                    <a href="https://www.youtube.com/channel/UCichKUA853CbwscVUo6mHsA" target="_blank"><i
                            class="fa fa-youtube-play custom-icon"></i></a>
                               <a href="mailto:infoindianwebservice@gmail.com" style="font-size:19px;text-decoration:none;">infoindianwebservice@gmail.com</a>
                </div>
                </div>
                <div class='row m-0'>
                    <div class='col-md-3  '>
                     <a href="https://indianwebservice.com/"> <img class="razor-logo" src="images/web-logo2.png" alt="Indian Web Service Logo"></a>  
                    </div>
    
                    <!-- <div class='col-md-2 col-sm-12 pt-4'>
                        <a class="text-current" href="" target="_blank"
                            rel="noopener noreferrer" data-cy="privacy-policy">Privacy Policy</a>
    
                    </div>
                    <div class='col-md-2 col-sm-12  pt-4'>
                        <a class="text-current" href="" target="_blank"
                            rel="noopener noreferrer" data-cy="terms-of-use">Terms of Use</a>
                    </div>
    
                    <div class='col-md-2 col-sm-12 pt-4'>
                        <a class="text-current" href="" target="_blank"
                            rel="noopener noreferrer" data-cy="individual-license">
                            Individual License
                        </a>
                    </div>
                    <div class='col-md-3 col-sm-12 pt-4'>
                        <a class="text-current" href="" target="_blank"
                            rel="noopener noreferrer" data-cy="business-license">
                            Business License
                        </a>
                    </div> -->
                    <div class='col-md-12 pb-5 text-center'>
                        <span class=" text-current">© 2024 All Right Reserved<a class="text-gray-700"
                                href="https://indianwebservice.com/" target="_blank" rel="noopener noreferrer">
                                &nbsp;indianwebservice.com</a></span>
                    </div>
                </div>
                
            </div>
        </div>
        </div>
    </footer>
    <script>
        // $(document).ready(function() {
        //     $('#myform').click(function(event) {
        //         event.preventDefault();
        //         var name = $('#name_contact').val();
        //         var phone = $('#phone').val();
        //         var email = $('#email_contact').val();
        //         var subject = $('#subject_contact').val();

        //         if (name === '') {
        //             Swal.fire(
        //                 'blank input ',
        //                 'Please Enter your name',
        //                 'question'
        //             )
        //             return;
        //         }
        //         if (phone === '') {
        //             Swal.fire(
        //                 'blank input ',
        //                 'Please Enter your phone number',
        //                 'question'
        //             )
        //             return;
        //         }
        //         if (email === '') {
        //             Swal.fire(
        //                 'blank input ',
        //                 'Please Enter valid email',
        //                 'question'
        //             )
        //             return;
        //         }
        //         if (subject === '') {
        //             Swal.fire(
        //                 'blank input ',
        //                 'Please Enter Enquiry subject ',
        //                 'question'
        //             )
        //             return;
        //         }
        //         Swal.fire('Success!', 'Form submitted successfully!', 'success');
        //     });
        // });
    </script>


    <script>
        // let arr=[1,2,3,4,5]
        // let obj={...arr}
        // console.log(obj)

        const promise = new Promise((res) => res(2));
        promise
            .then((v) => {
                console.log(v)
                return v * 2
            })
            .then((v) => {
                console.log(v)
                return v * 2
            })
            .finally((v) => {
                console.log(v)
                return 0;
            })
            .then((v) => {
                console.log(v)
            })
    </script>
    <script>
        $('.form-field').click(function(){
            var code = $('.iti__selected-flag').attr('title');
            $('.countrycode').val(code);
            
        });

        $('#btn_contact').click(function(){
               $('#myform').click();
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct" crossorigin="anonymous"></script>


    <script>
        var input1 = document.querySelector("#phone");
        window.intlTelInput(input1, {
            utilsScript: "build/js/utils.js",
        });
    </script>
</body>

</html>