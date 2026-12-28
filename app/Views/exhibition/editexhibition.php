<div class="main-content app-content">
    <div class="container-fluid">  
        <!-- Page Header -->
        <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
            <div class="my-auto">
                <nav>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="<?php echo base_url();?>">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?php echo base_url().'exhibition';?>">Exhibition</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Edit Exhibition</li>
                    </ol>
                </nav>
            </div>            
        </div>
        <!-- Page Header Close -->  
        <div class="col-xl-12">
            <div class="card custom-card">                
                <div class="card-header justify-content-between">
                    <div class="card-title">Edit Exhibition</div>                    
                </div>
                <div class="card-body">
                    <?php
                        $attributes = array('class' => 'form row g-3 mt-0', 'id' => 'update_exhibitionform');
                        echo form_open('', $attributes);
                    ?>  
                        <div class="col-md-4">
                            <label class="form-label">Starting Date</label>
                            <input type="date" name="sdate" class="form-control" value="<?php echo $data['e']['e_sdate'];?>">
                            <input type="hidden" id = "e_id" class="form-control" value="<?php echo $data['e']['e_id']?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Ending Date</label>
                            <input type="date" name="edate" class="form-control" value="<?php echo $data['e']['e_edate'];?>">
                        </div>                        
                        <div class="col-lg-4">
                            <label for="form-label">Companies</label>
                            <select id="inputState" class="js-example-basic-single form-select" name="cid">
                                <?php
                                if(is_array($data['companies_list'])):
                                    foreach ($data['companies_list'] as $cl): 
                                ?>
                                <option value="<?php echo $cl['c_id']?>" <?php if($cl['c_id']==$data['e']['c_id']): ?>
                                 selected
                                <?php endif;?>><?php echo $cl['c_name']?></option>
                                <?php 
                                    endforeach;
                                    endif;
                                ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Exhibition Name</label>
                            <input type="text" name="ename" class="form-control" placeholder="Enter Exhibition Name" value="<?php echo $data['e']['e_name'];?>">
                        </div>
                        <div class="col-md-8">
                            <label class="form-label">Exhibition Location</label>
                            <input type="text" name="elocations" class="form-control" placeholder="Enter Exhibition Location" value="<?php echo $data['e']['e_location'];?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Exhibition Narration</label>
                            <input type="text" name="enarration" class="form-control" placeholder="Enter Exhibition Narration" value="<?php echo $data['e']['e_narration'];?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Exhibition Msg 1 </label>
                            <input type="text" name="emsg1" class="form-control" placeholder="Enter Exhibition Message 1" value="<?php echo $data['e']['e_msg1'];?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Exhibition Msg 2</label>
                            <input type="text" name="emsg2" class="form-control" placeholder="Enter Exhibition Message 2" value="<?php echo $data['e']['e_msg2'];?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Exhibition Msg 3</label>
                            <input type="text" name="emsg3" class="form-control" placeholder="Enter Exhibition Message 3" value="<?php echo $data['e']['e_msg3'];?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Exhibition Msg 4</label>
                            <input type="text" name="emsg4" class="form-control" placeholder="Enter Exhibition Message 4" value="<?php echo $data['e']['e_msg4'];?>">
                        </div>
                        <div class="col-md-6">
                            <label for="inputState" class="form-label">Services Status</label>
                            <select id="inputState" class="form-select form-select-lg" name="estatus">
                                <option value="1" <?php if ($data['e']['e_status']=='1'): ?>selected<?php endif ?>>Active</option>
                                <option value="0" <?php if ($data['e']['e_status']=='0'): ?>selected<?php endif ?>>De-active</option>
                            </select>
                        </div>
                        
                        <div class="col-12">
                            <button type="submit" class="btn btn-success-light btn-wave" id="update_exhibition">Edit Details</button>
                            <a href="<?php echo base_url().'exhibition'?>" class="btn btn-danger-light btn-wave">Back</a>
                        </div>
                    <?php echo form_close();?>
                </div>
            </div>
        </div>                
    </div>
</div>

