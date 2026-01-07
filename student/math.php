
<?php

session_start();
include('dbconnection.php');
$check = $_SESSION['check'];

if($check =='login')
{
    ?>
    <!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Convert | Export html Table to CSV & EXCEL File</title>
    <link rel="stylesheet" type="text/css" href="style.css">
    <style>
    .menu-items {
        height: 120px !important;
        width: auto;
        padding: 13px 0px 0px 0px;
        overflow: hidden;
        /* text-overflow: ellipsis; */
        white-space: nowrap;
        overflow-x: auto;
        overflow-y: none;
        z-index: 2;
    }
    a{
        text-decoration:none;
    }
</style>
</head>

<body>

    
    <main class="table" id="customers_table">
        <section class="table__header">
            <!-- <h1>Customer's Orders</h1> -->
            <div class="input-group">
                <input type="search" placeholder="Search Data...">
                <img src="images/search.png" alt="">
            </div>
            <div class="container container-btn-section">
                <div class="menu-items" id="options">

                    <div class="status rpf option" data-target="content1"> <i
                            class="bi bi-house-door"></i> &nbsp; RPF<?=  $_session["check"]; ?>
                    </div>
                    <div class=" status tech option"  data-target="content2"><i
                            class="bi bi-journal-bookmark"></i>&nbsp; TECHNICIAN
                    </div>
                    <div class="status alp option" data-target="content3"><i
                            class="bi bi-book-half"></i> &nbsp; ALP</div>
                    <div class=" status groupd option" data-target="content4"> <i
                            class="bi bi-layout-text-sidebar-reverse"></i>
                        &nbsp;GROUP D
                    </div>
                    <div class=" status ssc option" data-target="content5"><i class="bi bi-tv"></i>
                        &nbsp; SSC</div>
                    <!-- <div class=" btn btn-warning bg-white comon-btn" data-target="content6"><i
                            class="bi bi-info-circle"></i> &nbsp; Games
                    </div> -->
                </div>
        </section>
  
        <section class="table__body content"  id="content1">
            <table>
                <thead>
                    <tr>
                        <th> Set Number <span class="icon-arrow">&UpArrow;</span></th>
                        <th> Exam Date <span class="icon-arrow">&UpArrow;</span></th>
                        <th> preview & dawnload <span class="icon-arrow">&UpArrow;</span></th>
                        <th> Solution Video <span class="icon-arrow">&UpArrow;</span></th>
                    </tr>
                </thead>
                <tbody>
                 <?php
                   $sql = "SELECT * FROM `uploadfile` WHERE category='RPF' ORDER BY id DESC";
                   $query = mysqli_query($con,$sql);
                   while($row = mysqli_fetch_assoc($query))
                   {
                       ?>
                           <tr>
                            <td><?= $row['setnumber'] ?></td>
                            
                            <td><?= $row['examdate'] ?></td>
                            <td>
                                <a href="../admin/uploadfile/<?= $row['pdf'] ?>" target="_blank"> 
                                <p class="status ssc">Download Pdf</p></a>
                            </td>
                            <td>
                                <a href="<?= $row['link'] ?>"> 
                                <p class="status ssc">Solution</p></a>
                            </td> 
                        </tr>
                       <?php
                   }
                 ?>
                    
                   
                </tbody>
            </table>
        </section>
        <section class="table__body content"  id="content2">
            <table>
                <thead>
                    <tr>
                        <th> Set Number <span class="icon-arrow">&UpArrow;</span></th>
                        <th> Exam Date <span class="icon-arrow">&UpArrow;</span></th>
                        <th> preview & dawnload <span class="icon-arrow">&UpArrow;</span></th>
                        <th> Solution Video <span class="icon-arrow">&UpArrow;</span></th>
                    </tr>
                </thead>
                <tbody>
                  
                     <?php
                   $sql = "SELECT * FROM `uploadfile` WHERE category='TECH' ORDER BY id DESC";
                   $query = mysqli_query($con,$sql);
                   while($row = mysqli_fetch_assoc($query))
                   {
                       ?>
                           <tr>
                            <td><?= $row['setnumber'] ?></td>
                            
                            <td><?= $row['examdate'] ?></td>
                            <td>
                                <a href="../admin/uploadfile/<?= $row['pdf'] ?>" target="_blank"> 
                                <p class="status ssc">Download Pdf</p></a>
                            </td>
                            <td>
                                <a href="<?= $row['link'] ?>"> 
                                <p class="status ssc">Solution</p></a>
                            </td> 
                        </tr>
                       <?php
                   }
                 ?>
                   
                </tbody>
            </table>
        </section>
        <section class="table__body content"  id="content3">
            <table>
                <thead>
                    <tr>
                        <th> Set Number <span class="icon-arrow">&UpArrow;</span></th>
                        <th> Exam Date <span class="icon-arrow">&UpArrow;</span></th>
                        <th> preview & dawnload <span class="icon-arrow">&UpArrow;</span></th>
                        <th> Solution Video <span class="icon-arrow">&UpArrow;</span></th>
                    </tr>
                </thead>
                <tbody>
                  
                     <?php
                   $sql = "SELECT * FROM `uploadfile` WHERE category='ALP' ORDER BY id DESC";
                   $query = mysqli_query($con,$sql);
                   while($row = mysqli_fetch_assoc($query))
                   {
                       ?>
                           <tr>
                            <td><?= $row['setnumber'] ?></td>
                            
                            <td><?= $row['examdate'] ?></td>
                            <td>
                                <a href="../admin/uploadfile/<?= $row['pdf'] ?>" target="_blank"> 
                                <p class="status ssc">Download Pdf</p></a>
                            </td>
                            <td>
                                <a href="<?= $row['link'] ?>"> 
                                <p class="status ssc">Solution</p></a>
                            </td> 
                        </tr>
                       <?php
                   }
                 ?>
                   
                </tbody>
            </table>
        </section>
        <section class="table__body content"  id="content4">
            <table>
                <thead>
                    <tr>
                        <th> Set Number <span class="icon-arrow">&UpArrow;</span></th>
                        <th> Exam Date <span class="icon-arrow">&UpArrow;</span></th>
                        <th> preview & dawnload <span class="icon-arrow">&UpArrow;</span></th>
                        <th> Solution Video <span class="icon-arrow">&UpArrow;</span></th>
                    </tr>
                </thead>
                <tbody>
                     <?php
                   $sql = "SELECT * FROM `uploadfile` WHERE category='GroupD' ORDER BY id DESC";
                   $query = mysqli_query($con,$sql);
                   while($row = mysqli_fetch_assoc($query))
                   {
                       ?>
                           <tr>
                            <td><?= $row['setnumber'] ?></td>
                            
                            <td><?= $row['examdate'] ?></td>
                            <td>
                                <a href="../admin/uploadfile/<?= $row['pdf'] ?>" target="_blank"> 
                                <p class="status ssc">Download Pdf</p></a>
                            </td>
                            <td>
                                <a href="<?= $row['link'] ?>"> 
                                <p class="status ssc">Solution</p></a>
                            </td> 
                        </tr>
                       <?php
                   }
                 ?>
                   
                </tbody>
            </table>
        </section>
        <section class="table__body content"  id="content5">
            <table>
                <thead>
                    <tr>
                        <th> Set Number <span class="icon-arrow">&UpArrow;</span></th>
                        <th> Exam Date <span class="icon-arrow">&UpArrow;</span></th>
                        <th> preview & dawnload <span class="icon-arrow">&UpArrow;</span></th>
                        <th> Solution Video <span class="icon-arrow">&UpArrow;</span></th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                   $sql = "SELECT * FROM `uploadfile` WHERE category='SSC' ORDER BY id DESC";
                   $query = mysqli_query($con,$sql);
                   while($row = mysqli_fetch_assoc($query))
                   {
                       ?>
                           <tr>
                            <td><?= $row['setnumber'] ?></td>
                            
                            <td><?= $row['examdate'] ?></td>
                            <td>
                                <a href="../admin/uploadfile/<?= $row['pdf'] ?>" target="_blank"> 
                                <p class="status ssc">Download Pdf</p></a>
                            </td>
                            <td>
                                <a href="<?= $row['link'] ?>"> 
                                <p class="status ssc">Solution</p></a>
                            </td> 
                        </tr>
                       <?php
                   }
                 ?>
                   
                </tbody>
            </table>
        </section>
    </main>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var options = document.querySelectorAll('.option');
            options.forEach(function (option) {
                option.addEventListener('click', function () {
                    // Hide all content
                    document.querySelectorAll('.content').forEach(function (content) {
                        content.style.display = 'none';
                    });

                    // Show related content
                    var targetId = this.getAttribute('data-target');
                    var targetContent = document.getElementById(targetId);
                    if (targetContent) {
                        targetContent.style.display = 'block';
                    }
                });
            });

            // Automatically click the first option to activate it
            if (options.length > 0) {
                options[0].click();
            }
        });
    </script>
    <script>
        function openPDF() {
            // URL of the PDF file. Replace 'path/to/your.pdf' with your PDF file path
            var pdfUrl = 'seo.pdf';
    
            // Opening the PDF in a new window/tab
            window.open(pdfUrl, '_blank');
        }
    </script>
    <script src="script.js"></script>

</body>

</html>
    <?php
}else{
     header('location:signup.php');  
}

?>


