<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo esc($data['title']); ?></title>
    <link rel="icon" href="<?php echo base_url().'assets/images/brand-logos/favicon.ico';?>" type="image/x-icon">
    <link href="<?php echo base_url().'assets/libs/bootstrap/css/bootstrap.min.css';?>" rel="stylesheet">
    <link href="<?php echo base_url().'assets/css/icons.css';?>" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #f8fafc 0%, #eff6ff 100%);
            min-height: 100vh;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        }
        .kiosk-card {
            max-width: 720px;
            margin: 24px auto;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            box-shadow: 0 12px 35px rgba(15, 23, 42, 0.08);
            overflow: hidden;
            background: #ffffff;
        }
        .kiosk-banner {
            background: linear-gradient(135deg, #0f4c81 0%, #1d4ed8 100%);
            color: #ffffff;
            padding: 22px 24px;
        }
        .kiosk-logo-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255,255,255,0.95);
            color: #0f172a;
            padding: 5px 12px;
            border-radius: 999px;
            font-weight: 700;
            font-size: 13px;
            margin-bottom: 10px;
        }
        .kiosk-logo-badge img { height: 20px; width: auto; }
    </style>
</head>
<body>
<?php
    $branch = $data['branch'] ?? null;
    $branchId = (int)($data['branch_id'] ?? 0);
    $branches = $data['branches'] ?? [];
    $staffList = $data['staff_list'] ?? [];
    $submitUrl = base_url().'branchvisitor'.($branchId > 0 ? '/'.$branchId : '');
?>
<div class="container px-3">
    <div class="kiosk-card">
        <div class="kiosk-banner">
            <div class="kiosk-logo-badge">
                <img src="<?php echo base_url().'assets/images/brand-logos/profile.png';?>" alt="Logo">
                <span><?php echo esc(($branch['company_name'] ?? '') ?: 'Drishya Solutions'); ?></span>
            </div>
            <h4 class="fw-bold mb-1"><?php echo esc($branch ? $branch['b_name'] : 'Visitor Check-In'); ?></h4>
            <div class="small opacity-90">
                <?php if ($branch && !empty($branch['b_city'])): ?>
                    <i class="ri-map-pin-line me-1"></i><?php echo esc($branch['b_city']); ?> &nbsp;&bull;&nbsp;
                <?php endif; ?>
                <span>Public QR Form &bull; No Login Required</span>
            </div>
        </div>

        <div class="p-4">
            <div id="branchAlert" class="alert d-none mb-3"></div>

            <div id="branchSuccess" class="text-center py-4 d-none">
                <div class="mb-3">
                    <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-success bg-opacity-10 text-success" style="width:68px;height:68px;font-size:34px;">
                        <i class="ri-checkbox-circle-fill"></i>
                    </span>
                </div>
                <h4 class="fw-bold mb-2">Visitor Entry Recorded!</h4>
                <p class="text-muted mb-4" id="branchWelcomeMsg">Thank you! Your visit details have been submitted.</p>
                <button type="button" class="btn btn-primary" id="branchResetBtn">
                    <i class="ri-user-add-line me-1"></i>Add Another Visitor
                </button>
            </div>

            <form id="branchCheckinForm" class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-medium">Name of Visitor <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" placeholder="Enter visitor full name" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-medium">Company Name</label>
                    <input type="text" name="companyname" class="form-control" placeholder="Visitor's company / organization">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-medium">Designation (in Company)</label>
                    <input type="text" name="designation" class="form-control" placeholder="e.g. Director, CEO, Manager">
                </div>
                <div class="col-4 col-md-2">
                    <label class="form-label fw-medium">ISD <span class="text-danger">*</span></label>
                    <select name="isdcode" class="form-select">
                        <?php if (is_array($data['country_list'])): foreach ($data['country_list'] as $c): ?>
                            <option value="<?php echo esc($c['country_code']); ?>" <?php echo $c['country_code'] == '91' ? 'selected' : ''; ?>>
                                +<?php echo esc($c['country_code']); ?>
                            </option>
                        <?php endforeach; endif; ?>
                    </select>
                </div>
                <div class="col-8 col-md-4">
                    <label class="form-label fw-medium">Phone Number <span class="text-danger">*</span></label>
                    <input type="tel" name="mobile" class="form-control" placeholder="10-digit mobile number" required>
                </div>

                <?php $hasBranchSelect = ($branchId === 0 && !empty($branches)); ?>
                <?php if ($hasBranchSelect): ?>
                    <div class="col-md-4">
                        <label class="form-label fw-medium">Branch Visiting</label>
                        <select name="branch_id" id="branchSelectInput" class="form-select">
                            <option value="0">-- Head Office / All Branches --</option>
                            <?php foreach ($branches as $br): ?>
                                <option value="<?php echo (int)$br['b_id']; ?>"><?php echo esc($br['b_name'].($br['b_city'] ? ' ('.$br['b_city'].')' : '')); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                <?php endif; ?>

                <div class="<?php echo $hasBranchSelect ? 'col-md-4' : 'col-md-6'; ?>">
                    <label class="form-label fw-medium">Whom to Meet</label>
                    <select name="staff_id" id="branchMeetStaffSelect" class="form-select">
                        <option value="0" data-branch="0">-- Select Staff --</option>
                        <?php foreach ($staffList as $s): ?>
                            <?php $typeText = ($s['st_type'] ?? '') ?: ($s['st_role'] ?? ''); ?>
                            <option value="<?php echo (int)$s['st_id']; ?>"
                                data-branch="<?php echo (int)($s['branch_id'] ?? 0); ?>">
                                <?php echo esc($s['st_name'].($typeText ? ' ('.$typeText.')' : '').(!empty($s['branch_name']) && $branchId === 0 ? ' - '.$s['branch_name'] : '')); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="<?php echo $hasBranchSelect ? 'col-md-4' : 'col-md-6'; ?>">
                    <label class="form-label fw-medium">Or Type Person Name</label>
                    <input type="text" name="meetperson" class="form-control" placeholder="Optional external/other person">
                </div>

                <div class="col-12">
                    <label class="form-label fw-medium">Purpose to Meet</label>
                    <input type="text" name="purpose" class="form-control" placeholder="e.g. Sales inquiry, Demo, Business meeting">
                </div>

                <div class="col-12 pt-2">
                    <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold" id="branchSubmitBtn">
                        <i class="ri-send-plane-line me-1"></i>Submit Visitor Details
                    </button>
                </div>
            </form>
        </div>

        <div class="border-top bg-light py-2 px-3 text-center small text-muted">
            Powered by <a href="https://www.drishyasolutions.com/" target="_blank" rel="noopener noreferrer" class="fw-semibold text-primary text-decoration-none">Drishya Solutions</a>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.1.min.js" crossorigin="anonymous"></script>
