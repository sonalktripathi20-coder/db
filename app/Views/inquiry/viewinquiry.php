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
                                        <th>Services</th>
                                        <th>What Client Asked</th>
                                        <th>Assigned Staff</th>
                                        <th>Stage Reached</th>
                                        <th>Next Follow-Up</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i = 1;
                                        if(is_array($data['inquiry_list'])):
                                        foreach ($data['inquiry_list'] as $il): 
                                            $waDigits = preg_replace('/\D+/', '', ($il['i_isdcode'] ?: '91').$il['i_mobile']);
                                            $remTxt = "Hello {$il['i_name']}, following up on your inquiry".(!empty($il['i_asked']) ? " regarding: {$il['i_asked']}" : '').". How can we help you move forward?";
                                            $waHref = $waDigits ? 'https://wa.me/'.$waDigits.'?text='.rawurlencode($remTxt) : '';
                                            $isDue = (!empty($il['i_followupdate']) && $il['i_followupdate'] <= date('Y-m-d') && (int)$il['ij_id'] !== 4 && (int)$il['ij_id'] !== 5);
                                    ?>
                                    <tr class="<?php echo $isDue ? 'table-warning' : ''; ?>">
                                        <td><?php echo $i++?></td>
                                        <td><?php echo date('d-M-Y',strtotime($il['i_date']));?></td>
                                        <td class="fw-semibold"><?php echo esc($il['i_name']);?></td>
                                        <td><?php echo esc($il['i_isdcode'].'-'.$il['i_mobile']);?></td>
                                        <td><?php echo esc($il['s_name'] ?: '-');?></td>
                                        <td style="white-space:normal;min-width:190px;"><?php echo esc(($il['i_asked'] ?? '') ?: ($il['i_desc'] ?: '-'));?></td>
                                        <td><?php echo esc(($il['st_name'] ?? '') ?: 'Unassigned');?></td>
                                        <td>
                                            <span class="badge bg-primary"><?php echo esc($il['ij_name'] ?: 'Inquiry Registered');?></span>
                                            <a href="<?php echo base_url().'inquiryjourney/'.$il['i_id'];?>" class="ms-1" title="Timeline"><i class="bx bxs-detail"></i></a>
                                        </td>
                                        <td>
                                            <?php echo !empty($il['i_followupdate']) ? date('d-M-Y', strtotime($il['i_followupdate'])) : '-';?>
                                            <?php if ($isDue): ?><span class="badge bg-danger ms-1">Due</span><?php endif; ?>
                                        </td>
                                        <td class="text-nowrap">
                                            <?php if ($waHref): ?>
                                                <a href="<?php echo $waHref;?>" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-success py-0 px-2" title="Send Follow-Up Reminder"><i class="ri-whatsapp-line"></i> Remind</a>
                                            <?php endif; ?>
                                            <a href="<?php echo base_url().'viewinquirystatus/'.$il['i_id'];?>" class="btn btn-sm btn-outline-info py-0 px-2" title="Update Stage &amp; Remarks">Stage</a>
                                            <a href="<?php echo base_url().'appointments?name='.urlencode($il['i_name']).'&mobile='.urlencode($il['i_mobile']).'&email='.urlencode($il['i_email']).'&staff='.(int)($il['staff_id'] ?? 0);?>" class="btn btn-sm btn-outline-primary py-0 px-2" title="Schedule Meeting"><i class="ri-calendar-event-line"></i></a>
                                            <a href="<?php echo base_url().'editinquiry/'.$il['i_id'];?>" class="btn btn-sm btn-outline-secondary py-0 px-2" title="Edit Inquiry"><i class="ri-edit-2-fill"></i></a>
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

    
  