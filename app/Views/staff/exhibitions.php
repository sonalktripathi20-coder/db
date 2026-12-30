<div class="main-content app-content">
    <div class="container-fluid">
        <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
            <div>
                <h4 class="mb-1 fw-bold">Exhibitions &amp; Booth Duty</h4>
                <p class="text-muted fs-12 mb-0">View exhibitions assigned to you, mark booth attendance, scan visiting cards, or share the stall QR code.</p>
            </div>
        </div>

        <?php if (session()->getFlashdata('crm_msg')): ?>
            <div class="alert alert-success alert-dismissible fade show"><?php echo esc(session()->getFlashdata('crm_msg')); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        <?php endif; ?>

        <?php $assigns = $data['my_assignments'] ?? []; ?>
        <?php if (count($assigns)): ?>
            <h6 class="fw-bold text-primary mb-2"><i class="ri-user-star-line me-1"></i>Assigned to Me</h6>
            <div class="row g-3 mb-4">
                <?php foreach ($assigns as $as): ?>
                    <?php $bCls = $as['es_status'] === 'Completed' ? 'bg-success' : ($as['es_status'] === 'Attended' ? 'bg-info text-dark' : ($as['es_status'] === 'Absent' ? 'bg-danger' : 'bg-warning text-dark')); ?>
                    <div class="col-xl-4 col-lg-6">
                        <div class="card custom-card h-100 border-start border-4 border-primary">
                            <div class="card-body d-flex flex-column justify-content-between">
                                <div>
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <span class="badge <?php echo $bCls; ?>"><?php echo esc($as['es_status']); ?></span>
                                        <span class="badge bg-success-transparent text-success"><?php echo (int)($as['visitors_captured'] ?? 0); ?> Visitors Logged</span>
                                    </div>
                                    <h5 class="fw-bold mb-1"><?php echo esc($as['e_name']); ?></h5>
                                    <p class="text-muted fs-12 mb-1"><i class="ri-award-line me-1 text-primary"></i><strong><?php echo esc($as['es_role']); ?></strong> &bull; <?php echo esc($as['es_shift']); ?></p>
                                    <p class="text-muted fs-12 mb-2"><i class="ri-calendar-line me-1"></i>Duty: <?php echo date('d M Y', strtotime($as['es_duty_date'])); ?><?php echo !empty($as['e_location']) ? ' &bull; '.esc($as['e_location']) : ''; ?></p>
                                    <?php if (!empty($as['es_notes'])): ?>
                                        <p class="text-muted fs-11 mb-2 bg-light p-2 rounded"><?php echo esc($as['es_notes']); ?></p>
                                    <?php endif; ?>
                                </div>
                                <div class="d-flex flex-wrap gap-1 pt-2 border-top">
                                    <?php if ($as['es_status'] === 'Assigned'): ?>
                                        <a href="<?php echo base_url().'staffexhibitions/status/'.$as['es_id'].'/attended'; ?>" class="btn btn-success btn-sm"><i class="ri-checkbox-circle-line me-1"></i>Check-In (Attended)</a>
                                    <?php elseif ($as['es_status'] === 'Attended'): ?>
                                        <a href="<?php echo base_url().'staffexhibitions/status/'.$as['es_id'].'/completed'; ?>" class="btn btn-outline-success btn-sm">Mark Done</a>
                                    <?php endif; ?>
                                    <a href="<?php echo base_url().'staffaddvisitor/'.$as['e_id'].'?scan=1'; ?>" class="btn btn-primary btn-sm"><i class="ri-qr-scan-2-line me-1"></i>Scan Card</a>
                                    <a href="<?php echo base_url().'staffaddvisitor/'.$as['e_id']; ?>" class="btn btn-outline-primary btn-sm">Add</a>
                                    <a href="<?php echo base_url().'staffviewvisitors/'.$as['e_id']; ?>" class="btn btn-outline-secondary btn-sm">Visitors</a>
                                    <button type="button" class="btn btn-outline-info btn-sm ds-open-qr-btn" data-eid="<?php echo $as['e_id']; ?>" data-ename="<?php echo esc($as['e_name']); ?>">Stall QR</button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <h6 class="fw-bold text-muted mb-2"><i class="ri-calendar-event-line me-1"></i>All Active Exhibitions</h6>
        <div class="row g-3">
            <?php foreach (($data['exhibitions'] ?? []) as $ex): ?>
                <div class="col-xl-4 col-lg-6">
                    <div class="card custom-card h-100">
                        <div class="card-body d-flex flex-column justify-content-between">
                            <div>
                                <h5 class="fw-bold mb-1"><?php echo esc($ex['e_name']); ?></h5>
                                <?php if (!empty($ex['e_location'])): ?>
                                    <p class="text-muted fs-12 mb-2"><i class="ri-map-pin-line me-1"></i><?php echo esc($ex['e_location']); ?></p>
                                <?php endif; ?>
                                <?php if (!empty($ex['e_sdate'])): ?>
                                    <p class="text-muted fs-12 mb-3"><i class="ri-calendar-line me-1"></i><?php echo date('d M Y', strtotime($ex['e_sdate'])); ?></p>
                                <?php endif; ?>
                            </div>
                            <div class="d-flex flex-wrap gap-2 pt-2 border-top">
                                <a href="<?php echo base_url().'staffaddvisitor/'.$ex['e_id'].'?scan=1'; ?>" class="btn btn-primary btn-sm">
                                    <i class="ri-qr-scan-2-line me-1"></i>Scan Card
                                </a>
                                <a href="<?php echo base_url().'staffaddvisitor/'.$ex['e_id']; ?>" class="btn btn-outline-primary btn-sm">
                                    <i class="ri-user-add-line me-1"></i>Add Visitor
                                </a>
                                <a href="<?php echo base_url().'staffviewvisitors/'.$ex['e_id']; ?>" class="btn btn-outline-secondary btn-sm">
                                    <i class="ri-list-check me-1"></i>View Visitors
                                </a>
                                <button type="button" class="btn btn-outline-success btn-sm ds-open-qr-btn" data-eid="<?php echo $ex['e_id']; ?>" data-ename="<?php echo esc($ex['e_name']); ?>">
                                    <i class="ri-qr-code-line me-1"></i>Stall QR
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
