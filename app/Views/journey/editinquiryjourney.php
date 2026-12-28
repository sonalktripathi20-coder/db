<div class="main-content app-content">
    <div class="container-fluid">  
        <!-- Page Header -->
        <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
            <div class="my-auto">
                <nav>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="<?php echo base_url();?>">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?php echo base_url().'inquiryjourney';?>">InquiryJourney</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Edit Inquiryjourney</li>
                    </ol>
                </nav>
            </div>            
        </div>
        <!-- Page Header Close -->  
        <div class="col-xl-12">
            <div class="card custom-card">                
                <div class="card-header justify-content-between">
                    <div class="card-title">Edit InquiryJourney</div>                    
                </div>
                <div class="card-body">
                    <?php
                        $attributes = array('class' => 'form row g-3 mt-0', 'id' => 'update_journeyform');
                        echo form_open('', $attributes);
                    ?>

                        <div class="col-md-6">
                            <label class="form-label">Source Name</label>
                            <input type="text" name="journeyname" class="form-control" placeholder="Enter Source Name" value="<?php echo $data['ij']['ij_name']?>">

                            <input type="hidden" id = "ij_id" class="form-control" value="<?php echo $data['ij']['ij_id']?>">
                        </div>
                        <div class="col-md-6">
                            <label for="inputState" class="form-label">Source Status</label>
                            <select id="inputState" class="form-select form-select-lg" name="status">
                                <option value="1" <?php if ($data['ij']['ij_status']=='1'):?>selected<?php endif;?>>Active</option>
                                <option value="0" <?php if ($data['ij']['ij_status']=='0'):?>selected<?php endif;?>>De-active</option>
                            </select>
                        </div>
                        
                        <div class="col-12">
                            <button type="submit" class="btn btn-success-light btn-wave" id="update_journey">Save</button>
                            <a href="<?php echo base_url().'inquiryjourney'?>" class="btn btn-danger-light btn-wave">Back</a>
                        </div>
                    <?php echo form_close();?>
                </div>
            </div>
        </div>                
    </div>
</div>

