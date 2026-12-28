<!-- Start::app-content -->
<div class="main-content app-content">
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
            <div class="my-auto">
                <nav>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="<?php echo base_url().'guestdashboard';?>">Dashboard</a></li>
                        <li class="breadcrumb-item"><?php echo $data['e']['e_name'].' - Visitor';?></li>
                    </ol>
                </nav>
            </div> 

            <div class="d-flex my-xl-auto right-content align-items-center">
                <div class="mb-xl-0">
                    <a href="<?php echo base_url().'addguestvisitor/'.$data['e']['e_id'];?>" class="btn btn-primary label-btn">
                        <i class="ri-file-add-line label-btn-icon me-2"></i>Add <?php echo $data['e']['e_name'].' - Visitor';?>
                    </a>
                    <a href="<?php echo base_url().'addguestvisitor/'.$data['e']['e_id'].'?scan=1';?>" class="btn btn-success label-btn">
                        <i class="ri-qr-scan-2-line label-btn-icon me-2"></i>Scan Visiting Card
                    </a>                   
                </div>
            </div> 
        </div>
        <!-- Page Header Close -->
        <!-- Start:: row-4 -->
        <div class="row">
            <div class="col-xl-12">
                <div class="card custom-card">              
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="file-export" class="table table-bordered text-nowrap w-100">
                                <thead>
                                    <tr>
                                        <th>SR No.</th>
                                        <th>Name</th>                                        
                                        <th>Mobile No.</th>
                                        <th>Email Id.</th> 
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i = 1;
                                        if(is_array($data['visitor_list'])):
                                        foreach ($data['visitor_list'] as $vl): 
                                    ?>
                                    <tr>
                                        <td><?php echo $i++?></td>
                                        <td><?php echo $vl['v_name'];?></td>
                                        <td><?php echo $vl['v_isdcode'].'-'.$vl['v_mobile'];?></td>
                                        <td><?php echo $vl['v_email'];?></td>
                                    </tr>
                                    <?php 
                                        endforeach;
                                        endif;
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End:: row-4 -->
    </div>
</div>
<!-- End::app-content -->

    
  