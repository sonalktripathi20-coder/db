<!-- Start::app-content -->
<div class="main-content app-content">
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
            <div class="my-auto">
                <nav>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="<?php echo base_url();?>">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?php echo base_url().'guests';?>">GuestLogin</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Trash GuestLogin</li>
                    </ol>
                </nav>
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
                                        <th>Name</th>
                                        <th>Mobile</th>
                                        <th>Email Id</th>
                                        <th>Edit</th>                                      
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i = 1;
                                        if(is_array($data['guestlogin_list'])):
                                        foreach ($data['guestlogin_list'] as $gl): 
                                    ?>
                                    <tr>
                                        <td><?php echo $i++?></td>
                                        <td><?php echo $gl['gl_name'];?></td>
                                        <td><?php echo $gl['gl_isdcode'].'-'.$gl['gl_mobile'];?></td>
                                        <td><?php echo $gl['gl_email'];?></td>
                                        <td>
                                            <a href="<?php echo base_url().'editguestlogin/'.$gl['gl_id'];?>" class="btn btn-w-md btn-wave"><i class="ri-edit-2-fill"></i></a>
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

    
  