<script>
$(function () {
    var $branchSel = $('#branchSelectInput');
    var $staffSel = $('#branchMeetStaffSelect');
    var allStaff = $staffSel.find('option').slice(1).map(function () {
        var $o = $(this);
        return {
            value: $o.val(),
            text: $o.text(),
            branch: parseInt($o.attr('data-branch') || '0', 10)
        };
    }).get();

    function filterStaffOptions() {
        var bId = $branchSel.length ? parseInt($branchSel.val() || '0', 10) : 0;
        var cur = $staffSel.val();
        $staffSel.empty();
        var filtered = allStaff.filter(function (item) {
            return bId === 0 || item.branch === bId;
        });
        $staffSel.append($('<option>', {
            value: '0',
            text: (filtered.length === 0 && bId > 0) ? '-- No staff assigned to this branch --' : '-- Select Staff --'
        }));
        filtered.forEach(function (item) {
            var $opt = $('<option>', { value: item.value, text: item.text })
                .attr('data-branch', String(item.branch));
            if (item.value === cur) { $opt.prop('selected', true); }
            $staffSel.append($opt);
        });
    }

    $branchSel.on('change', filterStaffOptions);

    $('#branchCheckinForm').on('submit', function (e) {
        e.preventDefault();
        var $btn = $('#branchSubmitBtn').prop('disabled', true).text('Submitting...');
        $('#branchAlert').addClass('d-none');

        $.ajax({
            url: '<?php echo $submitUrl; ?>',
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'JSON'
        }).done(function (res) {
            if (res && res.result === 'success') {
                $('#branchCheckinForm').addClass('d-none');
                $('#branchWelcomeMsg').text(res.welcome_msg || 'Visitor entry saved.');
                $('#branchSuccess').removeClass('d-none');
            } else if (res && typeof res === 'object') {
                var errs = $.map(res, function (v) { return v; }).join('<br>');
                $('#branchAlert').removeClass('d-none alert-success').addClass('alert-danger').html(errs || 'Please check your entries.');
            }
        }).fail(function () {
            $('#branchAlert').removeClass('d-none alert-success').addClass('alert-danger').text('Network error. Please try again.');
        }).always(function () {
            $btn.prop('disabled', false).html('<i class="ri-send-plane-line me-1"></i>Submit Visitor Details');
        });
    });

    $('#branchResetBtn').on('click', function () {
        $('#branchCheckinForm')[0].reset();
        filterStaffOptions();
        $('#branchSuccess').addClass('d-none');
        $('#branchCheckinForm').removeClass('d-none');
    });
});
</script>
</body>
</html>
