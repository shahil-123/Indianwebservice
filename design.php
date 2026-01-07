<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="theme-color" content="#1D1E20">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Indian Web Service Designing a website involves crafting a visually appealing and user-friendly platform that showcases their work effectively. It should incorporate elements that highlight the creator's unique style, portfolio, and a seamless user experience to captivate and engage visitors.">


    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css"
        integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="css/allpage-style.css">
    <link rel="icon" type="image/x-icon" href="images/lion-white.png">
    <link rel="stylesheet" href="build/css/intlTelInput.css">
    <link rel="stylesheet" href="build/css/demo.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.1.4/dist/sweetalert2.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <!-- <link href="https://fonts.googleapis.com/css2?family=Lato&display=swap" rel="stylesheet"> -->
    <link href="https://fonts.googleapis.com/css2?family=Lato&family=Playfair+Display:wght@600;900&display=swap"
        rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.1.4/dist/sweetalert2.min.js"></script>
    <script src="build/js/intlTelInput.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
   

    <title>Indian Web Service</title>
</head>
  <style>
    *{
      font-family: Verdana, Geneva, Tahoma, sans-serif;
        font-weight: normal;
    }
    .img-thumbnail{
      transition: .2s linear;
    }
    .img-thumbnail:hover{
      transform: scale(1.1);
    }
    /* Custom CSS for modal */
.modal-body {
 background: rgba(255, 32, 210, 0.42); /* Change the background color as desired */
  padding: 0;

  
}


.modal-content {
  border: none;
}

.modal-title {
  color: #fff; /* Change the title text color as desired */
}

  </style>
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
                <li class="nav-item  px-2 py-2">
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
                <li class="nav-item px-2 py-2">
                    <a class="nav-link" href="contact">Contact</a>
                </li>
                <div class="search-sec d-flex  text-center">
                    <li class="design-link active d-flex">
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
   
<div class="container-fluid py-5">
  <h1 class="text-center pt-5">Design Gallery</h1>
    <!-- <div class="row">
        <div class="col-md-4 bg-success">
            <img class="img-fluid" src="design-img/a1.jpg" alt="">
        </div>
        <div class="col-md-4 bg-danger">
            <img class="img-fluid" src="design-img/a2.jpg" alt="">
        </div>
        <div class="col-md-4 bg-info">
            <img class="img-fluid" src="design-img/a3.jpg" alt="">
        </div>
    </div> -->
    <!-- <div class="lightbox">
      <div class="row">
        <div class="col-lg-4">
          <img
            src="https://mdbcdn.b-cdn.net/img/Photos/Thumbnails/Slides/1.webp"
            data-mdb-img="https://mdbcdn.b-cdn.net/img/Photos/Slides/1.webp"
            alt="Table Full of Spices"
            class="w-100"
          />
        </div>
        <div class="col-lg-4">
          <img
            src="https://mdbcdn.b-cdn.net/img/Photos/Thumbnails/Slides/2.webp"
            data-mdb-img="https://mdbcdn.b-cdn.net/img/Photos/Slides/2.webp"
            alt="Winter Landscape"
            class="w-100"
          />
        </div>
        <div class="col-lg-4">
          <img
            src="https://mdbcdn.b-cdn.net/img/Photos/Thumbnails/Slides/3.webp"
            data-mdb-img="https://mdbcdn.b-cdn.net/img/Photos/Slides/3.webp"
            alt="View of the City in the Mountains"
            class="w-100"
          />
        </div> -->
        <div class="container">
          <div class="row">
            <div class="col-md-4 py-3">
              <img src="design-img/womens.jpg" alt="Image 1" class="img-thumbnail" data-toggle="modal" data-target="#imageModal1">
            </div>
            <div class="col-md-4 py-3">
              <img src="design-img/wooden.jpg" alt="Image 2" class="img-thumbnail" data-toggle="modal" data-target="#imageModal2">
            </div>
            <div class="col-md-4 py-3">
              <img src="design-img/e-com1.jpg" alt="Image 3" class="img-thumbnail" data-toggle="modal" data-target="#imageModal3">
            </div>
            <!-- Add more images as needed -->
          </div>
        </div>
        

        <div class="modal fade" id="imageModal1" tabindex="-1" role="dialog" aria-labelledby="imageModal1Label" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="imageModal1Label">Image 1</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body text-center">
                <img src="design-img/womens.jpg" alt="Image 1" class="img-fluid">
              </div>
            </div>
          </div>
        </div>
        
        <!-- Modal for Image 2 -->
        <div class="modal fade" id="imageModal2" tabindex="-1" role="dialog" aria-labelledby="imageModal2Label" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="imageModal2Label">Image 2</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body text-center">
                <img src="design-img/wooden.jpg" alt="Image 2" class="img-fluid">
              </div>
            </div>
          </div>
        </div>
         <!-- Modal for Image 3 -->
         <div class="modal fade" id="imageModal3" tabindex="-1" role="dialog" aria-labelledby="imageModal2Label" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="imageModal3Label">Image 3</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body text-center">
                <img src="design-img/e-com1.jpg" alt="Image 3" class="img-fluid">
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
</div>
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
  $(document).ready(function () {
      $('#myform').submit(function (event) {
          event.preventDefault();
          var name = $('#name_contact').val();
          var phone = $('#phone').val();
          var email = $('#email_contact').val();
          var subject = $('#subject_contact').val();

          if (name === '') {
              Swal.fire(
                  'blank input ',
                  'Please Enter your name',
                  'question'
              )
              return;
          }
          if (phone === '') {
              Swal.fire(
                  'blank input ',
                  'Please Enter your phone number',
                  'question'
              )
              return;
          }
          if (email === '') {
              Swal.fire(
                  'blank input ',
                  'Please Enter valid email',
                  'question'
              )
              return;
          }
          if (subject === '') {
              Swal.fire(
                  'blank input ',
                  'Please Enter Enquiry subject ',
                  'question'
              )
              return;
          }
          Swal.fire('Success!', 'Form submitted successfully!', 'success');
      });
  });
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
<script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"
  integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj"
  crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"
  integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct"
  crossorigin="anonymous"></script>


<script>
  var input1 = document.querySelector("#phone");
  window.intlTelInput(input1, {
      utilsScript: "build/js/utils.js",
  });

</script>
</body>

</html>