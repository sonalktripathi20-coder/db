<!-- Start::app-content -->
<div class="main-content app-content">
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
            <div class="my-auto">
                <nav>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="<?php echo base_url();?>">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?php echo base_url().'exhibitionsreport'?>">Exhibition Report</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Visitor</li>
                    </ol>
                </nav>
            </div>            
        </div>
        <!-- Page Header Close -->
        <div class="row">
            <div class="col-xl-12">
                <div class="card custom-card">              
                    <div class="card-body">                                            
                        <?php form_close(); ?> 
                        <div class="table-responsive">
                            <table id="file-export" class="table table-bordered text-nowrap w-100">
                                <thead>
                                    <tr>
                                        <th>SR No.</th>
                                        <th>Date</th> 
                                        <th>Name</th>                                        
                                        <th>Mobile</th>   
                                        <th>Email</th>   
                                        <th>Company Name</th>
                                        <th>Business Category</th>
                                        <th>Services</th>
                                        <th>Requirement</th>
                                        <th>Guest</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i = 1;
                                        if(is_array($data['visitor_report'])):
                                        foreach ($data['visitor_report'] as $vr): 
                                    ?>
                                    <tr>
                                        <td><?php echo $i++?></td>
                                        <td><?php echo date('d-M-Y',strtotime($vr['v_addedDate']));?></td>
                                        <td><?php echo $vr['v_name'];?></td>
                                        <td><?php echo $vr['v_isdcode'].'-'.$vr['v_mobile'];?></td>
                                        <td><?php echo $vr['v_email'];?></td>
                                        <td><?php echo $vr['v_companyname'];?></td> 
                                        <td><?php echo $vr['bc_name'];?></td>
                                        <td><?php echo $vr['v_services'];?></td>  
                                        <td><?php echo $vr['v_requirement'];?></td>  
                                        
                                        <td><?php echo $vr['v_addedBy'];?></td>  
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

    
  