<!-- Start::app-content -->
<style type="text/css">
.box1{
    margin:35px 0px 10px 35px;    
    background-position: center;    
 }  
 .box2{
    margin:35px 0px 10px 20px;    
    background-position: center;    
 }    
  .box3{
    margin:10px 0px 10px 110px;    
    background-position: center;    
 } 
 .box4{
    margin:10px 0px 10px 110px;    
    background-position: center;    
 } 
 .box5{
    margin:35px 0px 10px -5px;    
    background-position: center;    
 } 
.box6{
    margin:10px 0px 10px 115px;     
    background-position: center;    
 } 
  .dashboardicons{
    width: 100px;
    height: 100px;  
    padding: 10px; 
    box-shadow: 0px 1px 10px 5px rgba(0, 0, 0, 0.5); 
  }  
</style>
        <div class="main-content app-content">
            <div class="container-fluid">
                <!-- Page Header -->
                <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
                    <div>
                        <h4 class="mb-0">Hi, Team !!!</h4>
                    </div>
                    <div class="main-dashboard-header-right">
                    </div>
                </div>

                <!-- End Page Header -->
                <!-- body -->
                <div class="row">

                    <div class="col-xl-4 col-lg-6 col-md-6 col-xm-12">
                        <a href="<?php echo base_url().'exhibition' ;?>">
                        <div class="card overflow-hidden sales-card bg-primary-gradient">
                            <div class="px-3 pt-3  pb-2 pt-0">
                                <div class="pb-0 mt-0">
                                    <div class="d-flex">
                                        <h4 class="fs-20 fw-bold mb-1 text-fixed-white">Exhibition</h4>
                                        <div class="box1">                                            
                                            <img src="uploads/dashboard_icons/exhibition.png" alt="guestlogin" class="dashboardicons rounded img-fluid">
                                        </div>
                                    </div>
                                </div>
                            </div>                         
                        </div>
                        </a>
                    </div>

                    <div class="col-xl-4 col-lg-6 col-md-6 col-xm-12">
                        <a href="<?php echo base_url().'guests' ;?>">
                        <div class="card overflow-hidden sales-card bg-danger-gradient">
                            <div class="px-3 pt-3  pb-2 pt-0">
                                <div class="pb-0 mt-0">
                                    <div class="d-flex">
                                         <h4 class="fs-20 fw-bold mb-1 text-fixed-white">Guest Login</h4>
                                        <div class="box2">                                           
                                            <img src="uploads/dashboard_icons/guest_login.png" alt="guestlogin" class="dashboardicons rounded img-fluid">
                                        </div>                                        
                                    </div>
                                </div>
                            </div>                           
                        </div>
                        </a>
                    </div>

                    <div class="col-xl-4 col-lg-6 col-md-6 col-xm-12">
                        <a href="<?php echo base_url().'businesscategory' ;?>">
                        <div class="card overflow-hidden sales-card bg-success-gradient">
                            <div class="px-3 pt-3  pb-2 pt-0">
                                <div class="pb-0 mt-0">
                                    <h4 class="fs-20 fw-bold mb-1 text-fixed-white">Business Category</h4>
                                    <div class="d-flex">
                                        <div class="box3">                                           
                                            <img src="uploads/dashboard_icons/business_category.png" alt="guestlogin" class="dashboardicons rounded img-fluid">
                                        </div>                                         
                                    </div>
                                </div>
                            </div>
                        </div>
                        </a>
                    </div>

                    <div class="col-xl-4 col-lg-6 col-md-6 col-xm-12">
                        <a href="<?php echo base_url().'services' ;?>">
                        <div class="card overflow-hidden sales-card bg-warning-gradient">
                            <div class="px-3 pt-3  pb-2 pt-0">
                                <div class="pb-0 mt-0">
                                    <h4 class="fs-20 fw-bold mb-1 text-fixed-white">Services</h4>
                                    <div class="d-flex">
                                        <div class="box4">                                           
                                            <img src="uploads/dashboard_icons/services.png" alt="guestlogin" class="dashboardicons rounded img-fluid">
                                        </div>                                        
                                    </div>
                                </div>
                            </div>
                        </div>
                        </a>    
                    </div>

                    <div class="col-xl-4 col-lg-6 col-md-6 col-xm-12">
                        <a href="<?php echo base_url().'visitor';?>">
                        <div class="card overflow-hidden sales-card bg-info-gradient">
                            <div class="px-3 pt-3  pb-2 pt-0">
                                <div class="pb-0 mt-0">
                                    <div class="d-flex">
                                        <h4 class="fs-20 fw-bold mb-1 text-fixed-white">Visitors - [ <?php echo $data['visitors'] ;?> ]</h4>
                                        <div class="box5">                                           
                                            <img src="uploads/dashboard_icons/visitor.png" alt="guestlogin" class="dashboardicons rounded img-fluid">
                                        </div> 
                                    </div>
                                </div>
                            </div>                            
                        </div>
                        </a>
                    </div>

                    <div class="col-xl-4 col-lg-6 col-md-6 col-xm-12">
                        <a href="<?php echo base_url().'inquiry' ;?>">
                        <div class="card overflow-hidden sales-card bg-secondary-gradient">
                            <div class="px-3 pt-3  pb-2 pt-0">
                                <div class="pb-0 mt-0">
                                    <h4 class="fs-20 fw-bold mb-1 text-fixed-white">Inquiry - [ <?php echo $data['inquiry'] ;?> ] </h4>
                                    <div class="d-flex">
                                        <div class="box6">                                           
                                            <img src="uploads/dashboard_icons/inquiry.png" alt="guestlogin" class="dashboardicons rounded img-fluid">
                                        </div>                                        
                                    </div>
                                </div>
                            </div>                           
                        </div>
                        </a>
                    </div>

                </div>
            </div>
        </div>
        <!-- End::app-content -->