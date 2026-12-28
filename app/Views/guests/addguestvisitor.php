<div class="main-content app-content">
    <div class="container-fluid">  
        <!-- Page Header -->
        <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
            <div class="my-auto">
                <nav>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="<?php echo base_url();?>">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?php echo base_url().'guestvisitors/'.$data['e']['e_id'];?>"> Visitor</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Add <?php echo $data['e']['e_name'].' - Visitor';?></li>
                    </ol>
                </nav>
            </div>            
        </div>
        <!-- Page Header Close -->  
        <div class="col-xl-12">
            <div class="card custom-card">                
                <div class="card-header justify-content-between">
                    <div class="card-title">Add <?php echo $data['e']['e_name'].' - Visitor';?></div>                    
                </div>
                <div class="card-body">
                    <?php
                        $attributes = array('class' => 'form row g-3 mt-0', 'id' => 'add_guestvisitorform');
                        echo form_open('', $attributes);
                    ?>  
                        <div class="col-md-4">
                            <label class="form-label">Name</label>
                            <input type="text" name="name" class="form-control" placeholder="Enter Visitor Name">
                            <input type="hidden" id="e_id" value="<?php echo $data['e']['e_id'];?>">
                        </div>

                        <div class="col-md-4">
                            <label for="form-label">ISD CODE</label>
                                <select id="isdcode" class="js-example-basic-single form-select" name="isdcode" >
                                    <?php
                                        if(is_array($data['country_list'])):
                                        foreach ($data['country_list'] as $code): 
                                    ?>
                                    <option value="<?php echo $code['country_code']?>"  if <?php if($code['country_code']=='91'):?> selected <?php endif;?>><?php echo $code['country_code'].' - '.$code['country_name']?></option>
                                    <?php 
                                        endforeach;
                                        endif;
                                    ?>
                                </select>                                     
                        </div> 

                        <div class="col-md-4">
                            <label class="form-label">Mobile Number</label>
                            <input type="number" name="mobile" id="mobile" class="form-control" placeholder="Enter Visitor Mobile No.">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Email Id.</label>
                            <input type="email" name="email" class="form-control" placeholder="Enter Visitor Email Id.">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Company Name</label>
                            <input type="text" name="companyname" class="form-control" placeholder="Enter Visitor Company Name">
                        </div>

                        <div class="col-lg-4">
                            <label for="form-label">Business Category</label>
                                <select class="js-example-basic-single form-select" name="bcid">
                                <?php
                                if(is_array($data['businesscategory_list'])):
                                    foreach ($data['businesscategory_list'] as $bc): 
                                ?>
                                <option value="<?php echo $bc['bc_id']?>"><?php echo $bc['bc_name'];?></option>
                                <?php 
                                    endforeach;
                                    endif;
                                ?>
                            </select>
                        </div>


                        <div class="col-md-4">
                            <label class="form-label">Services Name</label>
                            <select id="service" class="js-example-basic-single form-select" name="service[]" multiple="">
                                <?php
                                if(is_array($data['services_list'])):
                                    foreach ($data['services_list'] as $sl): 
                                ?>
                                <option value="<?php echo $sl['s_id']?>"><?php echo $sl['s_name'];?></option>
                                <?php 
                                    endforeach;
                                    endif;
                                ?>
                            </select>    
                        </div>

                        <div class="col-md-8">
                            <label class="form-label">Chapter Name</label>
                            <input type="text" name="chaptername" class="form-control" placeholder="Enter Visitor Chapter Name">
                        </div>

                        <div class="col-md-8">
                            <label class="form-label">Requirement</label>
                            <input type="text" name="requirement" class="form-control" placeholder="Enter Visitor Requirement">
                        </div>

                        <div class="col-md-4">
                            <label for="inputState" class="form-label">Visitor Status</label>
                            <select id="inputState" class="form-select form-select-lg" name="vstatus">
                                <option value="1">Active</option>
                                <option value="0">De-active</option>
                            </select>
                        </div>
                        
                        <div class="col-12">
                            <button type="submit" class="btn btn-success-light btn-wave" id="add_guestvisitor">Save</button>
                            <a href="<?php echo base_url().'guestvisitors/'.$data['e']['e_id'];?>" class="btn btn-danger-light btn-wave">Back</a>
                        </div>
                    <?php echo form_close();?>

                </div>
            </div>
        </div>                
    </div>
</div>

