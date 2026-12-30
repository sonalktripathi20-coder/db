<div class="main-content app-content">
    <div class="container-fluid">
        <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
            <nav>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="<?php echo base_url().'staffdashboard';?>">Staff Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="<?php echo base_url().'staffviewvisitors/'.$data['e']['e_id'];?>"><?php echo esc($data['e']['e_name']);?></a></li>
                    <li class="breadcrumb-item active">Add Visitor</li>
                </ol>
            </nav>
        </div>

        <?php if (session()->getFlashdata('crm_error')): ?>
            <div class="alert alert-danger alert-dismissible fade show"><?php echo esc(session()->getFlashdata('crm_error')); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        <?php endif; ?>

        <div class="col-xl-12">
            <div class="card custom-card">
                <div class="card-header justify-content-between">
                    <div class="card-title">Add Exhibition Visitor - <?php echo esc($data['e']['e_name']);?></div>
                    <button type="button" class="btn btn-primary btn-sm" id="openCardScannerBtn">
                        <i class="ri-qr-scan-2-line me-1"></i>Scan Visiting Card
                    </button>
                </div>
                <div class="card-body">
                    <style>
                        .visitor-hform .select2-container { width: 100% !important; }
                        .visitor-hform .col-form-label { font-weight: 500; }
                    </style>
                    <form method="post" action="<?php echo base_url().'staffinsertvisitor/'.$data['e']['e_id']; ?>" class="form row g-3 mt-0 visitor-hform" id="add_visitorform">
                        <input type="hidden" id="e_id" value="<?php echo $data['e']['e_id'];?>">
                        <div class="col-lg-6">
                            <div class="row align-items-center">
                                <label class="col-sm-4 col-form-label">Name *</label>
                                <div class="col-sm-8">
                                    <input type="text" name="name" class="form-control" required placeholder="Enter Visitor Name">
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="row align-items-center">
                                <label class="col-sm-4 col-form-label">Company Name</label>
                                <div class="col-sm-8">
                                    <input type="text" name="companyname" class="form-control" placeholder="Enter Visitor Company Name">
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="row align-items-center">
                                <label class="col-sm-4 col-form-label">Business Category</label>
                                <div class="col-sm-8">
                                    <select id="category" class="js-example-basic-single form-select" name="bcid">
                                        <option value="" disabled selected>Select Business Category</option>
                                        <?php if(is_array($data['businesscategory_list'])): foreach ($data['businesscategory_list'] as $bc): ?>
                                            <option value="<?php echo $bc['bc_id']?>"><?php echo esc($bc['bc_name']);?></option>
                                        <?php endforeach; endif; ?>
                                        <option value="Others">Others</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="row align-items-center">
                                <label class="col-sm-4 col-form-label">Others</label>
                                <div class="col-sm-8">
                                    <input type="text" name="others" id="others" class="form-control" placeholder="Enter Other Category" readonly>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="row align-items-center">
                                <label class="col-sm-4 col-form-label">ISD CODE</label>
                                <div class="col-sm-8">
                                    <select id="isdcode" class="js-example-basic-single form-select" name="isdcode">
                                        <?php if(is_array($data['country_list'])): foreach ($data['country_list'] as $code): ?>
                                            <option value="<?php echo $code['country_code']?>" <?php if($code['country_code']=='91'):?> selected <?php endif;?>><?php echo $code['country_code'].' - '.$code['country_name']?></option>
                                        <?php endforeach; endif; ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="row align-items-center">
                                <label class="col-sm-4 col-form-label">Mobile Number *</label>
                                <div class="col-sm-8">
                                    <input type="number" name="mobile" id="mobile" class="form-control" required placeholder="Enter Visitor Mobile No.">
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="row align-items-center">
                                <label class="col-sm-4 col-form-label">Email Id.</label>
                                <div class="col-sm-8">
                                    <input type="email" name="email" class="form-control" placeholder="Enter Visitor Email Id.">
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="row align-items-center">
                                <label class="col-sm-4 col-form-label">Services Name</label>
                                <div class="col-sm-8">
                                    <select id="service" class="js-example-basic-multiple form-select" name="service[]" multiple="">
                                        <?php if(is_array($data['services_list'])): foreach ($data['services_list'] as $sl): ?>
                                            <option value="<?php echo $sl['s_id']?>"><?php echo esc($sl['s_name']);?></option>
                                        <?php endforeach; endif; ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="row align-items-center">
                                <label class="col-sm-4 col-form-label">Chapter Name</label>
                                <div class="col-sm-8">
                                    <input type="text" name="chaptername" class="form-control" placeholder="Enter Visitor Chapter Name">
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="row align-items-center">
                                <label class="col-sm-4 col-form-label">Branch Asked</label>
                                <div class="col-sm-8">
                                    <select name="branch_id" id="exBranchSelect" class="form-select">
                                        <option value="0">-- All / Any Branch --</option>
                                        <?php if(is_array($data['branches'] ?? null)): foreach($data['branches'] as $br): ?>
                                            <option value="<?php echo (int)$br['b_id']; ?>"><?php echo esc($br['b_name'].($br['b_city'] ? ' ('.$br['b_city'].')' : '')); ?></option>
                                        <?php endforeach; endif; ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="row align-items-center">
                                <label class="col-sm-4 col-form-label">Whom To Meet</label>
                                <div class="col-sm-8">
                                    <select id="exStaffSelect" class="form-select mb-1">
                                        <option value="0" data-branch="0" data-name="">-- Select Branch Staff --</option>
                                        <?php if(is_array($data['staff_list'] ?? null)): foreach($data['staff_list'] as $st): ?>
                                            <option value="<?php echo (int)$st['st_id']; ?>" data-branch="<?php echo (int)($st['branch_id'] ?? 0); ?>" data-name="<?php echo esc($st['st_name']); ?>"><?php echo esc($st['st_name'].($st['st_role'] ? ' ('.$st['st_role'].')' : '').(!empty($st['branch_name']) ? ' - '.$st['branch_name'] : '')); ?></option>
                                        <?php endforeach; endif; ?>
                                    </select>
                                    <input type="text" name="meetperson" id="exMeetPerson" class="form-control" placeholder="Or type person name">
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="row align-items-center">
                                <label class="col-lg-2 col-sm-4 col-form-label">Requirement</label>
                                <div class="col-lg-10 col-sm-8">
                                    <input type="text" name="requirement" class="form-control" placeholder="Enter Visitor Requirement">
                                </div>
                            </div>
                        </div>
                        <div class="col-12 pt-2">
                            <button type="submit" class="btn btn-success-light btn-wave">Save Visitor</button>
                            <a href="<?php echo base_url().'staffviewvisitors/'.$data['e']['e_id'];?>" class="btn btn-danger-light btn-wave">Back</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
