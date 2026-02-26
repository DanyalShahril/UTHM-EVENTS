<?php
session_start();

// Session timeout logic
$timeout_duration = 900; // 15 minutes (in seconds)
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity']) > $timeout_duration) {
    session_unset();     // Unset session variables
    session_destroy();   // Destroy session
    header("Location: index.php"); // Redirect to login page
    exit();
}

// Update the last activity time
$_SESSION['last_activity'] = time();

// If the user is not logged in, redirect to the login page
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: index.php");
    exit();
}

// Continue with your page logic (e.g., displaying dashboard, etc.)
?>

<!DOCTYPE html>
<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <title>UTHM-Event Announcement</title>
        <link rel="icon" type="image/png" href="/images/UTHM.png">
        <?php require 'utils/styles.php';?>
      
        
    
            </head>
    <body>
        <?php require 'utils/header.php'; ?>
        <div class = "content">
            <div class = "container">
                <div class = "col-md-12">
                    <h1 style="color:#000080 ; font-size:42px ; font-style:bold "><strong>  Fnd your Favourite Faculty events:</strong></h1>
            </div>
            
            
            <div class="container">
            <div class="col-md-12">
            <hr>
            </div>
            </div>
            
            <div class="row">
                <section>
                    <div class="container">
                        <div class="col-md-6">
                            <img src="images/fsktm.jpg" class="img-responsive">
                        </div>
                        <div class="subcontent col-md-6">
                        
                            <h1 style="color:#003300 ; font-size:38px ;" ><u><strong>FSKTM</strong></u></h1><!--title-->
                            <p>
                                EMBRACE YOUR INFORMATION TECHNICALS SKILLS BY PARTICIPATING IN OUR EVENTS!
                            </p>
                            
                            <br><br>
                        <?php $id=1;
                        echo
                             '<a class="btn btn-default"  href="viewEvent.php?id='.$id.'"> <span class="glyphicon glyphicon-circle-arrow-right"></span>View FSKTM Events</a>'
                        ?>
                             </div>
                    </div>
                </section>
            </div>
            
            <div class="container">
            <div class="col-md-12">
            <hr>
            </div>
            </div>

            <div class="row">
                <section>
                    <div class="container">
                        <div class="col-md-6">
                            <img src="images/fkee.jpg" class="img-responsive">
                        </div>
                        <div class="subcontent col-md-6">
                            <h1 style="color:#003300 ; font-size:38px ;"><strong><u>FKEE</u></strong></h1><!--title-->
                            <p>
                                JOIN US FOR DIFFERENT TYPE OF EVENT THAT WILL BLOW UP YOUR MIND
                            </p>
                            
                            <br><br>
                            <?php 
                            $id=2;
                            echo
                             '<a class="btn btn-default" href="viewEvent.php?id='.$id .'"> <span class="glyphicon glyphicon-circle-arrow-right"></span>View FKEE Events</a>'
                        ?>
                        </div>
                    </div>
                </section>
            </div>
            
            <div class="container">
            <div class="col-md-12">
            <hr>
            </div>
            </div>

            <div class="row">
                <section>
                    <div class="container">
                        <div class="col-md-6">
                            <img src="images/fptp.jpg" class="img-responsive">
                        </div>
                        <div class="subcontent col-md-6">
                            <h1 style="color:#003300 ; font-size:38px ;"><strong><u>FPTP</strong></u></h1><!--title-->
                            <p>
                                EMBRACE YOUR CONFIDENCE BY PARTICIPATING IN OUR  EVENTS!
                            </p>
                            
                            <br><br>
                            <?php 
                            $id=3;
                            echo
                             '<a class="btn btn-default" href="viewEvent.php?id='.$id .'"> <span class="glyphicon glyphicon-circle-arrow-right"></span>View FPTP Events</a>'
                        ?>
                        </div>
                    </div>
                </section>
            </div>
            
            <div class="container">
            <div class="col-md-12">
                <hr>
            </div>
            </div>

            <div class="row">
                <section>
                    <div class="container">
                        <div class="col-md-6">
                            <img src="images/fkaab.jpg" class="img-responsive">
                        </div>
                        <div class="subcontent col-md-6">
                            <h1 style="color:#003300 ; font-size:38px ;"><strong><u>FKAAB</u></strong></h1><!--title-->
                            <p>
                                 IF YOU ARE BRAVE ENOUGH COM JOIN OUR EVENTS THAT HELD BY PROFESIONALS ORGANIZERS!
                            </p>
                            
                            
                            <br><br><br>
                            <?php 
                            $id=4;
                            echo
                             '<a class="btn btn-default" href="viewEvent.php?id='.$id .'"> <span class="glyphicon glyphicon-circle-arrow-right"></span>View FKAAB Events</a>'
                        ?>
                        </div>
                    </div>
                </section>
            </div>
        </div>
  
        <?php require 'utils/footer.php'; ?>
    </body>
</html>