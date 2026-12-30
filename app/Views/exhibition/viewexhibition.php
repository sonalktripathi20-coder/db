<!-- Start::app-content -->
<div class="main-content app-content">
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
            <div class="my-auto">
                <nav>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="<?php echo base_url();?>">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Exhibition</li>
                    </ol>
                </nav>
            </div>

            <div class="d-flex my-xl-auto right-content align-items-center">
                <div class="mb-xl-0">
                    <a href="<?php echo base_url().'addexhibition';?>" class="btn btn-primary label-btn">
                        <i class="ri-file-add-line label-btn-icon me-2"></i>Add Exhibition
                    </a>
                    <a href="<?php echo base_url().'trashexhibition';?>" class="btn btn-danger label-btn">
                       <i class="ri-delete-bin-6-line label-btn-icon me-2"></i> Trash Exhibition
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
                                        <th>Starting Date</th>
                                        <th>Ending Date</th>
                                        <th>Exhibition Name</th>
                                        <th>Location</th>
                                        <th>Assigned Staff &amp; Tracking</th>
                                        <th>Quick Actions</th>
                                        <th>Edit</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i = 1;
                                        if(is_array($data['exhibition_list'])):
                                        foreach ($data['exhibition_list'] as $el): 
                                    ?>
                                    <tr>
                                        <td><?php echo $i++?></td>
                                        <td><?php echo date('d-M-Y',strtotime($el['e_sdate']));?></td>
                                        <td><?php echo date('d-M-Y',strtotime($el['e_edate']));?></td>
                                        <td><?php echo $el['e_name'];?></td>
                                        <td><?php echo $el['e_location'];?></td>
                                        <td style="white-space:normal;min-width:210px;">
                                            <?php $assigned = $data['exhibition_staff_map'][(int)$el['e_id']] ?? []; ?>
                                            <?php if (!empty($assigned)): foreach ($assigned as $as): ?>
                                                <?php $sCls = $as['es_status'] === 'Completed' ? 'success' : ($as['es_status'] === 'Attended' ? 'info' : ($as['es_status'] === 'Absent' ? 'danger' : 'warning')); ?>
                                                <div class="d-flex align-items-center gap-1 mb-1 fs-12">
                                                    <span class="fw-semibold"><?php echo esc($as['staff_name']); ?></span>
                                                    <span class="badge bg-<?php echo $sCls; ?>-transparent text-<?php echo $sCls; ?> fs-10"><?php echo esc($as['es_status']); ?></span>
                                                    <span class="text-muted fs-10">(<?php echo (int)($as['visitors_captured'] ?? 0); ?>v)</span>
                                                </div>
                                            <?php endforeach; else: ?>
                                                <span class="text-muted fs-11">No staff assigned</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-nowrap">
                                            <a href="<?php echo base_url().'viewvisitors/'.$el['e_id'];?>" class="btn btn-sm btn-outline-primary py-0 px-2"><i class="ri-group-line me-1"></i>Visitors</a>
                                            <a href="<?php echo base_url().'addvisitor/'.$el['e_id'].'?scan=1';?>" class="btn btn-sm btn-outline-success py-0 px-2"><i class="ri-qr-scan-2-line me-1"></i>Scan</a>
                                            <button type="button" class="btn btn-sm btn-outline-info py-0 px-2 ds-open-qr-btn" data-eid="<?php echo $el['e_id'];?>" data-ename="<?php echo esc($el['e_name']);?>"><i class="ri-qr-code-line me-1"></i>Stall QR</button>
                                            <a href="<?php echo base_url().'exhibitionstaff?eid='.$el['e_id'];?>" class="btn btn-sm btn-outline-warning py-0 px-2"><i class="ri-user-star-line me-1"></i>Assign / Track Staff</a>
                                        </td>
                                        <td>
                                            <a href="<?php echo base_url().'editexhibition/'.$el['e_id'];?>" class="btn btn-w-md btn-wave"><i class="ri-edit-2-fill"></i></a>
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

    
  