$(document).on('change','#category',function(){
    if($("#category").val()=='Others'){ $('#others').prop('readonly', false); }
    else { $('#others').prop('readonly', true).val(''); }
});
document.addEventListener('DOMContentLoaded', function () {
    var branchSel = document.getElementById('exBranchSelect');
    var staffSel = document.getElementById('exStaffSelect');
    var meetInput = document.getElementById('exMeetPerson');
    if (!branchSel || !staffSel) return;
    var allOpts = Array.prototype.slice.call(staffSel.options).slice(1).map(function (o) {
        return { value: o.value, text: o.text, branch: parseInt(o.getAttribute('data-branch') || '0', 10), name: o.getAttribute('data-name') || '' };
    });
    branchSel.addEventListener('change', function () {
        var bId = parseInt(branchSel.value || '0', 10);
        var cur = staffSel.value;
        staffSel.innerHTML = '';
        var defOpt = document.createElement('option');
        defOpt.value = '0';
        var matched = allOpts.filter(function (item) {
            return bId === 0 || item.branch === bId;
        });
        defOpt.text = (bId > 0 && matched.length === 0) ? '-- No staff assigned to this branch --' : '-- Select Branch Staff --';
        staffSel.appendChild(defOpt);
        matched.forEach(function (item) {
            var opt = document.createElement('option');
            opt.value = item.value;
            opt.text = item.text;
            opt.setAttribute('data-branch', String(item.branch));
            opt.setAttribute('data-name', item.name);
            if (item.value === cur) opt.selected = true;
            staffSel.appendChild(opt);
        });
    });
    staffSel.addEventListener('change', function () {
        var opt = staffSel.options[staffSel.selectedIndex];
        var sName = opt ? (opt.getAttribute('data-name') || '') : '';
        if (meetInput && sName) meetInput.value = sName;
    });
});
</script>
