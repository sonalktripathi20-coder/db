<div class="main-content app-content">
    <div class="container-fluid">  
        <!-- Page Header -->
        <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
            <div class="my-auto">
                <nav>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="<?php echo base_url();?>">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?php echo base_url().'inquiryjourney';?>">Inquiry Journey</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Add InquiryJourney</li>
                    </ol>
                </nav>
            </div>            
        </div>
        <!-- Page Header Close -->  
        <div class="col-xl-12">
            <div class="card custom-card">                
                <div class="card-header justify-content-between">
                    <div class="card-title">Add Journey</div>                    
                </div>
                <div class="card-body">
                    <?php
                        $attributes = array('class' => 'form row g-3 mt-0', 'id' => 'add_journeyform');
                        echo form_open('', $attributes);
                    ?>  
                      

                        <div class="col-md-6">
                            <label class="form-label">Journey Name</label>
                            <input type="text" name="journeyname" class="form-control" placeholder="Enter Journey Name">
                        </div>
                        <div class="col-md-6">
                            <label for="inputState" class="form-label">Journey Status</label>
                            <select id="inputState" class="form-select form-select-lg" name="status">
                                <option value="1">Active</option>
                                <option value="0">De-active</option>
                            </select>
                        </div>
                        
                        <div class="col-12">
                            <button type="submit" class="btn btn-success-light btn-wave" id="add_journey">Save</button>
                            <a href="<?php echo base_url().'inquiryjourney'?>" class="btn btn-danger-light btn-wave">Back</a>
                        </div>
                    <?php echo form_close();?>

                </div>
            </div>
        </div>                
    </div>
</div>

