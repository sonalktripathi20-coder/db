<div class="main-content app-content">
    <div class="container-fluid">
        <?php
            $list = $data['assignments'] ?? [];
            $totalAssign = count($list);
            $attendedCnt = 0;
            $completedCnt = 0;
            $totalVisitors = 0;
            foreach ($list as $a) {
                if ($a['es_status'] === 'Attended') { $attendedCnt++; }
                if ($a['es_status'] === 'Completed') { $completedCnt++; }
                $totalVisitors += (int)($a['visitors_captured'] ?? 0);
            }
            $fEid = (int)($data['filter_eid'] ?? 0);
            $fSt = $data['filter_status'] ?? 'all';
        ?>

        <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb gap-2">
            <div>
                <h4 class="mb-1 fw-bold">Exhibition Staff Assignment &amp; Tracking</h4>
                <p class="text-muted fs-12 mb-0">Assign staff members to attend exhibitions, send WhatsApp duty notices, track attendance &amp; visitors captured.</p>
            </div>
            <div class="d-flex gap-2">
                <a href="<?php echo base_url().'exhibition'; ?>" class="btn btn-outline-secondary">
                    <i class="ri-arrow-left-line me-1"></i>Back to Exhibitions
                </a>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#assignExhibitionStaffModal" id="assignExStaffOpenBtn">
                    <i class="ri-user-star-line me-1"></i>Assign Staff to Exhibition
                </button>
            </div>
        </div>

        <?php if (session()->getFlashdata('crm_msg')): ?>
            <div class="alert alert-success alert-dismissible fade show"><?php echo esc(session()->getFlashdata('crm_msg')); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('crm_error')): ?>
            <div class="alert alert-danger alert-dismissible fade show"><?php echo esc(session()->getFlashdata('crm_error')); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        <?php endif; ?>

        <div class="row g-3 mb-3">
            <div class="col-xl-3 col-sm-6">
                <div class="card custom-card mb-0 border-start border-4 border-primary">
                    <div class="card-body py-3">
                        <div class="text-muted fs-12">Total Staff Assignments</div>
                        <h4 class="fw-bold mb-0 mt-1"><?php echo $totalAssign; ?></h4>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-sm-6">
                <div class="card custom-card mb-0 border-start border-4 border-info">
                    <div class="card-body py-3">
                        <div class="text-muted fs-12">Checked In / Attended</div>
                        <h4 class="fw-bold mb-0 mt-1 text-info"><?php echo $attendedCnt; ?></h4>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-sm-6">
                <div class="card custom-card mb-0 border-start border-4 border-success">
                    <div class="card-body py-3">
                        <div class="text-muted fs-12">Duty Completed</div>
                        <h4 class="fw-bold mb-0 mt-1 text-success"><?php echo $completedCnt; ?></h4>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-sm-6">
                <div class="card custom-card mb-0 border-start border-4 border-warning">
                    <div class="card-body py-3">
                        <div class="text-muted fs-12">Visitors Logged by Assigned Staff</div>
                        <h4 class="fw-bold mb-0 mt-1 text-warning"><?php echo $totalVisitors; ?></h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="card custom-card mb-3">
            <div class="card-body py-2">
                <form method="get" action="<?php echo base_url().'exhibitionstaff'; ?>" class="row g-2 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label fs-12 mb-1">Filter by Exhibition</label>
                        <select name="eid" class="form-select form-select-sm">
                            <option value="0">-- All Exhibitions --</option>
                            <?php foreach (($data['exhibitions'] ?? []) as $ex): ?>
                                <option value="<?php echo $ex['e_id']; ?>" <?php echo ($fEid === (int)$ex['e_id']) ? 'selected' : ''; ?>><?php echo esc($ex['e_name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fs-12 mb-1">Filter by Status</label>
                        <select name="status" class="form-select form-select-sm">
                            <option value="all" <?php echo $fSt === 'all' ? 'selected' : ''; ?>>All Statuses</option>
                            <option value="Assigned" <?php echo $fSt === 'Assigned' ? 'selected' : ''; ?>>Assigned</option>
                            <option value="Attended" <?php echo $fSt === 'Attended' ? 'selected' : ''; ?>>Attended</option>
                            <option value="Completed" <?php echo $fSt === 'Completed' ? 'selected' : ''; ?>>Completed</option>
                            <option value="Absent" <?php echo $fSt === 'Absent' ? 'selected' : ''; ?>>Absent</option>
                        </select>
                    </div>
                    <div class="col-md-4 d-flex gap-2">
                        <button type="submit" class="btn btn-sm btn-primary">Filter</button>
                        <a href="<?php echo base_url().'exhibitionstaff'; ?>" class="btn btn-sm btn-outline-secondary">Reset</a>
                    </div>
                </form>
            </div>
        </div>

        <div class="card custom-card">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="file-export" class="table table-bordered align-middle text-nowrap w-100">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Exhibition</th>
                                <th>Assigned Staff</th>
                                <th>Booth Role &amp; Shift</th>
                                <th>Duty Date</th>
                                <th>Visitors Captured</th>
                                <th>Status</th>
                                <th>Tracking &amp; Notify</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $i = 1; foreach ($list as $es): ?>
                                <?php
                                    $stMob = preg_replace('/\D+/', '', (string)($es['staff_mobile'] ?? ''));
                                    if (strlen($stMob) === 10) { $stMob = '91'.$stMob; }
                                    $waText = "Exhibition Duty Assigned: You are assigned to attend \"{$es['e_name']}\" (Location: ".($es['e_location'] ?: 'Venue').") on ".date('d M Y', strtotime($es['es_duty_date']))." [{$es['es_shift']}] as {$es['es_role']}.";
                                    $waUrl = $stMob ? 'https://wa.me/'.$stMob.'?text='.rawurlencode($waText) : '';
                                    $badgeCls = $es['es_status'] === 'Completed' ? 'bg-success' : ($es['es_status'] === 'Attended' ? 'bg-info text-dark' : ($es['es_status'] === 'Absent' ? 'bg-danger' : 'bg-warning text-dark'));
                                ?>
                                <tr>
                                    <td><?php echo $i++; ?></td>
                                    <td>
                                        <div class="fw-semibold"><?php echo esc($es['e_name'] ?: '-'); ?></div>
                                        <small class="text-muted"><?php echo esc($es['e_location'] ?: ''); ?></small>
                                    </td>
                                    <td>
                                        <div class="fw-semibold"><?php echo esc($es['staff_name'] ?: '-'); ?></div>
                                        <small class="text-muted"><?php echo esc($es['staff_mobile'] ?: $es['staff_email']); ?></small>
                                    </td>
                                    <td>
                                        <span class="badge bg-primary-transparent text-primary"><?php echo esc($es['es_role']); ?></span>
                                        <div class="fs-11 text-muted mt-1"><?php echo esc($es['es_shift']); ?></div>
                                        <?php if (!empty($es['es_notes'])): ?><small class="text-muted"><?php echo esc($es['es_notes']); ?></small><?php endif; ?>
                                    </td>
                                    <td><?php echo $es['es_duty_date'] ? date('d M Y', strtotime($es['es_duty_date'])) : '-'; ?></td>
                                    <td>
                                        <a href="<?php echo base_url().'viewvisitors/'.$es['e_id']; ?>" class="badge bg-success-transparent text-success fs-12 text-decoration-none">
                                            <?php echo (int)($es['visitors_captured'] ?? 0); ?> Visitors
                                        </a>
                                    </td>
                                    <td><span class="badge <?php echo $badgeCls; ?>"><?php echo esc($es['es_status']); ?></span></td>
                                    <td class="text-nowrap">
                                        <?php if ($es['es_status'] === 'Assigned'): ?>
                                            <a href="<?php echo base_url().'exhibitionstaff/status/'.$es['es_id'].'/attended'; ?>" class="btn btn-sm btn-info py-0 px-2">Attended</a>
                                        <?php endif; ?>
                                        <?php if ($es['es_status'] !== 'Completed'): ?>
                                            <a href="<?php echo base_url().'exhibitionstaff/status/'.$es['es_id'].'/completed'; ?>" class="btn btn-sm btn-success py-0 px-2">Done</a>
                                        <?php endif; ?>
                                        <?php if ($es['es_status'] === 'Assigned'): ?>
                                            <a href="<?php echo base_url().'exhibitionstaff/status/'.$es['es_id'].'/absent'; ?>" class="btn btn-sm btn-outline-danger py-0 px-2">Absent</a>
                                        <?php endif; ?>
                                        <?php if ($waUrl): ?>
                                            <a href="<?php echo $waUrl; ?>" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-success py-0 px-2" title="Send WhatsApp Duty Notice"><i class="ri-whatsapp-line"></i> Notify</a>
                                        <?php endif; ?>
                                        <a href="<?php echo base_url().'exhibitionstaff/delete/'.$es['es_id']; ?>" class="btn btn-sm btn-outline-secondary py-0 px-2" onclick="return confirm('Remove this assignment?');"><i class="ri-delete-bin-line"></i></a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Assign Staff Modal -->
<div class="modal fade" id="assignExhibitionStaffModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="post" action="<?php echo base_url().'exhibitionstaff/save'; ?>" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold"><i class="ri-user-star-line text-primary me-2"></i>Assign Staff to Exhibition</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body row g-3">
                <div class="col-12">
                    <label class="form-label">Exhibition *</label>
                    <select name="e_id" class="form-select" required>
                        <option value="">-- Select Exhibition --</option>
                        <?php foreach (($data['exhibitions'] ?? []) as $ex): ?>
                            <option value="<?php echo $ex['e_id']; ?>" <?php echo ($fEid === (int)$ex['e_id']) ? 'selected' : ''; ?>>
                                <?php echo esc($ex['e_name'].(!empty($ex['e_sdate']) ? ' ('.date('d M', strtotime($ex['e_sdate'])).')' : '')); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label">Staff Member *</label>
                    <select name="staff_id" class="form-select" required>
                        <option value="">-- Select Staff Member --</option>
                        <?php foreach (($data['staff_list'] ?? []) as $st): ?>
                            <option value="<?php echo $st['st_id']; ?>"><?php echo esc($st['st_name'].($st['st_role'] ? ' ('.$st['st_role'].')' : '')); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Booth Role / Duty</label>
                    <select name="es_role" class="form-select">
                        <option value="Booth Lead">Booth Lead</option>
                        <option value="Card Scanner &amp; Lead Capture" selected>Card Scanner &amp; Lead Capture</option>
                        <option value="Product Demo">Product Demo</option>
                        <option value="Client Hospitality">Client Hospitality</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Shift</label>
                    <select name="es_shift" class="form-select">
                        <option value="Full Day" selected>Full Day</option>
                        <option value="Morning Shift">Morning Shift</option>
                        <option value="Afternoon Shift">Afternoon Shift</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Duty Date *</label>
                    <input type="date" name="es_duty_date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Notes / Instructions</label>
                    <input type="text" name="es_notes" class="form-control" placeholder="e.g. Stall #B12, carry brochures">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Assign Staff</button>
            </div>
        </form>
    </div>
</div>
