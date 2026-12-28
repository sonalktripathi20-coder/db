<style>
    .mainbox 
    {
        width: 350px;
        max-height: 200px;        
    }
</style>
<!-- Start::app-content -->
<div class="main-content app-content">
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
            <div class="my-auto">
                <nav>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="<?php echo base_url();?>">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Exhibition Report</li>
                    </ol>
                </nav>
            </div>            
        </div>
        <!-- Page Header Close -->
        <div class="row">
            <?php 
                $i = 1;
                if(is_array($data['exhibition_report'])):
                foreach ($data['exhibition_report'] as $er): 
            ?>
            <div class="col-xl-3 col-lg-6 col-md-6 col-xm-12 mainbox">
                <a href="<?php echo base_url().'viewvisitorsreport/'.$er['e_id'];?>">
                <div class="card overflow-hidden sales-card bg-danger-gradient">
                    <div class="px-3 pt-3  pb-2 pt-0">
                        <div>
                            <h6 class="mb-3 fs-12 text-fixed-blue">Exhibition : <?php echo $er['e_name'];?></h6>
                        </div>
                        <div class="pb-0 mt-0">
                            <div class="d-flex">
                                <div>
                                    <h4 class="fs-15 fw-bold mb-1 text-fixed-white">Company :  <?php echo $er['c_name'];?></h4>
                                    <p class="mb-0 fs-12 text-fixed-white op-7"></p>
                                </div>
                                <span class="float-end my-auto ms-auto">
                                    
                                        <i class="ri-links-line text-fixed-white"></i>
                                        <span class="text-fixed-white op-7"><?php echo $er['footfall'];?> Visitors</span>
                                    
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                </a>
            </div> 
            <?php 
                endforeach;
                endif;
            ?>
        </div>     
           
        <!-- End:: row-4 -->
    </div>
</div>
<!-- End::app-content -->

  