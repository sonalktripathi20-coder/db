<div class="main-content app-content">
    <div class="container-fluid">  
        <!-- Page Header -->
        <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
            <div class="my-auto">
                <nav>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="<?php echo base_url();?>">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?php echo base_url().'inquiry';?>">Inquiry</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Edit Inquiry</li>
                    </ol>
                </nav>
            </div>            
        </div>
        <!-- Page Header Close -->  
        <div class="col-xl-12">
            <div class="card custom-card">                
                <div class="card-header justify-content-between">
                    <div class="card-title">Edit Inquiry</div>                    
                </div>
                <div class="card-body">
                    <?php
                        $attributes = array('class' => 'form row g-3 mt-0', 'id' => 'update_inquiryform');
                        echo form_open('', $attributes);
                    ?>  
                        <div class="col-md-3">
                            <label class="form-label">Date</label>
                            <input type="date" name="idate" class="form-control" value="<?php echo $data['inq']['i_date'];?>">
                        </div>                        

                        <div class="col-md-4">
                            <label class="form-label">Inquiry Name</label>
                            <input type="text" name="iname" class="form-control" placeholder="Enter Inquiry Name" value="<?php echo $data['inq']['i_name']?>">

                            <input type="hidden" id = "i_id" class="form-control" value="<?php echo $data['inq']['i_id']?>">
                        </div>  

                        <div class="col-lg-2">
                            <label for="form-label">ISD CODE</label>
                                <select id="isdcode" class="js-example-basic-single form-select" name="isdcode">
                                <?php
                                if(is_array($data['country_list'])):
                                    foreach ($data['country_list'] as $code): 
                                ?>
                                 <option value="<?php echo $code['country_code']?>" <?php if($code['country_code']==$data['inq']['i_isdcode']): ?>
                                 selected
                                <?php endif;?>><?php echo $code['country_code'].' - '.$code['country_name']?></option>
                                <?php 
                                    endforeach;
                                    endif;
                                ?>
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Mobile No.</label>
                            <input type="number" name="imobile" class="form-control" placeholder="Enter Inquiry Mobile No." value="<?php echo $data['inq']['i_mobile']?>">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Email Id.</label>
                            <input type="text" name="iemail" class="form-control" placeholder="Enter Inquiry Email Id." value="<?php echo $data['inq']['i_email']?>">
                        </div>

                        <div class="col-lg-3">
                            <label for="form-label">Service</label>
                                <?php $service_array = explode(" , ",$data['inq']['i_services']);?>
                                <select class="js-example-basic-single form-select" name="services[]" id="services" multiple="">
                                <?php
                                if(is_array($data['services_list'])):
                                    foreach ($data['services_list'] as $sl): 
                                ?>
                                <option value="<?php echo $sl['s_id']?>" <?php if(in_array($sl['s_id'],$service_array)): ?>
                                    selected 
                                <?php endif;?>><?php echo $sl['s_name'];?></option>
                                <?php 
                                    endforeach;
                                    endif;
                                ?>
                            </select>
                        </div>

                        <div class="col-lg-3">
                            <label for="form-label">Sources</label>
                                <select class="js-example-basic-single form-select" name="isid">
                                <?php
                                if(is_array($data['inquirysource_list'])):
                                    foreach ($data['inquirysource_list'] as $is): 
                                ?>
                                <option value="<?php echo $is['is_id']?>" <?php if($is['is_id']==$data['inq']['is_id']): ?>
                                 selected
                                <?php endif;?>><?php echo $is['is_name'];?></option>
                                <?php 
                                    endforeach;
                                    endif;
                                ?>
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Source Reference</label>
                            <input type="text" name="references" class="form-control" placeholder="Enter Inquiry Source Reference" value="<?php echo $data['inq']['i_reference']?>">
                        </div>

                        <div class="col-md-8">
                            <label class="form-label">Address</label>
                            <input type="text" name="address" class="form-control" placeholder="Enter Inquiry Address" value="<?php echo $data['inq']['i_address']?>">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">pincode</label>
                            <input type="number" name="pincode" class="form-control" placeholder="Enter Inquiry Pincode" value="<?php echo $data['inq']['i_pincode']?>">
                        </div>

                        <div class="col-md-12">
                            <label class="form-label">Narration</label>
                            <input type="text" name="narration" class="form-control" placeholder="Enter Inquiry Narration" value="<?php echo $data['inq']['i_desc']?>">
                        </div>
                            
                        <div class="col-md-4">
                            <label for="inputState" class="form-label">Inquiry Status</label>
                            <select id="inputState" class="form-select form-select-lg" name="status">
                                <option value="1" <?php if ($data['inq']['i_status']=='1'): ?>selected<?php endif ?>>Active</option>
                                <option value="0" <?php if ($data['inq']['i_status']=='0'): ?>selected<?php endif ?>>De-active</option>
                            </select>
                        </div>
                        
                        <div class="col-12">
                            <button type="submit" class="btn btn-success-light btn-wave" id="update_inquiry">Edit Details</button>
                            <a href="<?php echo base_url().'inquiry'?>" class="btn btn-danger-light btn-wave">Back</a>
                        </div>
                    <?php echo form_close();?>
                </div>
            </div>
        </div>                
    </div>
</div>

