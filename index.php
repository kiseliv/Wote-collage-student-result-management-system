<?php
error_reporting(0);
include('includes/config.php'); 
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>Student Result Management System</title>
        <!-- Favicon-->
        <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />
        <!-- Core theme CSS (includes Bootstrap)-->
        <link href="css/styles.css" rel="stylesheet" />
        <style>
            .h1{
                text-align: center;
            }
        </style>
    </head>
    <body>
        <!-- Responsive navbar-->
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
            <div class="container">
              <a class="navbar-brand" href="index.php" 
   style="text-transform: uppercase; /* Make text uppercase */
          background-color: darkgreen; /* Dark green background */
          color: white; /* White text */
          display: inline-block; /* Keep background wrapping around text */
          padding: 10px 20px; /* Add spacing around the text */
          border-radius: 5px; /* Slightly rounded edges */
          font-weight: bold; /* Make text bold */
          text-decoration: none; /* Remove underline */">
    Wote Student Result Processing Management System
</a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                        <li class="nav-item"><a class="nav-link active" aria-current="page" href="#!">Home</a></li>
                        <li class="nav-item"><a class="nav-link active" href="find-result.php">Students</a></li>
                        <li class="nav-item"><a class="nav-link active" href="admin-login.php">Admin</a></li>
                    </ul>
                </div>
            </div>
        </nav>
        <!-- Header - Set the background image for the header -->
<header class="py-5 bg-image-full" style="background-image: url('images/wote ttti.jpeg'); text-align: center; position: relative;">
    <br><br>
    <h1 id="title" 
        style="text-transform: uppercase; /* Make text uppercase */
               background-color: blue; /* Blue background */
               color: white; /* White text */
               display: inline-block; /* Adjust width to text */
               padding: 15px 30px; /* Add some spacing */
               border-radius: 10px; /* Smooth rounded edges */
               font-size: 28px; /* Adjust font size */
               font-weight: bold;">
        Wote Student Result Processing Management System
    </h1>
</header>


<style>
    /* Centering the H1 */
    #title {
        text-align: center;
        opacity: 0; /* Initially hidden */
        text-transform: uppercase; /* Make text uppercase */
        background-color: blue; 
        color: white; /* White text for contrast */
        padding: 15px 30px;
        border-radius: 10px; /* Smooth rounded edges */
        font-size: 28px; /* Adjust font size */
        font-weight: bold;
        display: inline-block;
        animation: fadeInScale 0.8s ease-in-out forwards;
        animation-delay: 1s; /* Delay of 0.5s */
        margin: auto; /* Center horizontally */
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
    }

    /* Keyframes for fading in and scaling effect */
    @keyframes fadeInScale {
        0% {
            opacity: 0;
            transform: translate(-50%, -50%) scale(0.8); /* Start smaller */
        }
        100% {
            opacity: 1;
            transform: translate(-50%, -50%) scale(1); /* Full size */
        }
    }
</style>



    
        </header>
        <!-- Content section-->
        <section class="py-5">
            <div class="container my-5">
                <div class="row justify-content-center">
                    <div class="col-lg-6">
                        <h2>Notice Board</h2>
                        <hr color="#000" />
                        <marquee direction="up"  onmouseover="this.stop();" onmouseout="this.start();">
                   <ul>
 <?php $sql = "SELECT * from tblnotice";
$query = $dbh->prepare($sql);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($query->rowCount() > 0)
{
foreach($results as $result)
{   ?>                      
<li><a href="notice-details.php?nid=<?php echo htmlentities($result->id);?>" target="_blank"><?php echo htmlentities($result->noticeTitle);?></li>
<?php }} ?>

                   </ul>
               </marquee>

                    </div>
                </div>
            </div>
        </section>


<footer class="py-5" style="background-color: green; text-align: center; overflow: hidden; white-space: nowrap; position: relative;">
    <div class="scrolling-wrapper">
        <p class="scrolling-text">
            Wote Student Result Processing Management System | Copy Right @ 2025 School Result Management System || You can contact us through our email woteinstitute@gmail.com and we will be ready to serve you.
        </p>
        
        
    </div>
</footer>

<style>
    .scrolling-wrapper {
        display: flex;
        width: 200%; /* Make the container twice the width to allow smooth scrolling */
    }

    .scrolling-text {
        flex-shrink: 0;
        width: 100%;
        text-transform: uppercase;
        font-size: 20px;
        font-weight: bold;
        color: white;
        padding: 10px;
        animation: moveLeft 40s linear infinite;
    }

    @keyframes moveLeft {
        0% {
            transform: translateX(0); /* Start from the default position */
        }
        100% {
            transform: translateX(-100%); /* Move completely to the left */
        }
    }
</style>




        <!-- Bootstrap core JS-->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
        <!-- Core theme JS-->
        <script src="js/scripts.js"></script>
    </body>
</html>
