<!-- Start::app-content -->
<div class="main-content app-content">
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
            <div class="my-auto">
                <nav>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="<?php echo base_url();?>">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Inquiry</li>
                    </ol>
                </nav>
            </div>

            <div class="d-flex my-xl-auto right-content align-items-center">
                <div class="mb-xl-0">
                    <a href="<?php echo base_url().'addinquiry';?>" class="btn btn-primary label-btn">
                        <i class="ri-file-add-line label-btn-icon me-2"></i>Add Inquiry
                    </a>
                    <a href="<?php echo base_url().'trashinquiry';?>" class="btn btn-danger label-btn">
                       <i class="ri-delete-bin-6-line label-btn-icon me-2"></i> Trash Inquiry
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
                                        <th>Date</th>                                        
                                        <th>Name</th>
                                        <th>Mobile</th>                                        
                                        <th>Serivces</th>
                                        <th>Inquiry Journey</th>                                        
                                        <th>Inquiry Status</th>
                                        <th>Edit</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i = 1;
                                        if(is_array($data['inquiry_list'])):
                                        foreach ($data['inquiry_list'] as $il): 
                                    ?>
                                    <tr>
                                        <td><?php echo $i++?></td>
                                        <td><?php echo date('d-M-Y',strtotime($il['i_date']));?></td>
                                        <td><?php echo $il['i_name'];?></td>
                                        <td><?php echo $il['i_isdcode'].'-'.$il['i_mobile'];?></td>
                                        <td><?php echo $il['s_name'];?></td>
                                        <td>
                                            <?php if ($il['ij_name']!=''):
                                                ?>
                                                <a href='<?php echo base_url().'inquiryjourney/'.$il['i_id']?>'><i class="bx bxs-detail"></i></a>
                                                <?php 
                                                    else:
                                                ?>
                                                    Inquiry Journey Not Done Yet
                                                <?php endif;?>
                                        </td>
                                        <td>
                                             <?php if ($il['ij_name']!=''):
                                                ?>
                                                <a href='<?php echo base_url().'viewinquirystatus/'.$il['i_id']?>'><?php echo $il['ij_name'];?></a>
                                                <?php 
                                                    else:
                                                ?>
                                                    Inquiry Remarks Not Done Yet
                                                <?php endif;?>                                           
                                        </td>
                                        
                                        <td>
                                            <a href="<?php echo base_url().'editinquiry/'.$il['i_id'];?>" class="btn btn-w-md btn-wave"><i class="ri-edit-2-fill"></i></i></a>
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

    
  