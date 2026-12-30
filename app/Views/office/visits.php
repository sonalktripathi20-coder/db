<div class="main-content app-content">
    <div class="container-fluid">
        <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb gap-2">
            <div>
                <h4 class="mb-1 fw-bold">Office Visitors</h4>
                <p class="text-muted fs-12 mb-0">Visitor details added by staff members — who visited, whom they came to meet, and purpose.</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="<?php echo base_url().'visitorqr'; ?>" class="btn btn-outline-info">
                    <i class="ri-qr-code-line me-1"></i>Visitor QR
                </a>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#officeVisitModal">
                    <i class="ri-user-add-line me-1"></i>Add Office Visitor
                </button>
                <a href="<?php echo base_url().'appointments'; ?>" class="btn btn-outline-primary">
                    <i class="ri-calendar-check-line me-1"></i>Appointments &amp; Calendar
                </a>
            </div>
        </div>

        <?php if (session()->getFlashdata('crm_msg')): ?>
            <div class="alert alert-success alert-dismissible fade show"><?php echo esc(session()->getFlashdata('crm_msg')); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('crm_error')): ?>
            <div class="alert alert-danger alert-dismissible fade show"><?php echo esc(session()->getFlashdata('crm_error')); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        <?php endif; ?>

        <div class="card custom-card mb-3">
            <div class="card-body py-2">
                <form method="get" action="<?php echo base_url().'officevisits'; ?>" class="row g-2 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label fs-12 mb-1">From Date</label>
                        <input type="date" name="from" class="form-control form-control-sm" value="<?php echo esc($data['from']); ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fs-12 mb-1">To Date</label>
                        <input type="date" name="to" class="form-control form-control-sm" value="<?php echo esc($data['to']); ?>">
                    </div>
                    <div class="col-md-4 d-flex gap-2">
                        <button type="submit" class="btn btn-sm btn-primary">Filter</button>
                        <a href="<?php echo base_url().'officevisits'; ?>" class="btn btn-sm btn-outline-secondary">Reset</a>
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
                                <th>Date</th>
                                <th>Visitor Name</th>
                                <th>Company</th>
                                <th>Designation</th>
                                <th>Mobile</th>
                                <th>Email</th>
                                <th>Branch</th>
                                <th>Whom To Meet</th>
                                <th>Added By (Staff)</th>
                                <th>Purpose / Requirement</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $i = 1; foreach (($data['visits'] ?? []) as $ov): ?>
                                <?php
                                    $meetName = $ov['ov_meet_person'] ?: ($ov['staff_name'] ?: '-');
                                    $waDigits = preg_replace('/\D+/', '', ($ov['ov_isdcode'] ?: '91').$ov['ov_mobile']);
                                    $waHref = $waDigits ? 'https://wa.me/'.$waDigits.'?text='.rawurlencode('Hello '.$ov['ov_name'].', thank you for visiting our office today to meet '.$meetName.'.') : '';
                                ?>
                                <tr>
                                    <td><?php echo $i++; ?></td>
                                    <td><?php echo date('d M Y', strtotime($ov['ov_date'])); ?></td>
                                    <td class="fw-semibold"><?php echo esc($ov['ov_name']); ?></td>
                                    <td><?php echo esc($ov['ov_company'] ?: '-'); ?></td>
                                    <td><?php echo esc(($ov['ov_designation'] ?? '') ?: '-'); ?></td>
                                    <td><?php echo esc(($ov['ov_mobile']) ? ($ov['ov_isdcode'].'-'.$ov['ov_mobile']) : '-'); ?></td>
                                    <td><?php echo esc($ov['ov_email'] ?: '-'); ?></td>
                                    <td><?php echo !empty($ov['branch_name']) ? '<span class="badge bg-secondary-transparent text-dark">'.esc($ov['branch_name']).'</span>' : '<span class="text-muted">-</span>'; ?></td>
                                    <td><span class="badge bg-primary-transparent text-primary"><?php echo esc($meetName); ?></span></td>
                                    <td><span class="badge bg-info-transparent text-info"><?php echo esc(($ov['ov_added_by'] ?? '') ?: 'Admin'); ?></span></td>
                                    <td style="white-space:normal;min-width:180px;"><?php echo esc($ov['ov_purpose'] ?: '-'); ?></td>
                                    <td class="text-nowrap">
                                        <?php if ($waHref): ?>
                                            <a href="<?php echo $waHref; ?>" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-success py-0 px-2" title="Send WhatsApp"><i class="ri-whatsapp-line"></i></a>
                                        <?php endif; ?>
                                        <a href="<?php echo base_url().'appointments?name='.urlencode($ov['ov_name']).'&mobile='.urlencode($ov['ov_mobile']).'&email='.urlencode($ov['ov_email']).'&staff='.(int)$ov['staff_id']; ?>" class="btn btn-sm btn-outline-primary py-0 px-2" title="Schedule Follow-up Meeting">
                                            <i class="ri-calendar-event-line"></i> Meet
                                        </a>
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

