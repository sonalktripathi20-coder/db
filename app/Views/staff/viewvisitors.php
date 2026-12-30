<div class="main-content app-content">
    <div class="container-fluid">
        <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb gap-2">
            <div>
                <h4 class="mb-1 fw-bold">Exhibition Visitors - <?php echo esc($data['e']['e_name']); ?></h4>
                <p class="text-muted fs-12 mb-0">View registered visitors, send WhatsApp greetings, or download vCard contacts.</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="<?php echo base_url().'staffaddvisitor/'.$data['e']['e_id'].'?scan=1'; ?>" class="btn btn-primary btn-sm">
                    <i class="ri-qr-scan-2-line me-1"></i>Scan Visiting Card
                </a>
                <a href="<?php echo base_url().'staffaddvisitor/'.$data['e']['e_id']; ?>" class="btn btn-outline-primary btn-sm">
                    <i class="ri-user-add-line me-1"></i>Add Visitor
                </a>
                <button type="button" class="btn btn-info btn-sm ds-open-qr-btn" data-eid="<?php echo $data['e']['e_id'];?>" data-ename="<?php echo esc($data['e']['e_name']);?>">
                    <i class="ri-qr-code-line me-1"></i>Stall QR
                </button>
            </div>
        </div>

        <?php if (session()->getFlashdata('crm_msg')): ?>
            <div class="alert alert-success alert-dismissible fade show"><?php echo esc(session()->getFlashdata('crm_msg')); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        <?php endif; ?>

        <div class="card custom-card">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="file-export" class="table table-bordered text-nowrap w-100">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Company</th>
                                <th>Category</th>
                                <th>Mobile</th>
                                <th>Email</th>
                                <th>Whom To Meet</th>
                                <th>Requirement</th>
                                <th>Added By</th>
                                <th>Quick Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $i = 1; $exMsg1 = trim((string)($data['e']['e_msg1'] ?? '')); ?>
                            <?php if (is_array($data['visitors_list'] ?? null)): foreach ($data['visitors_list'] as $vl): ?>
                                <?php
                                    $waDigits = preg_replace('/\D+/', '', $vl['v_isdcode'].$vl['v_mobile']);
                                    $waText = $exMsg1 !== '' ? $exMsg1 : ('Hello '.$vl['v_name'].', thank you for visiting our stall at '.$data['e']['e_name'].'.');
                                    $waHref = 'https://wa.me/'.$waDigits.'?text='.rawurlencode($waText);
                                ?>
                                <tr>
                                    <td><?php echo $i++; ?></td>
                                    <td class="fw-semibold"><?php echo esc($vl['v_name']); ?></td>
                                    <td><?php echo esc($vl['v_companyname'] ?: '-'); ?></td>
                                    <td><?php echo esc($vl['bc_name'] ?: '-'); ?></td>
                                    <td><?php echo esc($vl['v_isdcode'].'-'.$vl['v_mobile']); ?></td>
                                    <td><?php echo esc($vl['v_email'] ?: '-'); ?></td>
                                    <td><?php echo esc(($vl['v_meet_person'] ?? '') ?: '-'); ?></td>
                                    <td><?php echo esc($vl['v_requirement'] ?: '-'); ?></td>
                                    <td><?php echo esc($vl['v_addedBy'] ?: '-'); ?></td>
                                    <td class="text-nowrap">
                                        <a href="<?php echo $waHref; ?>" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-success py-0 px-2" title="Send WhatsApp"><i class="ri-whatsapp-line"></i></a>
                                        <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2 ds-vcard-btn" title="Save vCard (.vcf)"
                                            data-name="<?php echo esc($vl['v_name']);?>"
                                            data-company="<?php echo esc($vl['v_companyname']);?>"
                                            data-isd="<?php echo esc($vl['v_isdcode']);?>"
                                            data-mobile="<?php echo esc($vl['v_mobile']);?>"
                                            data-email="<?php echo esc($vl['v_email']);?>"
                                            data-note="<?php echo esc($vl['v_requirement']);?>"><i class="ri-contacts-book-line"></i></button>
                                    </td>
                                </tr>
                            <?php endforeach; endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
