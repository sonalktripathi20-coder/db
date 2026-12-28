<!-- Start::app-content -->
<div class="main-content app-content">
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
            <div class="my-auto">
                <nav>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="<?php echo base_url().'guestdashboard';?>">Dashboard</a></li>
                        <li class="breadcrumb-item">Exhibitionwise Visitors</li>
                    </ol>
                </nav>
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
                                        <th>View Visitors</th> 
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i = 1;
                                        if(is_array($data['exhibition'])):
                                        foreach ($data['exhibition'] as $vl): 
                                    ?>
                                    <tr>
                                        <td><?php echo $i++?></td>
                                        <td><?php echo $vl['e_name'];?></td>
                                        <td><a href="<?php echo base_url().'guestvisitors/'.$vl['e_id'];?>"><i class="ri-eye-line"></i></a></td>                                       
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

    
  