<!-- Add Office Visitor Modal -->
<div class="modal fade" id="officeVisitModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <form method="post" action="<?php echo base_url().'officevisits/save'; ?>" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold"><i class="ri-user-add-line text-primary me-2"></i>Add Office Visitor</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body row g-3">
                <div class="col-md-4">
                    <label class="form-label">Visitor Name *</label>
                    <input type="text" name="ov_name" class="form-control" required placeholder="Enter visitor full name">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Company / Organization</label>
                    <input type="text" name="ov_company" class="form-control" placeholder="Company name">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Designation in Company</label>
                    <input type="text" name="ov_designation" class="form-control" placeholder="e.g. Director, Manager">
                </div>
                <div class="col-md-2">
                    <label class="form-label">ISD</label>
                    <input type="text" name="ov_isdcode" class="form-control" value="91">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Mobile Number</label>
                    <input type="text" name="ov_mobile" class="form-control" placeholder="10-digit mobile">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Email ID</label>
                    <input type="email" name="ov_email" class="form-control" placeholder="visitor@company.com">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Branch Asked</label>
                    <select name="branch_id" id="ovBranchSelect" class="form-select">
                        <option value="0">-- All / Any Branch --</option>
                        <?php foreach (($data['branches'] ?? []) as $br): ?>
                            <option value="<?php echo (int)$br['b_id']; ?>"><?php echo esc($br['b_name'].($br['b_city'] ? ' ('.$br['b_city'].')' : '')); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Whom To Meet (Staff)</label>
                    <select name="staff_id" id="ovStaffSelect" class="form-select">
                        <option value="0" data-branch="0">-- Select Office Staff --</option>
                        <?php foreach (($data['staff_list'] ?? []) as $s): ?>
                            <?php $roleLabel = ($s['st_type'] ?? '') ?: ($s['st_role'] ?? ''); ?>
                            <option value="<?php echo $s['st_id']; ?>" data-branch="<?php echo (int)($s['branch_id'] ?? 0); ?>"><?php echo esc($s['st_name'].($roleLabel ? ' ('.$roleLabel.')' : '').(!empty($s['branch_name']) ? ' - '.$s['branch_name'] : '')); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Or Type Person Name</label>
                    <input type="text" name="ov_meet_person" class="form-control" placeholder="Optional custom person name">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Visit Date *</label>
                    <input type="date" name="ov_date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                </div>
                <div class="col-md-8">
                    <label class="form-label">Added By (Staff Member) *</label>
                    <select name="logged_by_staff_id" class="form-select">
                        <option value="0">-- Logged In User (<?php echo esc(ucwords(session('adminName') ?: 'Admin')); ?>) --</option>
                        <?php foreach (($data['staff_list'] ?? []) as $s): ?>
                            <option value="<?php echo $s['st_id']; ?>"><?php echo esc($s['st_name'].($s['st_role'] ? ' ('.$s['st_role'].')' : '')); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label">Purpose / Requirement Notes</label>
                    <textarea name="ov_purpose" class="form-control" rows="2" placeholder="e.g. Product demo, quotation discussion, requirement details"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Save Visitor</button>
            </div>
        </form>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var branchSel = document.getElementById('ovBranchSelect');
    var staffSel = document.getElementById('ovStaffSelect');
    if (!branchSel || !staffSel) return;
    var allStaffOpts = Array.prototype.slice.call(staffSel.options).slice(1).map(function (o) {
        return { value: o.value, text: o.text, branch: parseInt(o.getAttribute('data-branch') || '0', 10) };
    });
    function filterOvStaff() {
        var bId = parseInt(branchSel.value || '0', 10);
        var cur = staffSel.value;
        staffSel.innerHTML = '';
        var defOpt = document.createElement('option');
        defOpt.value = '0';
        var matched = allStaffOpts.filter(function (item) {
            return bId === 0 || item.branch === bId;
        });
        defOpt.text = (bId > 0 && matched.length === 0) ? '-- No staff assigned to this branch --' : '-- Select Office Staff --';
        staffSel.appendChild(defOpt);
        matched.forEach(function (item) {
            var opt = document.createElement('option');
            opt.value = item.value;
            opt.text = item.text;
            opt.setAttribute('data-branch', String(item.branch));
            if (item.value === cur) opt.selected = true;
            staffSel.appendChild(opt);
        });
    }
    branchSel.addEventListener('change', filterOvStaff);
});
</script>
