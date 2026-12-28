<div class="main-content app-content">
    <div class="container-fluid">  
        <!-- Page Header -->
        <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
            <div class="my-auto">
                <nav>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="<?php echo base_url();?>">Dashboard</a></li>
                         <li class="breadcrumb-item"><a href="<?php echo base_url().'guests';?>">GuestLogin</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Edit GuestLogin</li>
                    </ol>
                </nav>
            </div>            
        </div>
        <!-- Page Header Close -->  
        <div class="col-xl-12">
            <div class="card custom-card">                
                <div class="card-header justify-content-between">
                    <div class="card-title">Edit GuestLogin</div>                    
                </div>
                <div class="card-body">
                    <?php
                        $attributes = array('class' => 'form row g-3 mt-0', 'id' => 'update_guestloginform');
                        echo form_open('', $attributes);
                    ?>
                        <div class="col-md-4">
                            <label for="form-label">Exhibition</label>  
                            <?php $exhibition_array = explode(",",$data['gl']['gl_eid']);?>
                                <select class="js-example-basic-single form-select" name="eid[]" id="exhibition" multiple="">
                                    <?php
                                        if(is_array($data['exhibition_list'])):
                                        foreach ($data['exhibition_list'] as $el): 
                                    ?>
                                    <option value="<?php echo $el['e_id']?>" <?php if(in_array($el['e_id'],$exhibition_array)): ?>
                                            selected 
                                            <?php endif;?>><?php echo $el['e_name'];?></option>
                                    <?php 
                                        endforeach;
                                        endif;
                                    ?>
                                </select>
                        </div>


                        <div class="col-md-4">
                            <label class="form-label">Guest Name</label>
                            <input type="text" name="name" class="form-control" placeholder="Enter Guest Name" value="<?php echo $data['gl']['gl_name'];?>">
                             <input type="hidden" id = "gl_id" class="form-control" value="<?php echo $data['gl']['gl_id']?>">
                        </div>  

                        <div class="col-md-4">
                            <label class="form-label">Email Id.</label>
                            <input type="email" name="email" class="form-control" placeholder="Enter Guest Email Id." value="<?php echo $data['gl']['gl_email']?>">
                        </div>

                        <div class="col-md-4">
                            <label for="form-label">ISD CODE</label>
                                <select id="inputState" class="js-example-basic-single form-select" name="isdcode">
                                    <?php
                                        if(is_array($data['country_list'])):
                                        foreach ($data['country_list'] as $code): 
                                    ?>
                                    <option value="<?php echo $code['country_code']?>"  if <?php if($code['country_code']==$data['gl']['gl_isdcode']):?> selected <?php endif;?>><?php echo $code['country_code'].' - '.$code['country_name']?></option>
                                    <?php 
                                        endforeach;
                                        endif;
                                    ?>
                                </select>                                     
                        </div>

                         <div class="col-md-4">
                            <label class="form-label">Mobile Number</label>
                            <input type="number" name="mobile" class="form-control" placeholder="Enter Guest Mobile No." value="<?php echo $data['gl']['gl_mobile']?>">
                        </div>                        

                        <div class="col-md-4">
                            <label for="inputState" class="form-label">GuestLogin Status</label>
                            <select id="inputState" class="form-select form-select-lg" name="status">
                                <option value="1" <?php if ($data['gl']['gl_status']=='1'): ?>selected<?php endif ?>>Active</option>
                                <option value="0" <?php if ($data['gl']['gl_status']=='0'): ?>selected<?php endif ?>>De-active</option>
                            </select>
                        </div>
                        
                        <div class="col-12">
                            <button type="submit" class="btn btn-success-light btn-wave" id="update_guestlogin">Edit Details</button>
                            <a href="<?php echo base_url().'guests'?>" class="btn btn-danger-light btn-wave">Back</a>
                        </div>
                    <?php echo form_close();?>

                </div>
            </div>
        </div>                
    </div>
</div>

