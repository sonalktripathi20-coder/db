<!-- Start::app-content -->
<div class="main-content app-content">
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
            <div class="my-auto">
                <nav>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="<?php echo base_url();?>">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?php echo base_url().'visitor';?>">Exhibitionwise Visitor</a></li>
                        <li class="breadcrumb-item"><a href="<?php echo base_url().'viewvisitors/'.$data['e']['e_id'];?>">Visitor List - <?php echo $data['e']['e_name'];?></a></li>
                        <li class="breadcrumb-item active" aria-current="page">Trash Visitor</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!-- Page Header -->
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
                                        <th>Mobile No.</th>
                                        <th>Email Id.</th>
                                        <th>Edit</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i = 1;
                                        if(is_array($data['visitors_list'])):
                                        foreach ($data['visitors_list'] as $vl): 
                                    ?>
                                    <tr>
                                        <td><?php echo $i++?></td>
                                        <td><?php echo $vl['v_name'];?></td>
                                        <td><?php echo $vl['v_isdcode'].'-'.$vl['v_mobile'];?></td>
                                        <td><?php echo $vl['v_email'];?></td>
                                        <td>
                                            <a href="<?php echo base_url().'editvisitor/'.$vl['v_id'];?>" class="btn btn-w-md btn-wave"><i class="ri-edit-2-fill"></i></a>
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

    
  