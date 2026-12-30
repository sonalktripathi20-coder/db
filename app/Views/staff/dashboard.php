<div class="main-content app-content">
    <div class="container-fluid">
        <?php
            $visitors = $data['my_office_visitors'] ?? [];
            $appts = $data['my_appointments'] ?? [];
            $tasks = $data['my_tasks'] ?? [];
            $inqs = $data['my_inquiries'] ?? [];
            $exhibitions = $data['exhibitions'] ?? [];
        ?>
        <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb gap-2">
            <div>
                <h4 class="mb-1 fw-bold">Welcome, <?php echo esc(session('staff_name')); ?>!</h4>
                <p class="text-muted fs-12 mb-0">
                    <span class="badge bg-primary-transparent me-1">Staff Member</span>
                    <?php echo esc(session('staff_role') ?: 'Staff Team'); ?> &bull;
                    Add visitor details, manage your meetings, tasks &amp; follow-ups.
                </p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="<?php echo base_url().'staffvisitors'; ?>" class="btn btn-primary btn-sm">
                    <i class="ri-user-add-line me-1"></i>+ Add Office Visitor
                </a>
                <a href="<?php echo base_url().'staffexhibitions'; ?>" class="btn btn-outline-success btn-sm">
                    <i class="ri-qr-scan-2-line me-1"></i>Exhibition Card Scan
                </a>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-xl-3 col-sm-6">
                <a href="<?php echo base_url().'staffvisitors'; ?>" class="card custom-card h-100 text-decoration-none border-start border-4 border-success">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-muted fs-12">Visitors I Added</div>
                            <h3 class="fw-bold mb-0 mt-1 text-dark"><?php echo count($visitors); ?></h3>
                            <div class="fs-11 text-success mt-1">Office visitor entries</div>
                        </div>
                        <span class="avatar avatar-md bg-success-transparent text-success rounded-circle"><i class="ri-user-received-2-line fs-20"></i></span>
                    </div>
                </a>
            </div>
            <div class="col-xl-3 col-sm-6">
                <a href="<?php echo base_url().'staffappointments'; ?>" class="card custom-card h-100 text-decoration-none border-start border-4 border-primary">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-muted fs-12">Upcoming Meetings</div>
                            <h3 class="fw-bold mb-0 mt-1 text-dark"><?php echo count($appts); ?></h3>
                            <div class="fs-11 text-primary mt-1">Gmail Calendar &amp; Done track</div>
                        </div>
                        <span class="avatar avatar-md bg-primary-transparent text-primary rounded-circle"><i class="ri-calendar-check-line fs-20"></i></span>
                    </div>
                </a>
            </div>
            <div class="col-xl-3 col-sm-6">
                <a href="<?php echo base_url().'stafftasks'; ?>" class="card custom-card h-100 text-decoration-none border-start border-4 border-warning">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-muted fs-12">My Pending Tasks</div>
                            <h3 class="fw-bold mb-0 mt-1 text-dark"><?php echo count($tasks); ?></h3>
                            <div class="fs-11 text-warning mt-1">Assigned action items</div>
                        </div>
                        <span class="avatar avatar-md bg-warning-transparent text-warning rounded-circle"><i class="ri-task-line fs-20"></i></span>
                    </div>
                </a>
            </div>
            <div class="col-xl-3 col-sm-6">
                <a href="<?php echo base_url().'stafffollowups'; ?>" class="card custom-card h-100 text-decoration-none border-start border-4 border-info">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-muted fs-12">Assigned Inquiries</div>
                            <h3 class="fw-bold mb-0 mt-1 text-dark"><?php echo count($inqs); ?></h3>
                            <div class="fs-11 text-info mt-1">Stage &amp; follow-ups</div>
                        </div>
                        <span class="avatar avatar-md bg-info-transparent text-info rounded-circle"><i class="ri-customer-service-2-line fs-20"></i></span>
                    </div>
                </a>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-lg-6">
                <div class="card custom-card h-100">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <div class="card-title mb-0">Recent Office Visitors Added by Me</div>
                        <a href="<?php echo base_url().'staffvisitors'; ?>" class="btn btn-sm btn-outline-primary">Add / View All</a>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-hover mb-0 align-middle fs-12">
                            <thead class="table-light"><tr><th>Date</th><th>Visitor</th><th>Whom To Meet</th></tr></thead>
                            <tbody>
                                <?php if (count($visitors)): foreach (array_slice($visitors, 0, 5) as $v): ?>
                                <tr>
                                    <td><?php echo date('d M', strtotime($v['ov_date'])); ?></td>
                                    <td><strong><?php echo esc($v['ov_name']); ?></strong> <span class="text-muted"><?php echo esc($v['ov_company']); ?></span></td>
                                    <td><?php echo esc($v['ov_meet_person'] ?: ($v['staff_name'] ?: '-')); ?></td>
                                </tr>
                                <?php endforeach; else: ?>
                                <tr><td colspan="3" class="text-center text-muted py-3">No office visitors logged yet.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card custom-card h-100">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <div class="card-title mb-0">Quick Exhibition Card Scan</div>
                        <a href="<?php echo base_url().'staffexhibitions'; ?>" class="btn btn-sm btn-outline-success">All Exhibitions</a>
                    </div>
                    <div class="card-body">
                        <?php if (is_array($exhibitions) && count($exhibitions)): foreach (array_slice($exhibitions, 0, 4) as $ex): ?>
                            <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                                <div>
                                    <div class="fw-semibold"><?php echo esc($ex['e_name']); ?></div>
                                    <small class="text-muted"><?php echo esc($ex['e_location'] ?: ''); ?></small>
                                </div>
                                <div class="d-flex gap-1">
                                    <a href="<?php echo base_url().'staffaddvisitor/'.$ex['e_id'].'?scan=1'; ?>" class="btn btn-sm btn-primary py-0 px-2">Scan Card</a>
                                    <a href="<?php echo base_url().'staffaddvisitor/'.$ex['e_id']; ?>" class="btn btn-sm btn-outline-primary py-0 px-2">Add</a>
                                </div>
                            </div>
                        <?php endforeach; else: ?>
                            <p class="text-muted mb-0">No active exhibitions found.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
