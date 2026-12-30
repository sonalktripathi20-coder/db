<!-- Start::app-content -->
<div class="main-content app-content">
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb gap-2">
            <div>
                <h4 class="mb-1 fw-bold">Welcome back, <?php echo ucwords(esc($sessionName = session('guestName') ?: 'Guest')); ?>!</h4>
                <p class="text-muted fs-12 mb-0">Exhibition-only portal &bull; Select your assigned exhibition below to scan visiting cards or register visitors.</p>
            </div>
        </div>

        <div class="row g-3">
            <?php $exhibitions = is_array($data['exhibitions'] ?? null) ? $data['exhibitions'] : array(); ?>
            <?php if (count($exhibitions)): ?>
                <?php foreach ($exhibitions as $ex): ?>
                    <div class="col-xl-4 col-lg-6">
                        <div class="card custom-card h-100 mb-0">
                            <div class="card-body d-flex flex-column justify-content-between">
                                <div>
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <span class="badge bg-primary-transparent text-primary">Active Exhibition</span>
                                        <span class="badge bg-success-transparent text-success"><?php echo (int)($ex['guest_visitors'] ?? 0); ?> My Visitors</span>
                                    </div>
                                    <h5 class="fw-bold mb-1"><?php echo esc($ex['e_name']); ?></h5>
                                    <?php if (!empty($ex['e_location'])): ?>
                                        <p class="text-muted fs-12 mb-2"><i class="ri-map-pin-line me-1"></i><?php echo esc($ex['e_location']); ?></p>
                                    <?php endif; ?>
                                    <?php if (!empty($ex['e_sdate'])): ?>
                                        <p class="text-muted fs-12 mb-3"><i class="ri-calendar-line me-1"></i><?php echo date('d M Y', strtotime($ex['e_sdate'])); ?><?php echo !empty($ex['e_edate']) ? ' - '.date('d M Y', strtotime($ex['e_edate'])) : ''; ?></p>
                                    <?php endif; ?>
                                </div>
                                <div class="d-flex flex-wrap gap-2 pt-2 border-top">
                                    <a href="<?php echo base_url().'addguestvisitor/'.$ex['e_id'].'?scan=1'; ?>" class="btn btn-primary btn-sm">
                                        <i class="ri-qr-scan-2-line me-1"></i>Scan Card
                                    </a>
                                    <a href="<?php echo base_url().'addguestvisitor/'.$ex['e_id']; ?>" class="btn btn-outline-primary btn-sm">
                                        <i class="ri-user-add-line me-1"></i>Add Visitor
                                    </a>
                                    <a href="<?php echo base_url().'guestvisitors/'.$ex['e_id']; ?>" class="btn btn-outline-secondary btn-sm">
                                        <i class="ri-list-check me-1"></i>My Visitors
                                    </a>
                                    <button type="button" class="btn btn-outline-success btn-sm ds-open-qr-btn" data-eid="<?php echo $ex['e_id']; ?>" data-ename="<?php echo esc($ex['e_name']); ?>">
                                        <i class="ri-qr-code-line me-1"></i>Stall QR
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="card custom-card">
                        <div class="card-body text-center py-5">
                            <h5 class="mb-2">Register a Visitor</h5>
                            <a href="<?php echo base_url().'addguestvisitor/1?scan=1'; ?>" class="btn btn-primary"><i class="ri-qr-scan-2-line me-1"></i>Scan Visiting Card</a>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<!-- End::app-content -->
