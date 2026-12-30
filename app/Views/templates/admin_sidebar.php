<!-- Start::app-sidebar -->
<aside class="app-sidebar sticky" id="sidebar">
    <style>
        .ds-nav-ico {
            width: 28px;
            height: 28px;
            min-width: 28px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            margin-inline-end: 10px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .side-menu__item:hover .ds-nav-ico,
        .side-menu__item.active .ds-nav-ico {
            transform: scale(1.06);
            box-shadow: 0 3px 8px rgba(15, 23, 42, 0.12);
        }
        [data-toggled="icon-overlay-close"] .ds-nav-ico,
        [data-vertical-style="icontext"][data-toggled="icon-text-close"] .ds-nav-ico {
            margin-inline-end: 0;
        }
        .ds-ico-blue   { background: linear-gradient(135deg, #eff6ff, #dbeafe); color: #2563eb; }
        .ds-ico-emerald{ background: linear-gradient(135deg, #ecfdf5, #d1fae5); color: #059669; }
        .ds-ico-indigo { background: linear-gradient(135deg, #eef2ff, #e0e7ff); color: #4f46e5; }
        .ds-ico-amber  { background: linear-gradient(135deg, #fffbeb, #fef3c7); color: #d97706; }
        .ds-ico-orange { background: linear-gradient(135deg, #fff7ed, #ffedd5); color: #ea580c; }
        .ds-ico-cyan   { background: linear-gradient(135deg, #ecfeff, #cffafe); color: #0891b2; }
        .ds-ico-rose   { background: linear-gradient(135deg, #fff1f2, #ffe4e6); color: #e11d48; }
        .ds-ico-purple { background: linear-gradient(135deg, #f5f3ff, #ede9fe); color: #7c3aed; }
    </style>

    <!-- Start::main-sidebar-header -->
    <div class="main-sidebar-header">
        <a href="<?php echo base_url();?>" class="header-logo">
            <img src="<?php echo base_url().'assets/images/brand-logos/desktop-logo.png'?>" alt="logo" class="desktop-logo">
            <img src="<?php echo base_url().'assets/images/brand-logos/toggle-logo.png'?>" alt="logo" class="toggle-logo">
            <img src="<?php echo base_url().'assets/images/brand-logos/desktop-white.png'?>" alt="logo" class="desktop-white">
            <img src="<?php echo base_url().'assets/images/brand-logos/toggle-white.png'?>" alt="logo" class="toggle-white">
        </a>
    </div>
    <!-- End::main-sidebar-header -->

    <!-- Start::main-sidebar -->
    <div class="main-sidebar" id="sidebar-scroll">

        <!-- Start::nav -->
        <nav class="main-menu-container nav nav-pills flex-column sub-open">
            <div class="slide-left" id="slide-left">
                <svg xmlns="http://www.w3.org/2000/svg" fill="#7b8191" width="24" height="24" viewBox="0 0 24 24"> <path d="M13.293 6.293 7.586 12l5.707 5.707 1.414-1.414L10.414 12l4.293-4.293z"></path> </svg>
            </div>
            <ul class="main-menu">
                <li class="slide">
                    <a href="<?php echo base_url();?>" class="side-menu__item">
                        <span class="ds-nav-ico ds-ico-blue"><i class="ri-dashboard-3-fill"></i></span>
                        <span class="side-menu__label">Home</span>
                    </a>
                </li>

                <li class="slide has-sub">
                    <a class="side-menu__item">
                        <span class="ds-nav-ico ds-ico-emerald"><i class="ri-bar-chart-grouped-fill"></i></span>
                        <span class="side-menu__label">Report</span>
                        <i class="fe fe-chevron-right side-menu__angle"></i>
                    </a>
                    <ul class="slide-menu child1">
                        <?php 
                            $fdate = date('Y-m-01');
                            $ldate = date('Y-m-t');
                        ?>
                        <li class="slide">
                            <a href="<?php echo base_url().'exhibitionsreport'?>" class="side-menu__item">Exhibitions</a>
                        </li>
                        <li class="slide">
                            <a href="<?php echo base_url().'visitor'?>" class="side-menu__item">Exhibition Visitors</a>
                        </li>
                        <li class="slide">
                            <a href="<?php echo base_url().'officevisits'?>" class="side-menu__item">Office Visitors</a>
                        </li>
                        <li class="slide">
                            <a href="<?php echo base_url().'inquiryreport/'.$fdate.'/'.$ldate.'/all'?>" class="side-menu__item">Inquiry Report</a>
                        </li>
                        <li class="slide">
                            <a href="<?php echo base_url().'followups'?>" class="side-menu__item">Follow-Ups &amp; Reminders</a>
                        </li>
                    </ul>
                </li>

                <li class="slide">
                    <a href="<?php echo base_url().'appointments'?>" class="side-menu__item"> 
                        <span class="ds-nav-ico ds-ico-indigo"><i class="ri-calendar-check-fill"></i></span>
                        <span class="side-menu__label">Staff Appointments</span>
                    </a>
                </li>

                <li class="slide">
                    <a href="<?php echo base_url().'tasks'?>" class="side-menu__item"> 
                        <span class="ds-nav-ico ds-ico-orange"><i class="ri-task-fill"></i></span>
                        <span class="side-menu__label">Staff Tasks</span>
                    </a>
                </li>

                <li class="slide">
                    <a href="<?php echo base_url().'visitorqr'?>" class="side-menu__item"> 
                        <span class="ds-nav-ico ds-ico-emerald"><i class="ri-qr-code-line"></i></span>
                        <span class="side-menu__label">Visitor QR</span>
                    </a>
                </li>

                <li class="slide">
                    <a href="<?php echo base_url().'staff'?>" class="side-menu__item"> 
                        <span class="ds-nav-ico ds-ico-cyan"><i class="ri-team-fill"></i></span>
                        <span class="side-menu__label">Staff Directory</span>
                    </a>
                </li>

                <li class="slide">
                    <a href="<?php echo base_url().'inquiry'?>" class="side-menu__item"> 
                        <span class="ds-nav-ico ds-ico-rose"><i class="ri-question-answer-fill"></i></span>
                        <span class="side-menu__label">Inquiry</span>
                    </a>
                </li>

                <li class="slide has-sub">
                    <a class="side-menu__item">
                        <span class="ds-nav-ico ds-ico-purple"><i class="ri-settings-4-fill"></i></span>
                        <span class="side-menu__label">Management</span>
                        <i class="fe fe-chevron-right side-menu__angle"></i>
                    </a>
                    <ul class="slide-menu child1">
                        <li class="slide">
                            <a href="<?php echo base_url().'companies'?>" class="side-menu__item">Companies</a>
                        </li>
                        <li class="slide">
                            <a href="<?php echo base_url().'services'?>" class="side-menu__item">Services</a>
                        </li>
                        <li class="slide">
                            <a href="<?php echo base_url().'branches'?>" class="side-menu__item">Branches</a>
                        </li>
                        <li class="slide">
                            <a href="<?php echo base_url().'exhibition'?>" class="side-menu__item">Exhibition</a>
                        </li>
                        <li class="slide">
                            <a href="<?php echo base_url().'guests'?>" class="side-menu__item">Guest Logins</a>
                        </li>
                        <li class="slide">
                            <a href="<?php echo base_url().'businesscategory'?>" class="side-menu__item">Business Category</a>
                        </li>
                        <li class="slide">
                            <a href="<?php echo base_url().'inquirysource'?>" class="side-menu__item">Inquiry Source</a>
                        </li>
                        <li class="slide">
                            <a href="<?php echo base_url().'inquiryjourney'?>" class="side-menu__item">Inquiry Journey</a>
                        </li>
                    </ul>
                </li>
            </ul>
            <div class="slide-right" id="slide-right"><svg xmlns="http://www.w3.org/2000/svg" fill="#7b8191" width="24" height="24" viewBox="0 0 24 24"> <path d="M10.707 17.707 16.414 12l-5.707-5.707-1.414 1.414L13.586 12l-4.293 4.293z"></path> </svg></div>
        </nav>
        <!-- End::nav -->

    </div>
    <!-- End::main-sidebar -->

</aside>
<!-- End::app-sidebar -->
