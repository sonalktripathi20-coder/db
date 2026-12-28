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
                                
                                <div class="card-body">
                                    <?php
                                        $attributes = array('class' => 'form row g-3 mt-0', 'id' => 'update_inquiryremarkform');
                                        echo form_open('', $attributes);
                                    ?>  
                                        <div class="col-md-6">
                                            <label class="form-label">Followup Date</label>
                                            <input type="date" name="date" class="form-control" value="<?php echo $data['inq']['i_followupdate'];?>">
                                            <input type="hidden" id = "i_id" class="form-control" value="<?php echo $data['inq']['i_id'];?>">
                                        </div>

                                        <div class="col-lg-6">
                                            <label for="form-label">Inquiry Status</label>
                                                <select class="js-example-basic-single form-select" name="ijid">
                                                <?php
                                                if(is_array($data['inquiry_journey'])):
                                                    foreach ($data['inquiry_journey'] as $ij): 
                                                ?>
                                                <option value="<?php echo $ij['ij_id']?>"><?php echo $ij['ij_name'];?></option>
                                                <?php 
                                                    endforeach;
                                                    endif;
                                                ?>
                                            </select>
                                        </div> 

                                        <div class="col-md-12">
                                            <label class="form-label">Inquiry Remarks</label>
                                            <input type="text" name="remark" class="form-control" placeholder="Enter Inquiry Remarks">
                                        </div>
                                                                                
                                        <div class="col-12">
                                            <button type="submit" class="btn btn-success-light btn-wave" id="update_inquiryremark">Update Inquiry Status</button>
                                            <a href="<?php echo base_url().'inquiry'?>" class="btn btn-danger-light btn-wave">Back</a>
                                        </div>
                                    <?php echo form_close();?>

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

    
   