<!DOCTYPE html>
<html lang="en" dir="ltr" data-nav-layout="vertical" data-vertical-style="overlay" data-theme-mode="light" data-header-styles="light" data-menu-styles="light" data-toggled="close">

<head>

    <!-- Meta Data -->
    <meta charset="UTF-8">
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title> Drishya Solutions</title>
    <meta name="Description" content="Drishya Solutions">
    <meta name="Author" content="Drishya Solutions">
    <meta name="keywords" content="Drishya Solutions expologbook crm">

    <!-- Favicon -->
    <link rel="icon" href="<?php echo base_url().'assets/images/brand-logos/favicon.ico'?>" type="image/x-icon">

    <!-- Main Theme Js -->
    <script src="<?php echo base_url().'assets/js/authentication-main.js'?>"></script>
    <script src="https://code.jquery.com/jquery-3.3.1.min.js" type="text/javascript"></script>

    <!-- Bootstrap Css -->
    <link id="style" href="<?php echo base_url().'assets/libs/bootstrap/css/bootstrap.min.css'?>" rel="stylesheet" >

    <!-- Style Css -->
    <link href="<?php echo base_url().'assets/css/styles.min.css'?>" rel="stylesheet" >

    <!-- Icons Css -->
    <link href="<?php echo base_url().'assets/css/icons.min.css'?>" rel="stylesheet" >
    <style type="text/css">
        .error{
              color: red;
        }
    </style>

</head>

<body>

    <div class="container-fluid custom-page">
        <div class="row bg-white">
            <!-- The image half -->
            <div class="col-md-6 col-lg-6 col-xl-7 d-none d-md-flex bg-primary-transparent-3">
                <div class="row w-100 mx-auto text-center">
                    <div class="col-md-12 col-lg-12 col-xl-12 my-auto mx-auto w-100">
                        <img src="<?php echo base_url().'assets/images/media/pngs/5.png'?>"
                            class="my-auto ht-xl-80p wd-md-100p wd-xl-80p mx-auto" alt="logo">
                    </div>
                </div>
            </div>
            <!-- The content half -->
            <div class="col-md-6 col-lg-6 col-xl-5 bg-white py-4">
                <div class="login d-flex align-items-center py-2">
                    <!-- Demo content-->
                    <div class="container p-0">
                        <div class="row">
                            <div class="col-md-10 col-lg-10 col-xl-9 mx-auto">
                                <div class="card-sigin">
                                    <div class="mb-5 d-flex">
                                        <a href="<?php echo base_url();?>" class="header-logo"><img src="<?php echo base_url().'/assets/images/brand-logos/desktop-logo.png'?>"  style="height: 20rem;"
                                            class="desktop-logo ht-40" alt="logo">
                                            <img src="../assets/images/brand-logos/desktop-white.png"
                                            class="desktop-white ht-40" alt="logo">
                                        </a>
                                    </div>
                                    <div class="card-sigin">
                                        <div class="main-signup-header">
                                            <h3>Welcome back!</h3>
                                            <h6 class="fw-medium mb-4 fs-17">Please sign in to continue.</h6>
                                            <?php
                                                $attributes = array('class' => 'form', 'id' => 'loginform');
                                                echo form_open('', $attributes);
                                            ?>
                                                <div class="form-group mb-3">
                                                    <label class="form-label">Username</label> <input class="form-control"
                                                        placeholder="Enter your username" name="username" type="text">
                                                </div>
                                                <div class="form-group mb-3">
                                                    <label class="form-label">Password</label> 
                                                    <input class="form-control" id = "password-input" name = "userpassword" placeholder="Enter your password" type="password">
                                                </div>
                                                <a type="submit" id = "login"  class="btn btn-primary btn-block w-100">Sign In</a>
                                             
                                            <?php
                                                echo form_close();
                                            ?>
                                            <div class="mt-4 pt-3 border-top d-flex flex-wrap justify-content-between gap-2 fs-13">
                                                <a href="<?php echo base_url().'stafflogin';?>" class="text-primary fw-semibold"><i class="ri-team-line me-1"></i>Staff Portal</a>
                                                <a href="<?php echo base_url().'guestlogin';?>" class="text-muted"><i class="ri-user-line me-1"></i>Guest (Booth)</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div><!-- End -->
                </div>
            </div><!-- End -->
        </div>
    </div>


    <!-- Bootstrap JS -->
    <script src="<?php echo base_url().'assets/libs/bootstrap/js/bootstrap.bundle.min.js'?>"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/js-sha1/0.6.0/sha1.min.js"></script>
    <script src="<?php echo base_url().'assets/js/admin/adminlogin.js';?>"></script>   
     <script src="<?php echo base_url().'assets/js/common.js';?>"></script>

    <!-- Show Password JS -->
    <script src="<?php echo base_url().'assets/js/show-password.js'?>"></script>
    <script type="text/javascript">
        base_url = '<?php echo base_url();?>';
    </script>

</body>

</html>