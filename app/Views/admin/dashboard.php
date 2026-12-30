<!-- Start::app-content -->
<style>
    .ds-dash-wrap {
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    }
    .ds-dash-wrap .row > [class*="col-"] {
        min-width: 0;
    }
    .ds-dash-title {
        font-size: 1.25rem;
        font-weight: 700;
        letter-spacing: -0.015em;
        color: #0f172a;
    }
    .ds-kpi-card {
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        background: #ffffff;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
        transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease;
        overflow: hidden;
        margin-bottom: 0;
    }
    .ds-kpi-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 22px rgba(15, 23, 42, 0.07);
        border-color: #cbd5e1;
    }
    .ds-static-card {
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        background: #ffffff;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
        overflow: hidden;
        margin-bottom: 0;
    }
    .ds-kpi-num {
        font-size: 1.65rem;
        font-weight: 700;
        line-height: 1.15;
        color: #0f172a;
        font-variant-numeric: tabular-nums;
    }
    .ds-kpi-label {
        font-size: 0.78rem;
        font-weight: 600;
        color: #64748b;
        letter-spacing: 0.01em;
    }
    .ds-kpi-icon {
        width: 46px;
        height: 46px;
        min-width: 46px;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 21px;
    }
    .ds-ops-card {
        position: relative;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        background: #ffffff;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
        transition: transform 0.18s ease, box-shadow 0.18s ease;
        overflow: hidden;
        margin-bottom: 0;
    }
    .ds-ops-card::before {
        content: "";
        position: absolute;
        left: 0;
        top: 0;
        bottom: 0;
        width: 4px;
    }
    .ds-ops-emerald::before { background: #10b981; }
    .ds-ops-blue::before { background: #2563eb; }
    .ds-ops-amber::before { background: #f59e0b; }
    .ds-ops-cyan::before { background: #0891b2; }
    .ds-ops-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 22px rgba(15, 23, 42, 0.08);
    }
    .ds-section-hdr {
        background: #ffffff;
        border-bottom: 1px solid #eef2f6;
        padding: 14px 18px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }
    .ds-section-title {
        font-size: 0.84rem;
        font-weight: 700;
        letter-spacing: 0.02em;
        text-transform: uppercase;
        color: #1e293b;
        margin: 0;
    }
    .ds-table thead th {
        background: #f8fafc;
        color: #475569;
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        border-bottom: 1px solid #e2e8f0;
        padding: 10px 14px;
        white-space: nowrap;
    }
    .ds-table tbody td {
        padding: 11px 14px;
        color: #1e293b;
        font-size: 0.825rem;
        border-color: #e2e8f0;
    }
    .ds-mini-table {
        width: 100%;
        table-layout: fixed;
        border-collapse: collapse;
    }
    .ds-mini-table thead th {
        background: #f1f5f9;
        color: #334155;
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        padding: 10px 12px;
        border-bottom: 1px solid #cbd5e1;
        border-right: 1px solid #e2e8f0;
        white-space: nowrap;
    }
    .ds-mini-table thead th:last-child { border-right: 0; }
    .ds-mini-table tbody td {
        padding: 10px 12px;
        font-size: 0.81rem;
        color: #1e293b;
        border-bottom: 1px solid #e2e8f0;
        border-right: 1px solid #e2e8f0;
        vertical-align: middle;
        word-wrap: break-word;
    }
    .ds-mini-table tbody td:last-child { border-right: 0; }
    .ds-mini-table tbody tr:last-child td { border-bottom: 0; }
    .ds-mini-table .badge {
        white-space: normal;
        text-align: left;
        line-height: 1.25;
        display: inline-block;
        max-width: 100%;
    }
    [data-theme-mode="dark"] .ds-dash-title,
    [data-theme-mode="dark"] .ds-kpi-num,
    [data-theme-mode="dark"] .ds-section-title,
    [data-theme-mode="dark"] .ds-table tbody td,
    [data-theme-mode="dark"] .ds-mini-table tbody td {
        color: #f1f5f9 !important;
    }
    [data-theme-mode="dark"] .ds-kpi-label {
        color: #94a3b8 !important;
    }
    [data-theme-mode="dark"] .ds-kpi-card,
    [data-theme-mode="dark"] .ds-static-card,
    [data-theme-mode="dark"] .ds-ops-card,
    [data-theme-mode="dark"] .ds-section-hdr {
        background: #1a1d24 !important;
        border-color: #2d3340 !important;
    }
    [data-theme-mode="dark"] .ds-table thead th,
    [data-theme-mode="dark"] .ds-mini-table thead th {
        background: #13161c !important;
        color: #cbd5e1 !important;
        border-color: #2d3340 !important;
    }
    [data-theme-mode="dark"] .ds-table tbody td,
    [data-theme-mode="dark"] .ds-mini-table tbody td {
        border-color: #2d3340 !important;
    }
    [data-theme-mode="dark"] .ds-table .badge.bg-light {
        background-color: #262b36 !important;
        color: #e2e8f0 !important;
        border-color: #3b4252 !important;
    }
    .ds-dash-btn-ex {
        background-color: #334155 !important;
        border-color: #334155 !important;
        color: #ffffff !important;
    }
    .ds-dash-btn-ex:hover {
        background-color: #1e293b !important;
        color: #ffffff !important;
    }
    .ds-btn-followup {
        background-color: #fbbf24 !important;
        border-color: #f59e0b !important;
        color: #111827 !important;
    }
    .ds-btn-followup:hover {
        background-color: #f59e0b !important;
        color: #111827 !important;
    }
    [data-theme-mode="dark"] .ds-dash-btn-ex {
        background-color: #3b4252 !important;
        border-color: #4c566a !important;
        color: #f8fafc !important;
    }
    .ds-module-card {
        border-radius: 12px;
        border: none;
        overflow: hidden;
        margin-bottom: 0;
        box-shadow: 0 3px 12px rgba(15, 23, 42, 0.08);
        transition: transform 0.18s ease, box-shadow 0.18s ease;
    }
    .ds-module-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 26px rgba(15, 23, 42, 0.15);
    }
    .ds-grad-blue   { background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%); }
    .ds-grad-rose   { background: linear-gradient(135deg, #f43f5e 0%, #e11d48 100%); }
    .ds-grad-green  { background: linear-gradient(135deg, #10b981 0%, #059669 100%); }
    .ds-grad-amber  { background: linear-gradient(135deg, #f97316 0%, #ea580c 100%); }
    .ds-grad-cyan   { background: linear-gradient(135deg, #06b6d4 0%, #0284c7 100%); }
    .ds-grad-slate  { background: linear-gradient(135deg, #4f46e5 0%, #4338ca 100%); }
    .ds-module-img {
        width: 58px;
        height: 58px;
        min-width: 58px;
        object-fit: contain;
        padding: 9px;
        background: rgba(255, 255, 255, 0.22);
        border-radius: 12px;
        backdrop-filter: blur(4px);
    }
</style>
<div class="main-content app-content">
    <div class="container-fluid ds-dash-wrap pb-4">
        <?php
            $visitorsCount = (int)($data['visitors'] ?? 0);
            $todayCount = (int)($data['today_visitors'] ?? 0);
            $inquiryCount = (int)($data['inquiry'] ?? 0);
            $exhibitionCount = (int)($data['exhibitions'] ?? 0);
            $convRate = $visitorsCount > 0 ? round(($inquiryCount / $visitorsCount) * 100, 1) : 0;
            $latestEid = $data['latest_eid'] ?? 1;
            $exStats = is_array($data['exhibition_stats'] ?? null) ? $data['exhibition_stats'] : array();
            $catStats = is_array($data['category_stats'] ?? null) ? $data['category_stats'] : array();
            $recentVisitors = is_array($data['recent_visitors'] ?? null) ? $data['recent_visitors'] : array();
            $officeToday = (int)($data['office_today'] ?? 0);
            $pendingAppointments = (int)($data['pending_appointments'] ?? 0);
            $pendingTasks = (int)($data['pending_tasks'] ?? 0);
            $upcomingAppointments = is_array($data['upcoming_appointments'] ?? null) ? $data['upcoming_appointments'] : array();
            $todayOfficeVisits = is_array($data['today_office_visits'] ?? null) ? $data['today_office_visits'] : array();
            $pendingTasksList = is_array($data['pending_tasks_list'] ?? null) ? $data['pending_tasks_list'] : array();
        ?>

        <!-- Page Header -->
        <div class="d-flex flex-wrap align-items-center justify-content-between my-4 gap-3">
            <div>
                <h4 class="ds-dash-title mb-1">Exhibition &amp; Visitor Dashboard</h4>
                <p class="text-muted fs-12 mb-0">Live exhibition footfall, office visits, staff appointments, tasks &amp; follow-ups.</p>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <a href="<?php echo base_url().'addvisitor/'.$latestEid.'?scan=1';?>" class="btn btn-primary btn-sm px-3 fw-semibold">
                    <i class="ri-qr-scan-2-line me-1"></i>Scan Visiting Card
                </a>
                <a href="<?php echo base_url().'officevisits';?>" class="btn btn-success btn-sm px-3 fw-semibold">
                    <i class="ri-building-2-line me-1"></i>+ Office Visitor
                </a>
                <a href="<?php echo base_url().'appointments';?>" class="btn btn-info text-fixed-white btn-sm px-3 fw-semibold">
                    <i class="ri-calendar-check-line me-1"></i>Schedule Meeting
                </a>
                <a href="<?php echo base_url().'followups';?>" class="btn ds-btn-followup btn-sm px-3 fw-semibold">
                    <i class="ri-notification-3-line me-1"></i>Follow-Ups &amp; Reminders
                </a>
                <a href="<?php echo base_url().'addexhibition';?>" class="btn ds-dash-btn-ex btn-sm px-3 fw-semibold">
                    <i class="ri-calendar-event-line me-1"></i>New Exhibition
                </a>
            </div>
        </div>

        <!-- KPI Summary Row -->
        <div class="row g-3 mb-4">
            <div class="col-xl-3 col-sm-6">
                <div class="card ds-kpi-card h-100">
                    <div class="card-body d-flex align-items-center justify-content-between gap-2">
                        <div>
                            <div class="ds-kpi-label">Total Visitors</div>
                            <div class="ds-kpi-num my-1"><?php echo $visitorsCount; ?></div>
                            <span class="badge bg-success-transparent text-success fs-11 fw-medium">
                                <i class="ri-user-add-line me-1"></i><?php echo $todayCount; ?> added today
                            </span>
                        </div>
                        <div class="ds-kpi-icon bg-primary-transparent text-primary">
                            <i class="ri-group-line"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-sm-6">
                <div class="card ds-kpi-card h-100">
                    <div class="card-body d-flex align-items-center justify-content-between gap-2">
                        <div>
                            <div class="ds-kpi-label">Today's Check-Ins</div>
                            <div class="ds-kpi-num my-1"><?php echo $todayCount; ?></div>
                            <span class="text-muted fs-11"><?php echo date('d M Y'); ?></span>
                        </div>
                        <div class="ds-kpi-icon bg-info-transparent text-info">
                            <i class="ri-qr-scan-line"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-sm-6">
                <div class="card ds-kpi-card h-100">
                    <div class="card-body d-flex align-items-center justify-content-between gap-2">
                        <div>
                            <div class="ds-kpi-label">Active Exhibitions</div>
                            <div class="ds-kpi-num my-1"><?php echo $exhibitionCount; ?></div>
                            <a href="<?php echo base_url().'exhibition';?>" class="fs-11 text-primary fw-semibold text-decoration-none">Manage exhibitions &rarr;</a>
                        </div>
                        <div class="ds-kpi-icon bg-warning-transparent text-warning">
                            <i class="ri-store-2-line"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-sm-6">
                <div class="card ds-kpi-card h-100">
                    <div class="card-body d-flex align-items-center justify-content-between gap-2">
                        <div>
                            <div class="ds-kpi-label">Inquiries &amp; Conversion</div>
                            <div class="ds-kpi-num my-1"><?php echo $inquiryCount; ?></div>
                            <span class="badge bg-secondary-transparent text-secondary fs-11 fw-medium"><?php echo $convRate; ?>% of visitors</span>
                        </div>
                        <div class="ds-kpi-icon bg-success-transparent text-success">
                            <i class="ri-line-chart-line"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Analytics Charts Row -->
        <div class="row g-3 mb-4">
            <div class="col-lg-7">
                <div class="card ds-static-card h-100">
                    <div class="ds-section-hdr">
                        <h6 class="ds-section-title">Visitors by Exhibition</h6>
                        <a href="<?php echo base_url().'exhibitionsreport';?>" class="btn btn-sm btn-outline-primary py-1 px-2 fs-11 fw-medium">Full Report</a>
                    </div>
                    <div class="card-body">
                        <?php if (count($exStats)): ?>
                            <div id="dsExhibitionChart" class="w-100" style="min-height: 290px;"></div>
                        <?php else: ?>
                            <div class="text-center text-muted py-5 fs-12">No visitor footfall recorded yet. Scan or add a visitor to view charts.</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="card ds-static-card h-100">
                    <div class="ds-section-hdr">
                        <h6 class="ds-section-title">Top Business Categories</h6>
                        <a href="<?php echo base_url().'businesscategory';?>" class="btn btn-sm btn-outline-secondary py-1 px-2 fs-11 fw-medium">Categories</a>
                    </div>
                    <div class="card-body">
                        <?php if (count($catStats)): ?>
                            <div id="dsCategoryChart" class="w-100" style="min-height: 290px;"></div>
                        <?php else: ?>
                            <div class="text-center text-muted py-5 fs-12">No categorized visitors yet.</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Visitors with 1-Click Follow-Up -->
        <div class="row g-3 mb-4">
            <div class="col-12">
                <div class="card ds-static-card">
                    <div class="ds-section-hdr">
                        <h6 class="ds-section-title">Recent Visitors &amp; Instant Follow-Up</h6>
                        <a href="<?php echo base_url().'visitor';?>" class="btn btn-sm btn-outline-primary py-1 px-3 fs-12 fw-medium">View All Visitors</a>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table ds-table table-hover align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>Visitor</th>
                                        <th>Company</th>
                                        <th>Category</th>
                                        <th>Exhibition</th>
                                        <th>Contact</th>
                                        <th>Date</th>
                                        <th class="text-end">Quick Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (count($recentVisitors)): ?>
                                        <?php foreach ($recentVisitors as $rv): ?>
                                            <?php
                                                $waDigits = preg_replace('/\D+/', '', $rv['v_isdcode'].$rv['v_mobile']);
                                                $rawMsg = trim((string)($rv['e_msg1'] ?? ''));
                                                if ($rawMsg === '') {
                                                    $rawMsg = 'Hello '.$rv['v_name'].', thank you for visiting our stall at '.$rv['e_name'].'. We look forward to connecting with you!';
                                                }
                                                $waHref = 'https://wa.me/'.$waDigits.'?text='.rawurlencode($rawMsg);
                                            ?>
                                            <tr>
                                                <td class="fw-semibold text-dark"><?php echo esc($rv['v_name']); ?></td>
                                                <td><?php echo esc($rv['v_companyname'] ?: '-'); ?></td>
                                                <td><span class="badge bg-light text-dark border fw-medium"><?php echo esc($rv['bc_name'] ?: 'General'); ?></span></td>
                                                <td><?php echo esc($rv['e_name'] ?: '-'); ?></td>
                                                <td class="text-nowrap">+<?php echo esc($rv['v_isdcode'].' '.$rv['v_mobile']); ?></td>
                                                <td class="text-muted fs-12 text-nowrap"><?php echo $rv['v_addedDate'] ? date('d M Y', strtotime($rv['v_addedDate'])) : '-'; ?></td>
                                                <td class="text-end text-nowrap">
                                                    <a href="<?php echo $waHref; ?>" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-success py-0 px-2" title="Send WhatsApp Greeting">
                                                        <i class="ri-whatsapp-line me-1"></i>WhatsApp
                                                    </a>
                                                    <a href="<?php echo base_url().'addinquiry?vid='.$rv['v_id']; ?>" class="btn btn-sm btn-outline-primary py-0 px-2" title="Convert to Inquiry">
                                                        <i class="ri-arrow-right-circle-line me-1"></i>Inquiry
                                                    </a>
                                                    <a href="<?php echo base_url().'editvisitor/'.$rv['v_id']; ?>" class="btn btn-sm btn-outline-secondary py-0 px-2" title="Edit Visitor">
                                                        <i class="ri-edit-2-line"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr><td colspan="7" class="text-center text-muted py-4">No visitors added yet.</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Office Operations & Pipeline Row -->
        <div class="row g-3 mb-4">
            <div class="col-xl-3 col-sm-6">
                <a href="<?php echo base_url().'officevisits';?>" class="card ds-ops-card ds-ops-emerald h-100 text-decoration-none">
                    <div class="card-body d-flex align-items-center justify-content-between gap-2 ps-4">
                        <div>
                            <div class="ds-kpi-label">Office Visitors Today</div>
                            <div class="ds-kpi-num my-1"><?php echo $officeToday; ?></div>
                            <div class="fs-11 text-success fw-medium">Logged by staff members</div>
                        </div>
                        <div class="ds-kpi-icon bg-success-transparent text-success rounded-circle">
                            <i class="ri-door-open-line"></i>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-xl-3 col-sm-6">
                <a href="<?php echo base_url().'appointments';?>" class="card ds-ops-card ds-ops-blue h-100 text-decoration-none">
                    <div class="card-body d-flex align-items-center justify-content-between gap-2 ps-4">
                        <div>
                            <div class="ds-kpi-label">Scheduled Meetings</div>
                            <div class="ds-kpi-num my-1"><?php echo $pendingAppointments; ?></div>
                            <div class="fs-11 text-primary fw-medium">Gmail Calendar &amp; Done tracking</div>
                        </div>
                        <div class="ds-kpi-icon bg-primary-transparent text-primary rounded-circle">
                            <i class="ri-calendar-todo-line"></i>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-xl-3 col-sm-6">
                <a href="<?php echo base_url().'tasks';?>" class="card ds-ops-card ds-ops-amber h-100 text-decoration-none">
                    <div class="card-body d-flex align-items-center justify-content-between gap-2 ps-4">
                        <div>
                            <div class="ds-kpi-label">Pending Tasks</div>
                            <div class="ds-kpi-num my-1"><?php echo $pendingTasks; ?></div>
                            <div class="fs-11 text-warning fw-medium">Assigned to staff team</div>
                        </div>
                        <div class="ds-kpi-icon bg-warning-transparent text-warning rounded-circle">
                            <i class="ri-task-line"></i>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-xl-3 col-sm-6">
                <a href="<?php echo base_url().'followups';?>" class="card ds-ops-card ds-ops-cyan h-100 text-decoration-none">
                    <div class="card-body d-flex align-items-center justify-content-between gap-2 ps-4">
                        <div>
                            <div class="ds-kpi-label">Follow-Ups &amp; Reminders</div>
                            <div class="ds-kpi-num my-1">Hub</div>
                            <div class="fs-11 text-info fw-medium">WhatsApp &amp; Email reminders</div>
                        </div>
                        <div class="ds-kpi-icon bg-info-transparent text-info rounded-circle">
                            <i class="ri-mail-send-line"></i>
                        </div>
                    </div>
                </a>
            </div>
        </div>

        <!-- Upcoming Meetings, Today's Office Visits & Pending Tasks -->
        <div class="row g-3 mb-4">
            <div class="col-xl-4 col-lg-6">
                <div class="card ds-static-card h-100">
                    <div class="ds-section-hdr">
                        <h6 class="ds-section-title"><i class="ri-building-2-line me-1 text-success"></i>Today's Office Visitors</h6>
                        <a href="<?php echo base_url().'officevisits';?>" class="fs-12 text-primary fw-semibold text-decoration-none">View All</a>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table ds-mini-table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th style="width:38%;">Visitor</th>
                                        <th style="width:32%;">Meet With</th>
                                        <th style="width:30%;">Added By</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($todayOfficeVisits)): foreach ($todayOfficeVisits as $ov): ?>
                                    <tr>
                                        <td>
                                            <div class="fw-semibold"><?php echo esc($ov['ov_name']); ?></div>
                                            <div class="text-muted fs-11"><?php echo esc($ov['ov_company'] ?: $ov['ov_mobile']); ?></div>
                                        </td>
                                        <td><?php echo esc($ov['ov_meet_person'] ?: ($ov['staff_name'] ?: '-')); ?></td>
                                        <td><span class="badge bg-info-transparent text-info"><?php echo esc(($ov['ov_added_by'] ?? '') ?: 'Admin'); ?></span></td>
                                    </tr>
                                    <?php endforeach; else: ?>
                                    <tr><td colspan="3" class="text-center text-muted py-4 fs-12">No office visits logged today.</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-4 col-lg-6">
                <div class="card ds-static-card h-100">
                    <div class="ds-section-hdr">
                        <h6 class="ds-section-title"><i class="ri-calendar-check-line me-1 text-primary"></i>Upcoming Staff Meetings</h6>
                        <a href="<?php echo base_url().'appointments';?>" class="fs-12 text-primary fw-semibold text-decoration-none">Manage</a>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table ds-mini-table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th style="width:40%;">Meeting</th>
                                        <th style="width:32%;">Staff</th>
                                        <th style="width:28%;">When</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($upcomingAppointments)): foreach ($upcomingAppointments as $ap): ?>
                                    <tr>
                                        <td>
                                            <div class="fw-semibold"><?php echo esc($ap['ap_title']); ?></div>
                                            <div class="text-muted fs-11"><?php echo esc($ap['ap_client_name']); ?></div>
                                        </td>
                                        <td><?php echo esc($ap['staff_name'] ?: '-'); ?></td>
                                        <td class="text-nowrap">
                                            <div><?php echo date('d M', strtotime($ap['ap_date'])); ?></div>
                                            <span class="text-primary fs-11"><?php echo date('h:i A', strtotime($ap['ap_start_time'])); ?></span>
                                        </td>
                                    </tr>
                                    <?php endforeach; else: ?>
                                    <tr><td colspan="3" class="text-center text-muted py-4 fs-12">No scheduled meetings.</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-4 col-lg-12">
                <div class="card ds-static-card h-100">
                    <div class="ds-section-hdr">
                        <h6 class="ds-section-title"><i class="ri-task-line me-1 text-warning"></i>Pending Staff Tasks</h6>
                        <a href="<?php echo base_url().'tasks';?>" class="fs-12 text-primary fw-semibold text-decoration-none">View All</a>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table ds-mini-table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th style="width:42%;">Task</th>
                                        <th style="width:30%;">Assignee</th>
                                        <th style="width:28%;">Due</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($pendingTasksList)): foreach ($pendingTasksList as $tk): ?>
                                    <tr>
                                        <td>
                                            <div class="fw-semibold"><?php echo esc($tk['tk_title']); ?></div>
                                            <span class="badge bg-<?php echo ($tk['tk_priority'] === 'High' || $tk['tk_priority'] === 'Urgent') ? 'danger' : 'warning'; ?>-transparent fs-10"><?php echo esc($tk['tk_priority']); ?></span>
                                        </td>
                                        <td><?php echo esc($tk['staff_name'] ?: '-'); ?></td>
                                        <td class="text-nowrap"><?php echo !empty($tk['tk_due_date']) ? date('d M Y', strtotime($tk['tk_due_date'])) : '-'; ?></td>
                                    </tr>
                                    <?php endforeach; else: ?>
                                    <tr><td colspan="3" class="text-center text-muted py-4 fs-12">No pending tasks.</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Navigation Modules -->
        <div class="row g-3">
            <div class="col-xl-4 col-md-6">
                <a href="<?php echo base_url().'exhibition';?>" class="text-decoration-none">
                    <div class="card ds-module-card ds-grad-blue h-100">
                        <div class="card-body d-flex align-items-center justify-content-between gap-2">
                            <div>
                                <h5 class="fw-bold mb-1 text-fixed-white fs-16">Exhibitions</h5>
                                <p class="mb-0 fs-12 text-fixed-white opacity-90"><?php echo $exhibitionCount; ?> active event(s) &amp; QR check-in</p>
                            </div>
                            <img src="<?php echo base_url().'uploads/dashboard_icons/exhibition.png';?>" alt="Exhibition" class="ds-module-img">
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-xl-4 col-md-6">
                <a href="<?php echo base_url().'guests';?>" class="text-decoration-none">
                    <div class="card ds-module-card ds-grad-rose h-100">
                        <div class="card-body d-flex align-items-center justify-content-between gap-2">
                            <div>
                                <h5 class="fw-bold mb-1 text-fixed-white fs-16">Guest Logins</h5>
                                <p class="mb-0 fs-12 text-fixed-white opacity-90">Manage booth staff access</p>
                            </div>
                            <img src="<?php echo base_url().'uploads/dashboard_icons/guest_login.png';?>" alt="Guest Login" class="ds-module-img">
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-xl-4 col-md-6">
                <a href="<?php echo base_url().'businesscategory';?>" class="text-decoration-none">
                    <div class="card ds-module-card ds-grad-green h-100">
                        <div class="card-body d-flex align-items-center justify-content-between gap-2">
                            <div>
                                <h5 class="fw-bold mb-1 text-fixed-white fs-16">Business Categories</h5>
                                <p class="mb-0 fs-12 text-fixed-white opacity-90">Industry tags for smart scan</p>
                            </div>
                            <img src="<?php echo base_url().'uploads/dashboard_icons/business_category.png';?>" alt="Business Category" class="ds-module-img">
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-xl-4 col-md-6">
                <a href="<?php echo base_url().'services';?>" class="text-decoration-none">
                    <div class="card ds-module-card ds-grad-amber h-100">
                        <div class="card-body d-flex align-items-center justify-content-between gap-2">
                            <div>
                                <h5 class="fw-bold mb-1 text-fixed-white fs-16">Services</h5>
                                <p class="mb-0 fs-12 text-fixed-white opacity-90">Offerings &amp; stall products</p>
                            </div>
                            <img src="<?php echo base_url().'uploads/dashboard_icons/services.png';?>" alt="Services" class="ds-module-img">
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-xl-4 col-md-6">
                <a href="<?php echo base_url().'visitor';?>" class="text-decoration-none">
                    <div class="card ds-module-card ds-grad-cyan h-100">
                        <div class="card-body d-flex align-items-center justify-content-between gap-2">
                            <div>
                                <h5 class="fw-bold mb-1 text-fixed-white fs-16">Visitors [ <?php echo $visitorsCount; ?> ]</h5>
                                <p class="mb-0 fs-12 text-fixed-white opacity-90">Browse, scan cards &amp; export</p>
                            </div>
                            <img src="<?php echo base_url().'uploads/dashboard_icons/visitor.png';?>" alt="Visitors" class="ds-module-img">
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-xl-4 col-md-6">
                <a href="<?php echo base_url().'inquiry';?>" class="text-decoration-none">
                    <div class="card ds-module-card ds-grad-slate h-100">
                        <div class="card-body d-flex align-items-center justify-content-between gap-2">
                            <div>
                                <h5 class="fw-bold mb-1 text-fixed-white fs-16">Inquiries [ <?php echo $inquiryCount; ?> ]</h5>
                                <p class="mb-0 fs-12 text-fixed-white opacity-90">Track follow-ups &amp; journey</p>
                            </div>
                            <img src="<?php echo base_url().'uploads/dashboard_icons/inquiry.png';?>" alt="Inquiry" class="ds-module-img">
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>
</div>
<!-- End::app-content -->

<script>
document.addEventListener('DOMContentLoaded', function () {
    if (typeof ApexCharts === 'undefined') { return; }

    var isDarkMode = document.documentElement.getAttribute('data-theme-mode') === 'dark';
    var exChart = null;
    var catChart = null;

    var exLabels = <?php echo json_encode(array_map(function($r){ return $r['e_name'] ?: ('Exhibition #' . $r['e_id']); }, $exStats)); ?>;
    var exValues = <?php echo json_encode(array_map(function($r){ return (int)$r['footfall']; }, $exStats)); ?>;
    if (exLabels.length && document.getElementById('dsExhibitionChart')) {
        exChart = new ApexCharts(document.getElementById('dsExhibitionChart'), {
            chart: { type: 'bar', height: 290, toolbar: { show: false }, fontFamily: 'Inter, system-ui, sans-serif', foreColor: isDarkMode ? '#cbd5e1' : '#475569' },
            series: [{ name: 'Visitors', data: exValues }],
            xaxis: {
                categories: exLabels,
                labels: {
                    rotate: -20,
                    rotateAlways: false,
                    trim: true,
                    maxHeight: 75,
                    style: { colors: isDarkMode ? '#cbd5e1' : '#475569', fontSize: '11px' }
                }
            },
            yaxis: { labels: { style: { colors: isDarkMode ? '#94a3b8' : '#64748b', fontSize: '11px' } } },
            colors: ['#2563eb'],
            plotOptions: {
                bar: {
                    borderRadius: 8,
                    columnWidth: exLabels.length <= 2 ? '56px' : '42%'
                }
            },
            dataLabels: { enabled: true },
            grid: { borderColor: isDarkMode ? '#2d3340' : '#f1f5f9' }
        });
        exChart.render();
    }

    var catLabels = <?php echo json_encode(array_map(function($r){ return $r['bc_name']; }, $catStats)); ?>;
    var catValues = <?php echo json_encode(array_map(function($r){ return (int)$r['total']; }, $catStats)); ?>;
    if (catLabels.length && document.getElementById('dsCategoryChart')) {
        catChart = new ApexCharts(document.getElementById('dsCategoryChart'), {
            chart: { type: 'donut', height: 290, fontFamily: 'Inter, system-ui, sans-serif', foreColor: isDarkMode ? '#cbd5e1' : '#475569' },
            series: catValues,
            labels: catLabels,
            colors: ['#2563eb', '#10b981', '#f59e0b', '#4f46e5', '#f43f5e', '#06b6d4'],
            stroke: { width: 2, colors: [isDarkMode ? '#1a1d24' : '#ffffff'] },
            plotOptions: {
                pie: {
                    donut: {
                        size: '65%',
                        labels: {
                            show: true,
                            name: {
                                show: true,
                                fontSize: '12px',
                                fontWeight: 600,
                                color: isDarkMode ? '#94a3b8' : '#64748b',
                                offsetY: -4
                            },
                            value: {
                                show: true,
                                fontSize: '22px',
                                fontWeight: 700,
                                color: isDarkMode ? '#f8fafc' : '#0f172a',
                                offsetY: 4,
                                formatter: function (val) { return val; }
                            },
                            total: {
                                show: true,
                                label: 'Total',
                                fontSize: '12px',
                                fontWeight: 600,
                                color: isDarkMode ? '#94a3b8' : '#64748b',
                                formatter: function (w) {
                                    return w.globals.seriesTotals.reduce(function (a, b) { return a + b; }, 0);
                                }
                            }
                        }
                    }
                }
            },
            dataLabels: {
                enabled: true,
                style: { fontSize: '11px', fontWeight: 600, colors: ['#ffffff'] },
                dropShadow: { enabled: false },
                formatter: function (val) { return Math.round(val) + '%'; }
            },
            legend: {
                position: 'bottom',
                horizontalAlign: 'center',
                fontSize: '12px',
                fontWeight: 500,
                labels: { colors: isDarkMode ? '#cbd5e1' : '#334155' },
                markers: { width: 9, height: 9, radius: 9 },
                itemMargin: { horizontal: 10, vertical: 4 },
                formatter: function (seriesName, opts) {
                    return seriesName + ' (' + opts.w.globals.series[opts.seriesIndex] + ')';
                }
            },
            tooltip: {
                y: { formatter: function (val) { return val + ' visitor(s)'; } }
            }
        });
        catChart.render();
    }

    window.addEventListener('ds-theme-change', function (e) {
        var dark = e && e.detail && e.detail.mode === 'dark';
        if (exChart) {
            exChart.updateOptions({
                chart: { foreColor: dark ? '#cbd5e1' : '#475569' },
                xaxis: { labels: { style: { colors: dark ? '#cbd5e1' : '#475569' } } },
                yaxis: { labels: { style: { colors: dark ? '#94a3b8' : '#64748b' } } },
                grid: { borderColor: dark ? '#2d3340' : '#f1f5f9' }
            });
        }
        if (catChart) {
            catChart.updateOptions({
                chart: { foreColor: dark ? '#cbd5e1' : '#475569' },
                stroke: { colors: [dark ? '#1a1d24' : '#ffffff'] },
                plotOptions: {
                    pie: {
                        donut: {
                            labels: {
                                name: { color: dark ? '#94a3b8' : '#64748b' },
                                value: { color: dark ? '#f8fafc' : '#0f172a' },
                                total: { color: dark ? '#94a3b8' : '#64748b' }
                            }
                        }
                    }
                },
                legend: { labels: { colors: dark ? '#cbd5e1' : '#334155' } }
            });
        }
    });
});
</script>
