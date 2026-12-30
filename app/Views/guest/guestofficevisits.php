<div class="main-content app-content">
    <div class="container-fluid">
        <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb gap-2">
            <div>
                <h4 class="mb-1 fw-bold">Office Visitors</h4>
                <p class="text-muted fs-12 mb-0">Logged in as <strong><?php echo esc(ucwords(session('guestName') ?: 'Staff')); ?></strong> &bull; Record details of visitors coming to the office.</p>
            </div>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#guestOfficeVisitModal">
                <i class="ri-user-add-line me-1"></i>Add Office Visitor
            </button>
        </div>

        <?php if (session()->getFlashdata('crm_msg')): ?>
            <div class="alert alert-success alert-dismissible fade show"><?php echo esc(session()->getFlashdata('crm_msg')); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('crm_error')): ?>
            <div class="alert alert-danger alert-dismissible fade show"><?php echo esc(session()->getFlashdata('crm_error')); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        <?php endif; ?>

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
                                <th>Mobile</th>
                                <th>Email</th>
                                <th>Whom To Meet</th>
                                <th>Added By (Staff)</th>
                                <th>Purpose / Requirement</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $i = 1; foreach (($data['visits'] ?? []) as $ov): ?>
                                <?php $meetName = $ov['ov_meet_person'] ?: ($ov['staff_name'] ?: '-'); ?>
                                <tr>
                                    <td><?php echo $i++; ?></td>
                                    <td><?php echo date('d M Y', strtotime($ov['ov_date'])); ?></td>
                                    <td class="fw-semibold"><?php echo esc($ov['ov_name']); ?></td>
                                    <td><?php echo esc($ov['ov_company'] ?: '-'); ?></td>
                                    <td><?php echo esc(($ov['ov_mobile']) ? ($ov['ov_isdcode'].'-'.$ov['ov_mobile']) : '-'); ?></td>
                                    <td><?php echo esc($ov['ov_email'] ?: '-'); ?></td>
                                    <td><span class="badge bg-primary-transparent text-primary"><?php echo esc($meetName); ?></span></td>
                                    <td><span class="badge bg-info-transparent text-info"><?php echo esc(($ov['ov_added_by'] ?? '') ?: 'Staff'); ?></span></td>
                                    <td style="white-space:normal;min-width:180px;"><?php echo esc($ov['ov_purpose'] ?: '-'); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Staff Office Visitor Entry Modal -->
<div class="modal fade" id="guestOfficeVisitModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <form method="post" action="<?php echo base_url().'guestofficevisits/save'; ?>" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold"><i class="ri-user-add-line text-primary me-2"></i>Add Office Visitor Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body row g-3">
                <div class="col-md-6">
                    <label class="form-label">Visitor Name *</label>
                    <input type="text" name="ov_name" class="form-control" required placeholder="Enter visitor full name">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Company / Organization</label>
                    <input type="text" name="ov_company" class="form-control" placeholder="Company name">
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
                <div class="col-md-6">
                    <label class="form-label">Whom To Meet (Select Staff)</label>
                    <select name="staff_id" class="form-select">
                        <option value="0">-- Select Office Staff --</option>
                        <?php foreach (($data['staff_list'] ?? []) as $s): ?>
                            <option value="<?php echo $s['st_id']; ?>"><?php echo esc($s['st_name'].($s['st_role'] ? ' ('.$s['st_role'].')' : '')); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Or Type Person Name</label>
                    <input type="text" name="ov_meet_person" class="form-control" placeholder="Optional custom person name">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Visit Date *</label>
                    <input type="date" name="ov_date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                </div>
                <div class="col-md-8">
                    <label class="form-label">Purpose / Requirement Notes</label>
                    <input type="text" name="ov_purpose" class="form-control" placeholder="e.g. Product demo, quotation discussion, vendor meeting">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Save Visitor</button>
            </div>
        </form>
    </div>
</div>
