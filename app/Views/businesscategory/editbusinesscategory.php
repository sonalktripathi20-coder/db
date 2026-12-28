<div class="main-content app-content">
    <div class="container-fluid">  
        <!-- Page Header -->
        <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
            <div class="my-auto">
                <nav>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="<?php echo base_url();?>">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?php echo base_url().'businesscategory';?>">Business Category</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Edit Business Category</li>
                    </ol>
                </nav>
            </div>            
        </div>
        <!-- Page Header Close -->  
        <div class="col-xl-12">
            <div class="card custom-card">                
                <div class="card-header justify-content-between">
                    <div class="card-title">Edit Business Category</div>                    
                </div>
                <div class="card-body">
                    <?php
                        $attributes = array('class' => 'form row g-3 mt-0', 'id' => 'update_businesscategoryform');
                        echo form_open('', $attributes);
                    ?>
                        <div class="col-md-6">
                            <label class="form-label">Business Category Name</label>
                            <input type="text" name="bcname" class="form-control" placeholder="Enter Business Category Name" value="<?php echo $data['bc']['bc_name'];?>">
                             <input type="hidden" id = "bc_id" class="form-control" value="<?php echo $data['bc']['bc_id']?>">
                        </div>
                        
                        <div class="col-md-6">
                            <label for="inputState" class="form-label">Business Category Status</label>
                            <select id="inputState" class="form-select form-select-lg" name="bcstatus">
                                <option value="1" <?php if ($data['bc']['bc_status']=='1'): ?>selected<?php endif ?>>Active</option>
                                <option value="0" <?php if ($data['bc']['bc_status']=='0'): ?>selected<?php endif ?>>De-active</option>
                            </select>
                        </div>
                        
                        <div class="col-12">
                            <button type="submit" class="btn btn-success-light btn-wave" id="update_businesscategory">Edit Details</button>
                            <a href="<?php echo base_url().'businesscategory'?>" class="btn btn-danger-light btn-wave">Back</a>
                        </div>
                    <?php echo form_close();?>
                </div>
            </div>
        </div>                
    </div>
</div>

