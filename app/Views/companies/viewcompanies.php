<!-- Start::app-content -->
<div class="main-content app-content">
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
            <div class="my-auto">
                <nav>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="<?php echo base_url();?>">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Companies</li>
                    </ol>
                </nav>
            </div>

            <div class="d-flex my-xl-auto right-content align-items-center">
                <div class="mb-xl-0">
                    <a href="<?php echo base_url().'addcompanies';?>" class="btn btn-primary label-btn">
                        <i class="ri-file-add-line label-btn-icon me-2"></i>Add Companies
                    </a>
                    <a href="<?php echo base_url().'trashcompanies';?>" class="btn btn-danger label-btn">
                       <i class="ri-delete-bin-6-line label-btn-icon me-2"></i> Trash Companies
                    </a>
                </div>
            </div>
        </div>
        <!-- Page Header Close -->
        <!-- Start:: row-4 -->
        <div class="row">
            <div class="col-xl-12">
                <div class="card custom-card">              
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="file-export" class="table table-bordered text-nowrap w-100">
                                <thead>
                                    <tr>
                                        <th>SR No.</th>
                                        <th>Company Name</th>
                                        <th>Company Link</th>
                                        <th>Edit</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i = 1;
                                        if(is_array($data['companies_list'])):
                                        foreach ($data['companies_list'] as $cl): 
                                    ?>
                                    <tr>
                                        <td><?php echo $i++?></td>
                                        <td><?php echo $cl['c_name'];?></td>
                                        <td><?php if($cl['c_link']==''):?>    
                                                Need To Fill Link
                                            <?php else:?>
                                                <?php echo $cl['c_link'];?>
                                            <?php endif;?>
                                        </td>                                                   
                                            
                                        <td>
                                            <a href="<?php echo base_url().'editcompanies/'.$cl['c_id'];?>" class="btn btn-w-md btn-wave"><i class="ri-edit-2-fill"></i></i></a>
                                        </td>
                                    </tr>
                                    <?php 
                                        endforeach;
                                        endif;
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End:: row-4 -->
    </div>
</div>
<!-- End::app-content -->

    
  