<div class="main-content app-content">
    <div class="container-fluid">
        <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb gap-2">
            <div>
                <h4 class="mb-1 fw-bold">Branches Management</h4>
                <p class="text-muted fs-12 mb-0">Add office branches so staff can be assigned by branch when visitors or inquiries ask for a specific location.</p>
            </div>
            <div class="d-flex gap-2">
                <a href="<?php echo base_url().'visitorqr'; ?>" class="btn btn-outline-info btn-sm">
                    <i class="ri-qr-code-line me-1"></i>Visitor QR Hub
                </a>
                <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#branchModal" id="addBranchOpenBtn">
                    <i class="ri-building-4-line me-1"></i>Add Branch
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
                                <th>Branch Name</th>
                                <th>City</th>
                                <th>Company</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Address</th>
                                <th>Assigned Staff</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $i = 1; foreach (($data['branches'] ?? []) as $br): ?>
                                <tr>
                                    <td><?php echo $i++; ?></td>
                                    <td class="fw-semibold"><?php echo esc($br['b_name']); ?></td>
                                    <td><?php echo esc($br['b_city'] ?: '-'); ?></td>
                                    <td><?php echo esc($br['company_name'] ?: 'All Companies'); ?></td>
                                    <td><?php echo esc(($br['b_email'] ?? '') ?: '-'); ?></td>
                                    <td><?php echo esc($br['b_phone'] ?: '-'); ?></td>
                                    <td style="white-space:normal;min-width:180px;"><?php echo esc($br['b_address'] ?: '-'); ?></td>
                                    <td>
                                        <a href="<?php echo base_url().'staff?branch='.$br['b_id']; ?>" class="badge bg-info-transparent text-info text-decoration-none">
                                            <?php echo (int)($br['staff_count'] ?? 0); ?> Staff
                                        </a>
                                    </td>
                                    <td>
                                        <?php if ((int)$br['b_status'] === 1): ?>
                                            <span class="badge bg-success-transparent text-success">Active</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger-transparent text-danger">Inactive</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-nowrap">
                                        <button type="button" class="btn btn-sm btn-outline-info py-0 px-2 ds-open-branch-qr-btn"
                                            data-bid="<?php echo (int)$br['b_id']; ?>"
                                            data-bname="<?php echo esc($br['b_name']); ?>"
                                            data-bcity="<?php echo esc($br['b_city']); ?>">
                                            <i class="ri-qr-code-line"></i> Branch QR
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2 edit-branch-btn"
                                            data-id="<?php echo $br['b_id']; ?>"
                                            data-name="<?php echo esc($br['b_name']); ?>"
                                            data-cid="<?php echo (int)$br['c_id']; ?>"
                                            data-city="<?php echo esc($br['b_city']); ?>"
                                            data-email="<?php echo esc($br['b_email'] ?? ''); ?>"
                                            data-phone="<?php echo esc($br['b_phone']); ?>"
                                            data-address="<?php echo esc($br['b_address']); ?>">
                                            <i class="ri-edit-2-line"></i> Edit
                                        </button>
                                        <a href="<?php echo base_url().'branches/toggle/'.$br['b_id']; ?>" class="btn btn-sm btn-outline-secondary py-0 px-2">
                                            <?php echo ((int)$br['b_status'] === 1) ? 'Deactivate' : 'Activate'; ?>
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

<!-- Add/Edit Branch Modal -->
<div class="modal fade" id="branchModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="post" action="<?php echo base_url().'branches/save'; ?>" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="branchModalTitle">Add Branch</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body row g-3">
                <input type="hidden" name="b_id" id="b_id" value="0">
                <div class="col-md-7">
                    <label class="form-label">Branch Name <span class="text-danger">*</span></label>
                    <input type="text" name="b_name" id="b_name" class="form-control" required placeholder="e.g. Mumbai Andheri Branch">
                </div>
                <div class="col-md-5">
                    <label class="form-label">City</label>
                    <input type="text" name="b_city" id="b_city" class="form-control" placeholder="e.g. Mumbai">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Company (Optional)</label>
                    <select name="c_id" id="b_cid" class="form-select">
                        <option value="0">-- All Companies --</option>
                        <?php if (is_array($data['companies_list'] ?? null)): foreach ($data['companies_list'] as $cl): ?>
                            <option value="<?php echo $cl['c_id']; ?>"><?php echo esc($cl['c_name']); ?></option>
                        <?php endforeach; endif; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Branch Email</label>
                    <input type="email" name="b_email" id="b_email" class="form-control" placeholder="e.g. sales@lecon.in">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Branch Contact Phone</label>
                    <input type="text" name="b_phone" id="b_phone" class="form-control" placeholder="Phone number">
                </div>
                <div class="col-12">
                    <label class="form-label">Branch Address</label>
                    <textarea name="b_address" id="b_address" class="form-control" rows="2" placeholder="Full branch address..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Save Branch</button>
            </div>
        </form>
    </div>
</div>

<script>
$(function () {
    $('#addBranchOpenBtn').on('click', function () {
        $('#branchModalTitle').text('Add Branch');
        $('#b_id').val('0');
        $('#b_name, #b_city, #b_email, #b_phone, #b_address').val('');
        $('#b_cid').val('0');
    });
    $(document).on('click', '.edit-branch-btn', function () {
        var $b = $(this);
        $('#branchModalTitle').text('Edit Branch');
        $('#b_id').val($b.data('id'));
        $('#b_name').val($b.data('name'));
        $('#b_cid').val($b.data('cid') || '0');
        $('#b_city').val($b.data('city'));
        $('#b_email').val($b.data('email') || '');
        $('#b_phone').val($b.data('phone'));
        $('#b_address').val($b.data('address'));
        bootstrap.Modal.getOrCreateInstance(document.getElementById('branchModal')).show();
    });
});
</script>
