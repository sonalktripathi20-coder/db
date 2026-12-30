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
        .ds-ico-blue   { background: linear-gradient(135deg, #eff6ff, #dbeafe); color: #2563eb; }
        .ds-ico-emerald{ background: linear-gradient(135deg, #ecfdf5, #d1fae5); color: #059669; }
        .ds-ico-indigo { background: linear-gradient(135deg, #eef2ff, #e0e7ff); color: #4f46e5; }
        .ds-ico-amber  { background: linear-gradient(135deg, #fffbeb, #fef3c7); color: #d97706; }
        .ds-ico-orange { background: linear-gradient(135deg, #fff7ed, #ffedd5); color: #ea580c; }
        .ds-ico-rose   { background: linear-gradient(135deg, #fff1f2, #ffe4e6); color: #e11d48; }
    </style>
    <div class="main-sidebar-header">
        <a href="<?php echo base_url().'staffdashboard';?>" class="header-logo">
            <img src="<?php echo base_url().'assets/images/brand-logos/desktop-logo.png'?>" alt="logo" class="desktop-logo">
            <img src="<?php echo base_url().'assets/images/brand-logos/toggle-logo.png'?>" alt="logo" class="toggle-logo">
            <img src="<?php echo base_url().'assets/images/brand-logos/desktop-white.png'?>" alt="logo" class="desktop-white">
            <img src="<?php echo base_url().'assets/images/brand-logos/toggle-white.png'?>" alt="logo" class="toggle-white">
        </a>
    </div>

    <div class="main-sidebar" id="sidebar-scroll">
        <nav class="main-menu-container nav nav-pills flex-column sub-open">
            <ul class="main-menu">
                <li class="slide">
                    <a href="<?php echo base_url().'staffdashboard';?>" class="side-menu__item">
                        <span class="ds-nav-ico ds-ico-blue"><i class="ri-home-5-fill"></i></span>
                        <span class="side-menu__label">Staff Dashboard</span>
                    </a>
                </li>
                <li class="slide">
                    <a href="<?php echo base_url().'staffvisitors';?>" class="side-menu__item">
                        <span class="ds-nav-ico ds-ico-emerald"><i class="ri-user-add-fill"></i></span>
                        <span class="side-menu__label">Office Visitors</span>
                    </a>
                </li>
                <li class="slide">
                    <a href="<?php echo base_url().'staffexhibitions';?>" class="side-menu__item">
                        <span class="ds-nav-ico ds-ico-amber"><i class="ri-user-star-fill"></i></span>
                        <span class="side-menu__label">Exhibition Duty</span>
                    </a>
                </li>
                <li class="slide">
                    <a href="<?php echo base_url().'staffappointments';?>" class="side-menu__item">
                        <span class="ds-nav-ico ds-ico-indigo"><i class="ri-calendar-check-fill"></i></span>
                        <span class="side-menu__label">My Appointments</span>
                    </a>
                </li>
                <li class="slide">
                    <a href="<?php echo base_url().'stafftasks';?>" class="side-menu__item">
                        <span class="ds-nav-ico ds-ico-orange"><i class="ri-task-fill"></i></span>
                        <span class="side-menu__label">My Tasks</span>
                    </a>
                </li>
                <li class="slide">
                    <a href="<?php echo base_url().'stafffollowups';?>" class="side-menu__item">
                        <span class="ds-nav-ico ds-ico-rose"><i class="ri-notification-3-fill"></i></span>
                        <span class="side-menu__label">My Follow-Ups</span>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</aside>
<!-- End::app-sidebar -->
