<div class="main-content app-content">
    <div class="container-fluid">  
        <!-- Page Header -->
        <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
            <div class="my-auto">
                <nav>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="<?php echo base_url();?>">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?php echo base_url().'exhibition';?>">Exhibition</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Add Exhibition</li>
                    </ol>
                </nav>
            </div>            
        </div>
        <!-- Page Header Close -->  
        <div class="col-xl-12">
            <div class="card custom-card">                
                <div class="card-header justify-content-between">
                    <div class="card-title">Add Exhibition</div>                    
                </div>
                <div class="card-body">
                    <?php
                        $attributes = array('class' => 'form row g-3 mt-0', 'id' => 'add_exhibitionform');
                        echo form_open('', $attributes);
                    ?>  
                        <div class="col-md-4">
                            <label class="form-label">Starting Date</label>
                            <input type="date" name="sdate" class="form-control" value="<?php echo date('Y-m-d');?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Ending Date</label>
                            <input type="date" name="edate" class="form-control" value="<?php echo date('Y-m-d');?>">
                        </div>                        
                        <div class="col-lg-4">
                            <label for="form-label">Companies</label>
                                <select class="js-example-basic-single form-select" name="cid">
                                <?php
                                if(is_array($data['companies_list'])):
                                    foreach ($data['companies_list'] as $cl): 
                                ?>
                                <option value="<?php echo $cl['c_id']?>"><?php echo $cl['c_name'];?></option>
                                <?php 
                                    endforeach;
                                    endif;
                                ?>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Exhibition Name</label>
                            <input type="text" name="ename" class="form-control" placeholder="Enter Exhibition Name">
                        </div>
                        <div class="col-md-8">
                            <label class="form-label">Exhibition Location</label>
                            <input type="text" name="elocations" class="form-control" placeholder="Enter Exhibition Location">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Exhibition Narration</label>
                            <input type="text" name="enarration" class="form-control" placeholder="Enter Exhibition Narration">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Exhibition Msg 1 </label>
                            <input type="text" name="emsg1" class="form-control" placeholder="Enter Exhibition Message 1">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Exhibition Msg 2</label>
                            <input type="text" name="emsg2" class="form-control" placeholder="Enter Exhibition Message 2">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Exhibition Msg 3</label>
                            <input type="text" name="emsg3" class="form-control" placeholder="Enter Exhibition Message 3">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Exhibition Msg 4</label>
                            <input type="text" name="emsg4" class="form-control" placeholder="Enter Exhibition Message 4">
                        </div>
                        <div class="col-md-6">
                            <label for="inputState" class="form-label">Exhibition Status</label>
                            <select id="inputState" class="form-select form-select-lg" name="estatus">
                                <option value="1">Active</option>
                                <option value="0">De-active</option>
                            </select>
                        </div>                        
                        <div class="col-12">
                            <button type="submit" class="btn btn-success-light btn-wave" id="add_exhibition">Save</button>
                            <a href="<?php echo base_url().'exhibition'?>" class="btn btn-danger-light btn-wave">Back</a>
                        </div>
                    <?php echo form_close();?>

                </div>
            </div>
        </div>                
    </div>
</div>

