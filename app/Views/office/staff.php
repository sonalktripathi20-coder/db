<div class="main-content app-content">
    <div class="container-fluid">
        <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb gap-2">
            <div>
                <h4 class="mb-1 fw-bold">Office &amp; Team Staff Directory</h4>
                <p class="text-muted fs-12 mb-0">Add staff members with their Gmail &amp; Password so they can log in at <a href="<?php echo base_url().'stafflogin'; ?>" target="_blank" class="fw-semibold text-primary">/stafflogin</a> to add visitor details, view appointments &amp; tasks.</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="<?php echo base_url().'stafflogin'; ?>" target="_blank" class="btn btn-outline-success btn-sm">
                    <i class="ri-login-circle-line me-1"></i>Staff Login
                </a>
                <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#staffModal" id="addStaffOpenBtn">
                    <i class="ri-user-add-line me-1"></i>Add Staff Member
                </button>
            </div>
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
                                <th>Staff Name</th>
                                <th>Branch</th>
                                <th>Staff Type</th>
                                <th>Role / Department</th>
                                <th>Mobile</th>
                                <th>Gmail / Email (for Calendar)</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $i = 1; foreach (($data['staff_list'] ?? []) as $st): ?>
                                <tr>
                                    <td><?php echo $i++; ?></td>
                                    <td class="fw-semibold"><?php echo esc($st['st_name']); ?></td>
                                    <td><span class="badge bg-info-transparent text-info"><?php echo esc(($st['branch_name'] ?? '') ?: 'Head Office / All'); ?></span></td>
                                    <td><?php echo !empty($st['st_type']) ? '<span class="badge bg-primary-transparent text-primary">'.esc($st['st_type']).'</span>' : '<span class="text-muted">-</span>'; ?></td>
                                    <td><?php echo esc($st['st_role'] ?: '-'); ?></td>
                                    <td><?php echo esc($st['st_mobile'] ?: '-'); ?></td>
                                    <td><?php echo esc($st['st_email'] ?: '-'); ?></td>
                                    <td>
                                        <?php if ((int)$st['st_status'] === 1): ?>
                                            <span class="badge bg-success-transparent text-success">Active</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger-transparent text-danger">Inactive</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2 edit-staff-btn"
                                            data-id="<?php echo $st['st_id']; ?>"
                                            data-name="<?php echo esc($st['st_name']); ?>"
                                            data-branch="<?php echo (int)($st['branch_id'] ?? 0); ?>"
                                            data-type="<?php echo esc($st['st_type'] ?? ''); ?>"
                                            data-role="<?php echo esc($st['st_role']); ?>"
                                            data-mobile="<?php echo esc($st['st_mobile']); ?>"
                                            data-email="<?php echo esc($st['st_email']); ?>">
                                            <i class="ri-edit-2-line"></i> Edit
                                        </button>
                                        <a href="<?php echo base_url().'staff/toggle/'.$st['st_id']; ?>" class="btn btn-sm btn-outline-secondary py-0 px-2">
                                            <?php echo ((int)$st['st_status'] === 1) ? 'Deactivate' : 'Activate'; ?>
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

<!-- Add/Edit Staff Modal -->
<div class="modal fade" id="staffModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="post" action="<?php echo base_url().'staff/save'; ?>" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="staffModalTitle">Add Staff Member</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body row g-3">
                <input type="hidden" name="st_id" id="st_id" value="0">
                <div class="col-md-6">
                    <label class="form-label">Full Name *</label>
                    <input type="text" name="st_name" id="st_name" class="form-control" required placeholder="e.g. Rahul Sharma">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Assigned Branch</label>
                    <select name="branch_id" id="st_branch_id" class="form-select">
                        <option value="0">-- Head Office / All --</option>
                        <?php foreach (($data['branches'] ?? []) as $br): ?>
                            <option value="<?php echo $br['b_id']; ?>"><?php echo esc($br['b_name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Staff Type</label>
                    <select name="st_type" id="st_type" class="form-select">
                        <option value="">-- Select Staff Type --</option>
                        <?php foreach (($data['staff_types'] ?? ['Receptionist', 'Branch Manager', 'Business Development Officer', 'Sales Executive', 'Relationship Manager', 'Coordinator', 'Support Staff', 'Other']) as $stype): ?>
                            <option value="<?php echo esc($stype); ?>"><?php echo esc($stype); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Role / Department</label>
                    <input type="text" name="st_role" id="st_role" class="form-control" placeholder="e.g. Sales Department">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Mobile Number</label>
                    <input type="text" name="st_mobile" id="st_mobile" class="form-control" placeholder="10-digit WhatsApp number">
                </div>
                <div class="col-md-7">
                    <label class="form-label">Gmail / Email ID (Login &amp; Calendar invites)</label>
                    <input type="email" name="st_email" id="st_email" class="form-control" placeholder="staff@gmail.com">
                </div>
                <div class="col-md-5">
                    <label class="form-label">Staff Login Password</label>
                    <input type="text" name="st_password" id="st_password" class="form-control" placeholder="Default: 123456">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Save Staff</button>
            </div>
        </form>
    </div>
</div>

<script>
$(function () {
    $('#addStaffOpenBtn').on('click', function () {
        $('#staffModalTitle').text('Add Staff Member');
        $('#st_id').val('0');
        $('#st_name, #st_role, #st_mobile, #st_email').val('');
        $('#st_branch_id').val('0');
        $('#st_type').val('');
        $('#st_password').val('123456').attr('placeholder', 'Default: 123456');
    });
    $(document).on('click', '.edit-staff-btn', function () {
        var $b = $(this);
        $('#staffModalTitle').text('Edit Staff Member');
        $('#st_id').val($b.data('id'));
        $('#st_name').val($b.data('name'));
        $('#st_branch_id').val($b.data('branch') || '0');
        $('#st_type').val($b.data('type') || '');
        $('#st_role').val($b.data('role'));
        $('#st_mobile').val($b.data('mobile'));
        $('#st_email').val($b.data('email'));
        $('#st_password').val('').attr('placeholder', 'Leave blank to keep existing');
        bootstrap.Modal.getOrCreateInstance(document.getElementById('staffModal')).show();
    });
});
</script>
