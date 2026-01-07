<?php

session_start();

include('../config.php');

$status = $_SESSION["status"];

if($status==1)
{
  

}else{

  header("Location:login.php");

}

?>
<!doctype html>
<html lang="en">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

  <title>Service Admin Panel a Flat Bootstrap Responsive Website Template | Pricing :: W3Layouts</title>

  <!-- Template CSS -->
  <link rel="stylesheet" href="assets/css/style-starter.css">
  <link rel="stylesheet" href="assets/css/bootstrap.min.css">

  <!-- google fonts -->
  <link href="//fonts.googleapis.com/css?family=Nunito:300,400,600,700,800,900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../css/contactlist.css">
    <script src="https://code.jquery.com/jquery-3.2.1.min.js"></script>
</head>

<body class="sidebar-menu-collapsed">
  <div class="se-pre-con"></div>
  <section>
    <!-- sidebar menu start -->
    <div class="sidebar-menu sticky-sidebar-menu">

      <!-- logo start -->
      <div class="logo">
        <h1><a href="index.php">Service</a></h1>
      </div>

      <!-- if logo is image enable this -->
      <!-- image logo --
    <div class="logo">
      <a href="index.php">
        <img src="image-path" alt="Your logo" title="Your logo" class="img-fluid" style="height:35px;" />
      </a>
    </div>
    <!-- //image logo -->

      <div class="logo-icon text-center">
        <a href="index.php" title="logo"><img src="assets/images/logo.png" alt="logo-icon"> </a>
      </div>
      <!-- //logo end -->

      <div class="sidebar-menu-inner">

        <!-- sidebar nav start -->
        <ul class="nav nav-pills nav-stacked custom-nav">
          <li><a href="index.php"><i class="fa fa-tachometer"></i><span> Dashboard</span></a>
          </li>
          <li >
            <a href="blogs.php"><i class="fa fa-cogs"></i>
              <span>Blog Post <i class="lnr lnr-chevron-right"></i></span></a>
          </li>
          <li class="active"><a href="contactus.php"><i class="fa fa-table"></i> <span>contactus tables</span></a></li>
        </ul>
        <!-- //sidebar nav end -->
        <!-- toggle button start -->
        <a class="toggle-btn">
          <i class="fa fa-angle-double-left menu-collapsed__left"><span>Collapse Sidebar</span></i>
          <i class="fa fa-angle-double-right menu-collapsed__right"></i>
        </a>
        <!-- //toggle button end -->
      </div>
    </div>
    <!-- //sidebar menu end -->
    <!-- header-starts -->
    <div class="header sticky-header">

      <!-- notification menu start -->
      <div class="menu-right">
        <div class="navbar user-panel-top">
          <div class="search-box">
            <form action="#search-results.php" method="get">
              <input class="search-input" placeholder="Search Here..." type="search" id="search">
              <button class="search-submit" value=""><span class="fa fa-search"></span></button>
            </form>
          </div>
          <div class="user-dropdown-details d-flex">
            <div class="profile_details">
              <ul>
                <li class="dropdown profile_details_drop">
                  <a href="#" class="dropdown-toggle" data-toggle="dropdown" id="dropdownMenu3" aria-haspopup="true" aria-expanded="false">
                    <div class="profile_img">
                      <img src="adminprofile/gupta.jpg" class="rounded-circle" alt="" />
                      <div class="user-active">
                        <span></span>
                      </div>
                    </div>
                  </a>
                  <ul class="dropdown-menu drp-mnu" aria-labelledby="dropdownMenu3">
                    <li class="user-info">
                      <h5 class="user-name">SahiL Gupta</h5>
                      <span class="status ml-2">Available</span>
                    </li>
                    <li class="logout"> <a href="logout.php"><i class="fa fa-power-off"></i> Logout</a> </li>
                  </ul>
                </li>
              </ul>
            </div>
          </div>
        </div>
      </div>
      <!--notification menu end -->
    </div>
    <!-- //header-ends -->
    <!-- main content start -->
    <div class="main-content">

      <!-- content -->
      <div class="container-fluid content-top-gap">

        <!-- breadcrumbs -->
        <nav aria-label="breadcrumb" class="mb-4">
          <ol class="breadcrumb my-breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Pricing Tables</li>
          </ol>
        </nav>
        <!-- //breadcrumbs -->

        <!-- pricing -->
        <section class="pricing">
          <div class="card card_border mb-5">
            <div class="text-right mb-3">
              <button class="tick btn btn-danger">Send</button>
              <div class="message"></div>
            </div>
            <table class="table table-striped table-bordered">
              <thead>
                <tr>
                  <th style='width:50px;' class="first"><button class="allselct btn btn-primary">All select</button></th>
                  <th style='width:50px;'>Name</th>
                  <th style='width:50px;'>Email</th>
                  <th style='width:50px;'>Phone</th>
                  <th style='width:50px;'>Subject</th>
                  <th style='width:50px;'>Message</th>
                  <th style='width:50px;'>Date</th>
                  <th style='width:50px;'>send</th>
                </tr>
              </thead>
              <tbody>
                <?php
                include('../config.php');

                if (isset($_GET['page_no']) && $_GET['page_no'] != "") {
                  $page_no = $_GET['page_no'];
                } else {
                  $page_no = 1;
                }

                $total_records_per_page = 25;
                $offset = ($page_no - 1) * $total_records_per_page;
                $previous_page = $page_no - 1;
                $next_page = $page_no + 1;
                $adjacents = "2";

                $result_count = mysqli_query($con, "SELECT COUNT(*) As total_records FROM `contactus` ");

                

                $total_records = mysqli_fetch_array($result_count);
                $total_records = $total_records['total_records'];
                $total_no_of_pages = ceil($total_records / $total_records_per_page);
                $second_last = $total_no_of_pages - 1; // total page minus 1

              

                $result = mysqli_query($con, "SELECT * FROM `contactus` order by id desc LIMIT $offset, $total_records_per_page");
                while ($row = mysqli_fetch_array($result)) {
                  echo "<tr>
                    <td class='first'><input type='checkbox' name='type'  value=" . $row['email'] . "></td>
                    <td>" . $row['name'] . "</td>
                    <td>" . $row['email'] . "</td>
                    <td>" . $row['phone'] . "</td>
                    <td>" . $row['subject'] . "</td>
                    <td title='.$row[message].'>" . $row['message'] . "</td>
                      <td>". $row['date'] ."</td>
                    <td><button value= ".$row['email']." class='singlemail btn btn-info'>send</button><span class='onemsg'></span></td>
                      </tr>";
                }
                mysqli_close($con);
                ?>
              </tbody>
            </table>

          </div>
          <div style='padding: 10px 20px 0px; border-top: dotted 1px #CCC;'>
            <strong>Page <?php echo $page_no . " of " . $total_no_of_pages; ?></strong>
          </div>

          <ul class="pagination">
            <?php // if($page_no > 1){ echo "<li><a href='?page_no=1'>First Page</a></li>"; } 
            ?>

            <li <?php if ($page_no <= 1) {
                  echo "class='disabled'";
                } ?>>
              <a <?php if ($page_no > 1) {
                    echo "href='?page_no=$previous_page'";
                  } ?>>Previous</a>
            </li>

            <?php
            if ($total_no_of_pages <= 10) {
              for ($counter = 1; $counter <= $total_no_of_pages; $counter++) {
                if ($counter == $page_no) {
                  echo "<li class='active'><a>$counter</a></li>";
                } else {
                  echo "<li><a href='?page_no=$counter'>$counter</a></li>";
                }
              }
            } elseif ($total_no_of_pages > 10) {

              if ($page_no <= 4) {
                for ($counter = 1; $counter < 8; $counter++) {
                  if ($counter == $page_no) {
                    echo "<li class='active'><a>$counter</a></li>";
                  } else {
                    echo "<li><a href='?page_no=$counter'>$counter</a></li>";
                  }
                }
                echo "<li><a>...</a></li>";
                echo "<li><a href='?page_no=$second_last'>$second_last</a></li>";
                echo "<li><a href='?page_no=$total_no_of_pages'>$total_no_of_pages</a></li>";
              } elseif ($page_no > 4 && $page_no < $total_no_of_pages - 4) {
                echo "<li><a href='?page_no=1'>1</a></li>";
                echo "<li><a href='?page_no=2'>2</a></li>";
                echo "<li><a>...</a></li>";
                for ($counter = $page_no - $adjacents; $counter <= $page_no + $adjacents; $counter++) {
                  if ($counter == $page_no) {
                    echo "<li class='active'><a>$counter</a></li>";
                  } else {
                    echo "<li><a href='?page_no=$counter'>$counter</a></li>";
                  }
                }
                echo "<li><a>...</a></li>";
                echo "<li><a href='?page_no=$second_last'>$second_last</a></li>";
                echo "<li><a href='?page_no=$total_no_of_pages'>$total_no_of_pages</a></li>";
              } else {
                echo "<li><a href='?page_no=1'>1</a></li>";
                echo "<li><a href='?page_no=2'>2</a></li>";
                echo "<li><a>...</a></li>";

                for ($counter = $total_no_of_pages - 6; $counter <= $total_no_of_pages; $counter++) {
                  if ($counter == $page_no) {
                    echo "<li class='active'><a>$counter</a></li>";
                  } else {
                    echo "<li><a href='?page_no=$counter'>$counter</a></li>";
                  }
                }
              }
            }
            ?>

            <li <?php if ($page_no >= $total_no_of_pages) {
                  echo "class='disabled'";
                } ?>>
              <a <?php if ($page_no < $total_no_of_pages) {
                    echo "href='?page_no=$next_page'";
                  } ?>>Next</a>
            </li>
            <?php if ($page_no < $total_no_of_pages) {
              echo "<li><a href='?page_no=$total_no_of_pages'>Last &rsaquo;&rsaquo;</a></li>";
            } ?>
          </ul>
      </div>

      <!-- main content end-->
  </section>
  <!--footer section start-->
  <footer class="dashboard">
    <p>&copy 2020 Service. All Rights Reserved | Design by <a href="https://w3layouts.com/" target="_blank" class="text-primary">W3layouts.</a></p>
  </footer>
  <!--footer section end-->
  <!-- move top -->
  <button onclick="topFunction()" id="movetop" class="bg-primary" title="Go to top">
    <span class="fa fa-angle-up"></span>
  </button>
  <script>
    // When the user scrolls down 20px from the top of the document, show the button
    window.onscroll = function() {
      scrollFunction()
    };

    function scrollFunction() {
      if (document.body.scrollTop > 20 || document.documentElement.scrollTop > 20) {
        document.getElementById("movetop").style.display = "block";
      } else {
        document.getElementById("movetop").style.display = "none";
      }
    }

    // When the user clicks on the button, scroll to the top of the document
    function topFunction() {
      document.body.scrollTop = 0;
      document.documentElement.scrollTop = 0;
    }


    $('.tick').on('click', function() {
        
        let maillist = $("input:checkbox[name=type]:checked").map(function (){
          return $(this).val();
        }).toArray();		 
        if(maillist.length){
                  var formData = { "maillist": maillist };
                   $('.message').text('Sending...');
                      $.ajax({
                          type: "post",
                          url: 'sendmailspage.php',
                          data: formData,
                          success: function(response){
                              $('input:checkbox[name=type]:checked').prop('checked', false);
                              $('.message').text('');
                             alert('Email sent Successfully');
                             
                             
                          }
                      });
          
        }else{
                  alert('Choose atleast one checkbox to send mail');
              }
        
      }); 
  
  
          $('.singlemail').click(function(){
              
              var onemail = $(this).val();
              var formData = { "onemail": onemail };
                     $(this).parent().find('.onemsg').text('sending..')
                      $.ajax({
                          type: "post",
                          url: 'singlemail.php',
                          data: formData,
                          success: function(response){
                              $('.onemsg').text('');
                             alert('Email sent Successfully');
                             
                             
                          }
                      });
  
          });
  
  
      
  
          $('body').on('click', '.allselct', function() {
             
               $('input:checkbox[name=type]').prop('checked', true);
               $('.allselct').addClass('deselect');
               $('.allselct').text('De Select');
               $('.allselct').removeClass('allselect');
          });
      
          $('body').on('click', '.deselect', function() {
              $('input:checkbox[name=type]').prop('checked', false);
               $('.deselect').addClass('allselct');
               $('.deselect').text('All select');
               $('.deselect').removeClass('deselect');
          });
      
    
      

  </script>
  <!-- /move top -->


  <script src="assets/js/jquery-3.3.1.min.js"></script>
  <script src="assets/js/jquery-1.10.2.min.js"></script>

  <!-- chart js -->
  <script src="assets/js/Chart.min.js"></script>
  <script src="assets/js/utils.js"></script>
  <!-- //chart js -->

  <!-- Different scripts of charts.  Ex.Barchart, Linechart -->
  <script src="assets/js/bar.js"></script>
  <script src="assets/js/linechart.js"></script>
  <!-- //Different scripts of charts.  Ex.Barchart, Linechart -->


  <script src="assets/js/jquery.nicescroll.js"></script>
  <script src="assets/js/scripts.js"></script>

  <!-- close script -->
  <script>
    var closebtns = document.getElementsByClassName("close-grid");
    var i;

    for (i = 0; i < closebtns.length; i++) {
      closebtns[i].addEventListener("click", function() {
        this.parentElement.style.display = 'none';
      });
    }
  </script>
  <!-- //close script -->

  <!-- disable body scroll when navbar is in active -->
  <script>
    $(function() {
      $('.sidebar-menu-collapsed').click(function() {
        $('body').toggleClass('noscroll');
      })
    });
  </script>
  <!-- disable body scroll when navbar is in active -->

  <!-- loading-gif Js -->
  <script src="assets/js/modernizr.js"></script>
  <script>
    $(window).load(function() {
      // Animate loader off screen
      $(".se-pre-con").fadeOut("slow");;
    });
  </script>
  <!--// loading-gif Js -->

  <!-- Bootstrap Core JavaScript -->
  <script src="assets/js/bootstrap.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>


</body>

</html>