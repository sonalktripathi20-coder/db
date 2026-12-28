<!-- Start::app-content -->
<div class="main-content app-content">
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
            <div class="my-auto">
                <nav>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="<?php echo base_url();?>">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Exhibitionwise Visitor</li>
                    </ol>
                </nav>
            </div>            
        </div>
        <!-- Page Header Close -->
        <!-- Start:: row-4 -->
        <div class="row">
            <?php 
                $i = 1;
                if(is_array($data['exhibition_list'])):
                foreach ($data['exhibition_list'] as $el): 
            ?>                                     
                <div class="col-sm-12 col-lg-4">
                    <div class="card">
                        <div class="card-body text-center">
                            <div class="chip mt-1"><?php echo $el['e_name'];?></div>
                            <div class="chip mt-1"><?php echo $el['c_name'];?></div>
                            <div class="chip bg-primary text-fixed-white mt-1">+<?php echo  $el['footfall'];?></div>
                        </div>
                        <div class="p-4 b-t card-footer">
                            <div class="row text-center">
                                <div class="col-6 border-end text-center">
                                    <div class="text-center">
                                        <a href="<?php echo base_url().'addvisitor/'.$el['e_id'];?>" class="fw-500 text-primary"><i class="ri-links-line me-2 "></i>Register a Visitor</a>
                                    </div>
                                </div>
                                <div class="col-6 text-center">
                                    <a href="<?php echo base_url().'viewvisitors/'.$el['e_id'];?>" class="fw-500 text-primary"><i class="fa fa-user  me-2"></i>View Visitors</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php 
                endforeach;
            else:?>
                <div class="col-sm-12 col-lg-4">
                    <div class="card">
                        <div class="card-body text-center">
                            <div class="chip mt-1">No Exhibition Registered Yet</div>
                            <div class="chip bg-primary text-fixed-white mt-1">0</div>
                        </div>
                    </div>
                </div>
            <?php endif;
            ?>                                                             
        </div>                                      
                               
           
        <!-- End:: row-4 -->
    </div>
</div>
<!-- End::app-content -->

                   

    
  