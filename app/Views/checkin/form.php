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
            max-width: 680px;
            margin: 24px auto;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            box-shadow: 0 12px 35px rgba(15, 23, 42, 0.08);
            overflow: hidden;
            background: #ffffff;
        }
        .kiosk-banner {
            background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 100%);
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
<div class="container px-3">
    <div class="kiosk-card">
        <div class="kiosk-banner">
            <div class="kiosk-logo-badge">
                <img src="<?php echo base_url().'assets/images/brand-logos/profile.png';?>" alt="Logo">
                <span><?php echo esc($data['e']['c_name'] ?: 'Drishya Solutions'); ?></span>
            </div>
            <h4 class="fw-bold mb-1"><?php echo esc($data['e']['e_name']); ?></h4>
            <div class="small opacity-90">
                <?php if (!empty($data['e']['e_location'])): ?>
                    <i class="ri-map-pin-line me-1"></i><?php echo esc($data['e']['e_location']); ?> &nbsp;&bull;&nbsp;
                <?php endif; ?>
                <span>Visitor Self Check-In</span>
            </div>
        </div>

        <div class="p-4">
            <div id="kioskAlert" class="alert d-none mb-3"></div>

            <div id="kioskSuccess" class="text-center py-4 d-none">
                <div class="mb-3">
                    <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-success bg-opacity-10 text-success" style="width:68px;height:68px;font-size:34px;">
                        <i class="ri-checkbox-circle-fill"></i>
                    </span>
                </div>
                <h4 class="fw-bold mb-2">Thank You for Visiting!</h4>
                <p class="text-muted mb-4" id="kioskWelcomeMsg">Your details have been submitted successfully.</p>
                <button type="button" class="btn btn-primary" id="kioskResetBtn">
                    <i class="ri-user-add-line me-1"></i>Register Another Visitor
                </button>
            </div>

            <form id="kioskCheckinForm" class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-medium">Full Name *</label>
                    <input type="text" name="name" class="form-control" placeholder="Enter your name" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-medium">Company Name *</label>
                    <input type="text" name="companyname" class="form-control" placeholder="Enter your company" required>
                </div>
                <div class="col-4 col-md-3">
                    <label class="form-label fw-medium">ISD Code *</label>
                    <select name="isdcode" class="form-select">
                        <?php if (is_array($data['country_list'])): foreach ($data['country_list'] as $c): ?>
                            <option value="<?php echo esc($c['country_code']); ?>" <?php echo $c['country_code'] == '91' ? 'selected' : ''; ?>>
                                +<?php echo esc($c['country_code'].' '.$c['country_name']); ?>
                            </option>
                        <?php endforeach; endif; ?>
                    </select>
                </div>
                <div class="col-8 col-md-5">
                    <label class="form-label fw-medium">Mobile Number *</label>
                    <input type="tel" name="mobile" class="form-control" placeholder="10-digit mobile number" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-medium">Email ID</label>
                    <input type="email" name="email" class="form-control" placeholder="name@company.com">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-medium">Business Category</label>
                    <select name="bcid" id="kioskCategory" class="form-select">
                        <option value="">Select Category</option>
                        <?php if (is_array($data['businesscategory_list'])): foreach ($data['businesscategory_list'] as $bc): ?>
                            <option value="<?php echo esc($bc['bc_id']); ?>"><?php echo esc($bc['bc_name']); ?></option>
                        <?php endforeach; endif; ?>
                        <option value="Others">Others</option>
                    </select>
                </div>
                <div class="col-md-6 d-none" id="kioskOthersWrap">
                    <label class="form-label fw-medium">Specify Category *</label>
                    <input type="text" name="others" id="kioskOthers" class="form-control" placeholder="Enter category">
                </div>
                <div class="col-12">
                    <label class="form-label fw-medium">Requirement / Notes</label>
                    <input type="text" name="requirement" class="form-control" placeholder="How can we help you?">
                </div>
                <div class="col-12 pt-2">
                    <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold" id="kioskSubmitBtn">
                        <i class="ri-send-plane-line me-1"></i>Submit Check-In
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
    $('#kioskCategory').on('change', function () {
        var isOther = $(this).val() === 'Others';
        $('#kioskOthersWrap').toggleClass('d-none', !isOther);
        $('#kioskOthers').prop('required', isOther);
    });

    $('#kioskCheckinForm').on('submit', function (e) {
        e.preventDefault();
        var $btn = $('#kioskSubmitBtn').prop('disabled', true).text('Submitting...');
        $('#kioskAlert').addClass('d-none');

        $.ajax({
            url: '<?php echo base_url().'checkin/'.$data['e']['e_id']; ?>',
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'JSON'
        }).done(function (res) {
            if (res && res.result === 'success') {
                $('#kioskCheckinForm').addClass('d-none');
                $('#kioskWelcomeMsg').text(res.welcome_msg || 'Thank you for visiting!');
                $('#kioskSuccess').removeClass('d-none');
            } else if (res && typeof res === 'object') {
                var errs = $.map(res, function (v) { return v; }).join('<br>');
                $('#kioskAlert').removeClass('d-none alert-success').addClass('alert-danger').html(errs || 'Please check your entries.');
            }
        }).fail(function () {
            $('#kioskAlert').removeClass('d-none alert-success').addClass('alert-danger').text('Network error. Please try again.');
        }).always(function () {
            $btn.prop('disabled', false).html('<i class="ri-send-plane-line me-1"></i>Submit Check-In');
        });
    });

    $('#kioskResetBtn').on('click', function () {
        $('#kioskCheckinForm')[0].reset();
        $('#kioskOthersWrap').addClass('d-none');
        $('#kioskSuccess').addClass('d-none');
        $('#kioskCheckinForm').removeClass('d-none');
    });
});
</script>
</body>
</html>
