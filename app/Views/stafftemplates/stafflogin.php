<!DOCTYPE html>
<html lang="en" dir="ltr" data-nav-layout="vertical" data-vertical-style="overlay" data-theme-mode="light" data-header-styles="light" data-menu-styles="light" data-toggled="close">

<head>
    <meta charset="UTF-8">
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Staff Login - Drishya Solutions</title>
    <link rel="icon" href="<?php echo base_url().'assets/images/brand-logos/favicon.ico'?>" type="image/x-icon">
    <script src="<?php echo base_url().'assets/js/authentication-main.js'?>"></script>
    <link id="style" href="<?php echo base_url().'assets/libs/bootstrap/css/bootstrap.min.css'?>" rel="stylesheet">
    <link href="<?php echo base_url().'assets/css/styles.min.css'?>" rel="stylesheet">
    <link href="<?php echo base_url().'assets/css/icons.min.css'?>" rel="stylesheet">
</head>

<body>
    <div class="container-fluid custom-page">
        <div class="row bg-white">
            <div class="col-md-6 col-lg-6 col-xl-7 d-none d-md-flex bg-primary-transparent-3">
                <div class="row w-100 mx-auto text-center">
                    <div class="col-md-12 my-auto mx-auto w-100">
                        <img src="<?php echo base_url().'assets/images/media/pngs/5.png'?>" class="my-auto ht-xl-80p wd-md-100p wd-xl-80p mx-auto" alt="logo">
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-6 col-xl-5 bg-white py-4">
                <div class="login d-flex align-items-center py-2">
                    <div class="container p-0">
                        <div class="row">
                            <div class="col-md-10 col-lg-10 col-xl-9 mx-auto">
                                <div class="card-sigin">
                                    <div class="mb-4 d-flex">
                                        <a href="<?php echo base_url().'stafflogin';?>" class="header-logo">
                                            <img src="<?php echo base_url().'assets/images/brand-logos/desktop-logo.png'?>" style="height: 55px;" class="desktop-logo" alt="logo">
                                        </a>
                                    </div>
                                    <div class="main-signup-header">
                                        <h3>Staff Portal</h3>
                                        <h6 class="fw-medium mb-4 fs-15 text-muted">
                                            Sign in to add visitor details, view your appointments &amp; tasks.
                                        </h6>

                                        <?php if (session()->getFlashdata('staff_error')): ?>
                                            <div class="alert alert-danger"><?php echo esc(session()->getFlashdata('staff_error')); ?></div>
                                        <?php endif; ?>

                                        <form method="post" action="<?php echo base_url().'stafflogin/auth'; ?>">
                                            <div class="form-group mb-3">
                                                <label class="form-label">Staff Gmail or Mobile Number</label>
                                                <input class="form-control" name="login" type="text" required placeholder="e.g. rahul@gmail.com or 9876543210">
                                            </div>
                                            <div class="form-group mb-3">
                                                <label class="form-label">Password</label>
                                                <input class="form-control" name="password" type="password" required placeholder="Enter staff password">
                                            </div>
                                            <button type="submit" class="btn btn-primary w-100" id="staffSignInBtn">Sign In as Staff</button>
                                        </form>

                                        <div class="mt-4 pt-3 border-top d-flex flex-wrap justify-content-between gap-2 fs-13">
                                            <a href="<?php echo base_url();?>" class="text-muted"><i class="ri-shield-user-line me-1"></i>Admin Login</a>
                                            <a href="<?php echo base_url().'guestlogin';?>" class="text-muted"><i class="ri-user-line me-1"></i>Guest (Booth Only)</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="<?php echo base_url().'assets/libs/bootstrap/js/bootstrap.bundle.min.js'?>"></script>
</body>
</html>
