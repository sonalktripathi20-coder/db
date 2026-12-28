<div class="main-content app-content">
    <div class="container-fluid">  
        <!-- Page Header -->
        <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
            <div class="my-auto">
                <nav>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="<?php echo base_url();?>">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?php echo base_url().'visitor';?>">Exhibitionwise Visitor</a></li>
                        <li class="breadcrumb-item"><a href="<?php echo base_url().'viewvisitors/'.$data['v']['v_id'];?>">Visitor</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Edit Visitor</li>
                    </ol>
                </nav>
            </div>            
        </div>
        <!-- Page Header Close -->  
        <div class="col-xl-12">
            <div class="card custom-card">                
                <div class="card-header justify-content-between">
                    <div class="card-title">Edit Visitor</div>                    
                </div>
                <div class="card-body">
                    <?php
                        $attributes = array('class' => 'form row g-3 mt-0', 'id' => 'update_visitorform');
                        echo form_open('', $attributes);
                    ?>  
                        <div class="col-md-4">
                            <label class="form-label">Name</label>
                            <input type="text" name="name" class="form-control" placeholder="Enter Visitor Name" value="<?php echo $data['v']['v_name'];?>">
                            <input type="hidden" id="v_id" value="<?php echo $data['v']['v_id'];?>">
                            <input type="hidden" id="e_id" value="<?php echo $data['v']['e_id'];?>">
                        </div>
                        <div class="col-lg-4">
                            <label for="form-label">Business Category</label>
                                <select id="category" class="js-example-basic-single form-select" name="bcid">
                                <option value = "" disabled selected>Select Business Category  </option>
                                <?php
                                if(is_array($data['businesscategory_list'])):
                                    foreach ($data['businesscategory_list'] as $bc): 
                                ?>
                                <option value="<?php echo $bc['bc_id']?>" <?php if($bc['bc_id']==$data['v']['bc_id']): ?>
                                 selected
                                 <?php endif;?>><?php echo $bc['bc_name'];?></option>
                                <?php 
                                    endforeach;
                                    endif;
                                ?>
                                 <option value="Others">Others</option>
                            </select>
                        </div>
                        
                         <div class="col-md-4">
                            <label class="form-label">Others</label>
                            <input type="text" name="others" id="others" class="form-control" placeholder="Enter Other Category">
                        </div>

                        <div class="col-md-4">
                            <label for="form-label">ISD CODE</label>
                                <select id="inputState" class="js-example-basic-single form-select" name="isdcode">
                                    <?php
                                        if(is_array($data['country_list'])):
                                        foreach ($data['country_list'] as $code): 
                                    ?>
                                    <option value="<?php echo $code['country_code']?>"  if <?php if($code['country_code']==$data['v']['v_isdcode']):?> selected <?php endif;?>><?php echo $code['country_code'].' - '.$code['country_name']?></option>
                                    <?php 
                                        endforeach;
                                        endif;
                                    ?>
                                </select>                                     
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Mobile Number</label>
                            <input type="number" name="mobile" class="form-control" placeholder="Enter Visitor Mobile No." value="<?php echo $data['v']['v_mobile'];?>">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Email Id.</label>
                            <input type="email" name="email" class="form-control" placeholder="Enter Visitor Email Id." value="<?php echo $data['v']['v_email'];?>">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Company Name</label>
                            <input type="text" name="companyname" class="form-control" placeholder="Enter Visitor Company Name" value="<?php echo $data['v']['v_companyname'];?>">
                        </div>


                        <div class="col-md-4">
                            <label class="form-label">Services Name</label>
                             <?php $service_array = explode(",",$data['v']['v_sid']);
                              
                            ?>

                            <select id="service" class="js-example-basic-single form-select" name="service[]" multiple="">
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

                        <div class="col-md-8">
                            <label class="form-label">Chapter Name</label>
                            <input type="text" name="chaptername" class="form-control" placeholder="Enter Visitor Chapter Name" value="<?php echo $data['v']['v_chaptername'];?>">
                        </div>

                        <div class="col-md-8">
                            <label class="form-label">Requirement</label>
                            <input type="text" name="requirement" class="form-control" placeholder="Enter Visitor Requirement" value="<?php echo $data['v']['v_requirement'];?>">
                        </div>
                        
                        <div class="col-md-4">
                            <label for="inputState" class="form-label">Services Status</label>
                            <select id="inputState" class="form-select form-select-lg" name="vstatus">
                                <option value="1" <?php if ($data['v']['v_status']=='1'): ?>selected<?php endif ?>>Active</option>
                                <option value="0" <?php if ($data['v']['v_status']=='0'): ?>selected<?php endif ?>>De-active</option>
                            </select>
                        </div>
                        
                        <div class="col-12">
                            <button type="submit" class="btn btn-success-light btn-wave" id="update_visitor">Edit Details</button>
                            <a href="<?php echo base_url().'viewvisitors/'.$data['v']['v_id'];?>" class="btn btn-danger-light btn-wave">Back</a>
                        </div>
                    <?php echo form_close();?>
                </div>
            </div>
        </div>                
    </div>
</div>
<script>
    $(document).on('change','#category',function(){      
        if($("#category").val()=='Others')
        {
            $('#others').prop('readonly', false);
        }
        else{
            $('#others').prop('readonly', true);
            $('#others').val('');
        }
   });
</script>
