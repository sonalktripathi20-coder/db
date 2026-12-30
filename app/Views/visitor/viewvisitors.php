<!-- Start::app-content -->
<div class="main-content app-content">
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb gap-2">
            <div class="my-auto">
                <nav>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="<?php echo base_url();?>">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?php echo base_url().'visitor';?>">Exhibitionwise Visitor</a></li>
                        <li class="breadcrumb-item active" aria-current="page">View Visitor List - <?php echo esc($data['e']['e_name']);?></li>
                    </ol>
                </nav>
            </div>  

            <div class="d-flex flex-wrap gap-2 my-xl-auto right-content align-items-center">
                <a href="<?php echo base_url().'addvisitor/'.$data['e']['e_id'];?>" class="btn btn-primary label-btn">
                    <i class="ri-file-add-line label-btn-icon me-2"></i>Add Visitor
                </a>
                <a href="<?php echo base_url().'addvisitor/'.$data['e']['e_id'].'?scan=1';?>" class="btn btn-success label-btn">
                    <i class="ri-qr-scan-2-line label-btn-icon me-2"></i>Scan Visiting Card
                </a>
                <button type="button" class="btn btn-info label-btn ds-open-qr-btn" data-eid="<?php echo $data['e']['e_id'];?>" data-ename="<?php echo esc($data['e']['e_name']);?>">
                    <i class="ri-qr-code-line label-btn-icon me-2"></i>Stall QR Check-In
                </button>
                <a href="<?php echo base_url().'trashvisitor/'.$data['e']['e_id'];?>" class="btn btn-danger label-btn">
                   <i class="ri-delete-bin-6-line label-btn-icon me-2"></i> Trash Visitor
                </a>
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
                                        <th>Company</th>
                                        <th>Category</th>
                                        <th>Mobile No.</th>
                                        <th>Email Id.</th>
                                        <th>Inquiry Services</th>
                                        <th>Requirement</th>
                                        <th>Whom To Meet</th>
                                        <th>Date</th>
                                        <th>Added By</th>
                                        <th>Quick Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i = 1;
                                        $exMsg1 = trim((string)($data['e']['e_msg1'] ?? ''));
                                        if(is_array($data['visitors_list'])):
                                        foreach ($data['visitors_list'] as $vl): 
                                            $waDigits = preg_replace('/\D+/', '', $vl['v_isdcode'].$vl['v_mobile']);
                                            $waText = $exMsg1 !== '' ? $exMsg1 : ('Hello '.$vl['v_name'].', thank you for visiting our stall at '.$data['e']['e_name'].'. We look forward to connecting with you!');
                                            $waHref = 'https://wa.me/'.$waDigits.'?text='.rawurlencode($waText);
                                    ?>
                                    <tr>
                                        <td><?php echo $i++?></td>
                                        <td class="fw-semibold"><?php echo esc($vl['v_name']);?></td>
                                        <td><?php echo esc($vl['v_companyname'] ?: '-');?></td>
                                        <td><?php echo esc($vl['bc_name'] ?: '-');?></td>
                                        <td><?php echo esc($vl['v_isdcode'].'-'.$vl['v_mobile']);?></td>
                                        <td><?php echo esc($vl['v_email']);?></td>
                                        <td><?php echo esc($vl['v_services']);?></td>
                                        <td><?php echo esc($vl['v_requirement']);?></td>
                                        <td><?php echo esc(($vl['v_meet_person'] ?? '') ?: '-');?></td>
                                        <td><?php echo !empty($vl['v_addedDate']) ? date('d M Y', strtotime($vl['v_addedDate'])) : '-';?></td>
                                        <td><?php echo esc($vl['v_addedBy']);?></td>
                                        <td class="text-nowrap">
                                            <a href="<?php echo $waHref;?>" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-success py-0 px-2" title="Send WhatsApp Greeting"><i class="ri-whatsapp-line"></i></a>
                                            <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2 ds-vcard-btn" title="Save vCard (.vcf)"
                                                data-name="<?php echo esc($vl['v_name']);?>"
                                                data-company="<?php echo esc($vl['v_companyname']);?>"
                                                data-isd="<?php echo esc($vl['v_isdcode']);?>"
                                                data-mobile="<?php echo esc($vl['v_mobile']);?>"
                                                data-email="<?php echo esc($vl['v_email']);?>"
                                                data-note="<?php echo esc($vl['v_requirement']);?>"><i class="ri-contacts-book-line"></i></button>
                                            <a href="<?php echo base_url().'addinquiry?vid='.$vl['v_id'];?>" class="btn btn-sm btn-outline-info py-0 px-2" title="Convert to Inquiry"><i class="ri-arrow-right-circle-line"></i></a>
                                            <a href="<?php echo base_url().'editvisitor/'.$vl['v_id'];?>" class="btn btn-sm btn-outline-secondary py-0 px-2" title="Edit Visitor"><i class="ri-edit-2-fill"></i></a>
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
