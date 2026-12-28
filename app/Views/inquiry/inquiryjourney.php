<div class="page">
    <!-- Start::app-content -->
    <div class="main-content app-content">
        <div class="container-fluid">
            <!-- Page Header -->
            <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
                <div class="my-auto">
                    <h5 class="page-title fs-21 mb-1">Inquiry</h5>
                    <nav>
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="<?php echo base_url();?>">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="<?php echo base_url().'inquiry';?>">Inquiry</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Inquiry Details</li>
                        </ol>
                    </nav>
                </div>                    
            </div>
            <!-- Page Header Close -->

            <!-- Start::row-1 -->
            <div class="row">
                <div class="col-md-12 col-xl-12">
                    <div class=" main-content-body-invoice">
                        <div class="card card-invoice">
                            <div class="card-body">                                
                                <h5>View <?php echo $data['inq']['i_name'].' Details';?></h5>
                                <div class="row mt-4">    
                                    <div class="col">
                                        <div class="col-md">
                                            <label class="text-gray-6">View Contact Person</label>
                                            <div class="billed-to">
                                                <p>Contact Person Name : <?php echo $data['inq']['i_name']?></p>
                                                <p>Mobile Number : <?php echo $data['inq']['i_isdcode'].'-'.$data['inq']['i_mobile'];?></p>
                                                <p>Email : <?php echo $data['inq']['i_email'];?></p>
                                                <p>Address  : <?php echo $data['inq']['i_address'].'-'.$data['inq']['i_pincode'];?></p>
                                                <p>Services : <?php echo $data['inq']['s_name'];?></p>
                                                <p>Inquiry Sources & References : <?php echo $data['inq']['is_name'].' - '.$data['inq']['i_reference'];?></p>
                                            </div>
                                        </div>                                    
                                    </div>
                                    <div class="col">                                    
                                        <div class="col-md">
                                            <label class="text-gray-6">View Inquiry Details</label>
                                            <div class="billed-to">
                                                <p>Inquiry Date : <?php echo date('d-M-Y',strtotime($data['inq']['i_date']));?></p>
                                                <p>Inquiry For : <?php echo $data['inq']['i_desc']?></p>
                                                <p>Inquiry Status : <?php echo $data['inq']['ij_name']?></p>
                                            </div>
                                        </div>                                    
                                    </div>
                                </div>
                                
                                <div class="table-responsive mt-4">
                                    <table class="table table-invoice border text-md-nowrap mb-0">
                                        <thead>
                                            <tr>                                                   
                                                <th>SR No.</th>
                                                <th>Inquiry Remarks Date</th>
                                                <th>Inquiry Journey</th>
                                                <th>Inquiry Remarks Description</th> 
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php 
                                            $i = 1;
                                            if(is_array($data['inquiry_remarks'])):
                                            foreach ($data['inquiry_remarks'] as $ir): 
                                            ?>
                                            <tr>
                                                <td><?php echo $i++?></td>
                                                <td><?php echo date('d-M-Y',strtotime($ir['ir_date']));?></td>
                                                <td><?php echo $ir['ij_name']?></td>
                                                <td><?php echo $ir['ir_description']?></td>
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
                </div><!-- COL-END -->
            </div>
            <!--End::row-1 -->

        </div>
    </div>
    <!-- End::app-content -->    
</div>

    
   