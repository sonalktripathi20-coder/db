<div class="main-content app-content">
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb gap-2">
            <div>
                <h4 class="mb-1 fw-bold">Edit Exhibition</h4>
                <nav>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="<?php echo base_url();?>">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?php echo base_url().'exhibition';?>">Exhibitions</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Edit Exhibition</li>
                    </ol>
                </nav>
            </div>
            <div class="d-flex gap-2">
                <a href="<?php echo base_url().'exhibitionstaff?eid='.$data['e']['e_id']; ?>" class="btn btn-outline-primary btn-sm">
                    <i class="ri-user-star-line me-1"></i>Track Attendance &amp; Duty Status
                </a>
                <a href="<?php echo base_url().'exhibition';?>" class="btn btn-outline-secondary btn-sm">
                    <i class="ri-arrow-left-line me-1"></i>Back
                </a>
            </div>
        </div>

        <style>
            .ds-ex-section {
                background: #f8fafc;
                border: 1px solid #e2e8f0;
                border-radius: 10px;
                padding: 18px;
            }
            .ds-ex-section-staff {
                background: #f8fbff;
                border: 1px solid #dbeafe;
                border-radius: 10px;
                padding: 18px;
            }
            .ds-ex-sec-title {
                display: flex;
                align-items: center;
                gap: 8px;
                font-size: 14px;
                font-weight: 700;
                color: #1e293b;
                margin-bottom: 14px;
                padding-bottom: 8px;
                border-bottom: 1px dashed #cbd5e1;
            }
            .ds-ex-sec-ico {
                width: 26px;
                height: 26px;
                border-radius: 7px;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                font-size: 14px;
            }
            .ds-ex-form .form-label {
                font-size: 12.5px;
                font-weight: 600;
                color: #334155;
                margin-bottom: 5px;
            }
            .ds-ex-form .select2-container { width: 100% !important; }
            .ds-ex-form .select2-selection--single,
            .ds-ex-form .select2-selection--multiple {
                min-height: 38px !important;
                border: 1px solid #dce1e7 !important;
                border-radius: 6px !important;
                background: #fff !important;
            }
            .ds-ex-form .select2-selection--single .select2-selection__rendered {
                line-height: 36px !important;
            }
        </style>

        <div class="col-xl-12">
            <div class="card custom-card">
                <div class="card-body p-4">
                    <?php
                        $attributes = array('class' => 'form row g-4 mt-0 ds-ex-form', 'id' => 'update_exhibitionform');
                        echo form_open('', $attributes);
                    ?>
                        <input type="hidden" id="e_id" value="<?php echo $data['e']['e_id']?>">

                        <!-- 1. Event & Company Details -->
                        <div class="col-12">
                            <div class="ds-ex-section">
                                <div class="ds-ex-sec-title">
                                    <span class="ds-ex-sec-ico bg-primary-transparent text-primary"><i class="ri-calendar-event-fill"></i></span>
                                    <span>Event &amp; Company Details</span>
                                </div>
                                <div class="row g-3">
                                    <div class="col-lg-6">
                                        <label class="form-label">Exhibition Name <span class="text-danger">*</span></label>
                                        <input type="text" name="ename" class="form-control" placeholder="Enter Exhibition Name" value="<?php echo esc($data['e']['e_name']);?>">
                                    </div>
                                    <div class="col-lg-3 col-md-6">
                                        <label class="form-label">Company <span class="text-danger">*</span></label>
                                        <select class="form-select" name="cid">
                                            <?php if(is_array($data['companies_list'])): foreach ($data['companies_list'] as $cl): ?>
                                                <option value="<?php echo $cl['c_id']?>" <?php if($cl['c_id']==$data['e']['c_id']): ?>selected<?php endif;?>><?php echo esc($cl['c_name'])?></option>
                                            <?php endforeach; endif; ?>
                                        </select>
                                    </div>
                                    <div class="col-lg-3 col-md-6">
                                        <label class="form-label">Status</label>
                                        <select class="form-select" name="estatus">
                                            <option value="1" <?php if ($data['e']['e_status']=='1'): ?>selected<?php endif ?>>Active</option>
                                            <option value="0" <?php if ($data['e']['e_status']=='0'): ?>selected<?php endif ?>>Inactive</option>
                                        </select>
                                    </div>

                                    <div class="col-lg-6">
                                        <label class="form-label">Venue / Location</label>
                                        <input type="text" name="elocations" class="form-control" placeholder="Enter Exhibition Location" value="<?php echo esc($data['e']['e_location']);?>">
                                    </div>
                                    <div class="col-lg-3 col-md-6">
                                        <label class="form-label">Starting Date <span class="text-danger">*</span></label>
                                        <input type="date" name="sdate" class="form-control" value="<?php echo $data['e']['e_sdate'];?>">
                                    </div>
                                    <div class="col-lg-3 col-md-6">
                                        <label class="form-label">Ending Date <span class="text-danger">*</span></label>
                                        <input type="date" name="edate" class="form-control" value="<?php echo $data['e']['e_edate'];?>">
                                    </div>

                                    <div class="col-12">
                                        <label class="form-label">Exhibition Narration / Overview</label>
                                        <input type="text" name="enarration" class="form-control" placeholder="Enter Exhibition Narration" value="<?php echo esc($data['e']['e_narration']);?>">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- 2. WhatsApp & Follow-Up Templates -->
                        <div class="col-12">
                            <div class="ds-ex-section">
                                <div class="ds-ex-sec-title">
                                    <span class="ds-ex-sec-ico bg-success-transparent text-success"><i class="ri-whatsapp-fill"></i></span>
                                    <span>Visitor Greeting &amp; Message Templates</span>
                                </div>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Welcome Greeting (Msg 1 &bull; Used for Instant WhatsApp)</label>
                                        <input type="text" name="emsg1" class="form-control" placeholder="Enter Exhibition Message 1" value="<?php echo esc($data['e']['e_msg1']);?>">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Follow-Up Message (Msg 2)</label>
                                        <input type="text" name="emsg2" class="form-control" placeholder="Enter Exhibition Message 2" value="<?php echo esc($data['e']['e_msg2']);?>">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Product / Proposal Message (Msg 3)</label>
                                        <input type="text" name="emsg3" class="form-control" placeholder="Enter Exhibition Message 3" value="<?php echo esc($data['e']['e_msg3']);?>">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Thank You / Closing Message (Msg 4)</label>
                                        <input type="text" name="emsg4" class="form-control" placeholder="Enter Exhibition Message 4" value="<?php echo esc($data['e']['e_msg4']);?>">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- 3. Assign Staff to Exhibition -->
                        <?php
                            $assignedIds = $data['assigned_staff_ids'] ?? [];
                            $meta = $data['assigned_meta'] ?? [];
                            $curRole = $meta['es_role'] ?? 'Card Scanner & Lead Capture';
                            $curShift = $meta['es_shift'] ?? 'Full Day';
                            $curNotes = $meta['es_notes'] ?? '';
                        ?>
                        <div class="col-12">
                            <div class="ds-ex-section-staff">
                                <div class="ds-ex-sec-title">
                                    <span class="ds-ex-sec-ico bg-warning-transparent text-warning"><i class="ri-user-star-fill"></i></span>
                                    <span>Assign Booth Staff</span>
                                    <span class="ms-auto text-muted fw-normal fs-11">Selected staff see this event under Exhibition Duty</span>
                                </div>
                                <div class="row g-3 align-items-end">
                                    <div class="col-lg-5 col-md-12">
                                        <label class="form-label">Select Staff Members</label>
                                        <?php $stList = is_array($data['staff_list'] ?? null) ? $data['staff_list'] : []; ?>
                                        <div class="dropdown ds-staff-picker w-100">
                                            <button type="button" class="form-select text-start d-flex align-items-center justify-content-between" id="dsStaffPickerBtn" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false">
                                                <span id="dsStaffPickerLabel" class="text-truncate text-muted">Click to choose staff members...</span>
                                            </button>
                                            <div class="dropdown-menu w-100 p-2 shadow-sm border" aria-labelledby="dsStaffPickerBtn" style="max-height:260px;overflow-y:auto;">
                                                <?php if (count($stList)): ?>
                                                    <input type="text" class="form-control form-control-sm mb-2 ds-staff-search" placeholder="Search staff by name...">
                                                    <div class="ds-staff-options d-flex flex-column gap-1">
                                                        <?php foreach ($stList as $st): ?>
                                                            <?php $checked = in_array((int)$st['st_id'], $assignedIds, true); ?>
                                                            <label class="dropdown-item rounded d-flex align-items-center gap-2 py-1 px-2 mb-0" style="cursor:pointer;">
                                                                <input class="form-check-input mt-0 ds-staff-chk" type="checkbox" name="staff_ids[]" value="<?php echo $st['st_id']; ?>" data-label="<?php echo esc($st['st_name']); ?>" <?php echo $checked ? 'checked' : ''; ?>>
                                                                <span class="flex-grow-1"><?php echo esc($st['st_name']); ?></span>
                                                                <?php if (!empty($st['st_role'])): ?><span class="badge bg-light text-dark border fs-10"><?php echo esc($st['st_role']); ?></span><?php endif; ?>
                                                            </label>
                                                        <?php endforeach; ?>
                                                    </div>
                                                    <div class="border-top mt-2 pt-2 d-flex justify-content-between align-items-center">
                                                        <button type="button" class="btn btn-link btn-sm p-0 text-danger ds-staff-clear">Clear all</button>
                                                        <a href="<?php echo base_url().'staff'; ?>" class="fs-11 text-primary">Manage Staff</a>
                                                    </div>
                                                <?php else: ?>
                                                    <div class="text-center py-2 fs-12 text-muted">
                                                        No staff added yet. <a href="<?php echo base_url().'staff'; ?>" class="text-primary fw-semibold">Add Staff Member</a>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4">
                                        <label class="form-label">Booth Role / Duty</label>
                                        <select name="es_role" class="form-select">
                                            <option value="Booth Lead" <?php echo ($curRole === 'Booth Lead') ? 'selected' : ''; ?>>Booth Lead</option>
                                            <option value="Card Scanner &amp; Lead Capture" <?php echo ($curRole === 'Card Scanner & Lead Capture') ? 'selected' : ''; ?>>Card Scanner &amp; Lead Capture</option>
                                            <option value="Product Demo" <?php echo ($curRole === 'Product Demo') ? 'selected' : ''; ?>>Product Demo</option>
                                            <option value="Client Hospitality" <?php echo ($curRole === 'Client Hospitality') ? 'selected' : ''; ?>>Client Hospitality</option>
                                        </select>
                                    </div>
                                    <div class="col-lg-2 col-md-4">
                                        <label class="form-label">Shift</label>
                                        <select name="es_shift" class="form-select">
                                            <option value="Full Day" <?php echo ($curShift === 'Full Day') ? 'selected' : ''; ?>>Full Day</option>
                                            <option value="Morning Shift" <?php echo ($curShift === 'Morning Shift') ? 'selected' : ''; ?>>Morning Shift</option>
                                            <option value="Afternoon Shift" <?php echo ($curShift === 'Afternoon Shift') ? 'selected' : ''; ?>>Afternoon Shift</option>
                                        </select>
                                    </div>
                                    <div class="col-lg-2 col-md-4">
                                        <label class="form-label">Duty Notes</label>
                                        <input type="text" name="es_notes" class="form-control" value="<?php echo esc($curNotes); ?>" placeholder="Stall # / notes">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="col-12 pt-2 d-flex justify-content-end gap-2 border-top">
                            <a href="<?php echo base_url().'exhibition'?>" class="btn btn-outline-secondary px-4">Cancel</a>
                            <button type="submit" class="btn btn-primary px-4 fw-semibold" id="update_exhibition">
                                <i class="ri-save-3-line me-1"></i>Update Exhibition
                            </button>
                        </div>
                    <?php echo form_close();?>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
$(function () {
    function syncStaffLabel() {
        var names = [];
        $('.ds-staff-chk:checked').each(function () { names.push($(this).data('label')); });
        var $lbl = $('#dsStaffPickerLabel');
        if (!names.length) {
            $lbl.addClass('text-muted').removeClass('text-dark fw-semibold').text('Click to choose staff members...');
        } else {
            $lbl.removeClass('text-muted').addClass('text-dark fw-semibold').text(names.join(', ') + ' (' + names.length + ' selected)');
        }
    }
    $(document).on('change', '.ds-staff-chk', syncStaffLabel);
    $(document).on('click', '.ds-staff-clear', function () {
        $('.ds-staff-chk').prop('checked', false);
        syncStaffLabel();
    });
    $(document).on('input', '.ds-staff-search', function () {
        var q = $.trim($(this).val()).toLowerCase();
        $('.ds-staff-options label').each(function () {
            $(this).toggle($(this).text().toLowerCase().indexOf(q) !== -1);
        });
    });
    syncStaffLabel();
});
</script>
