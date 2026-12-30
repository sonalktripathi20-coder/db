<div class="main-content app-content">
    <div class="container-fluid">
        <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb gap-2">
            <div>
                <h4 class="mb-1 fw-bold">Follow-Ups, Reminders &amp; Pipeline Report</h4>
                <p class="text-muted fs-12 mb-0">Track where every inquiry reached, pending staff meetings, overdue tasks, and send 1-click reminders.</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="<?php echo base_url().'appointments'; ?>" class="btn btn-primary btn-sm"><i class="ri-calendar-check-line me-1"></i>Schedule Meeting</a>
                <a href="<?php echo base_url().'tasks'; ?>" class="btn btn-outline-primary btn-sm"><i class="ri-task-line me-1"></i>Manage Tasks</a>
                <a href="<?php echo base_url().'officevisits'; ?>" class="btn btn-outline-secondary btn-sm"><i class="ri-building-2-line me-1"></i>Office Visitors</a>
            </div>
        </div>

        <!-- 1. Inquiry Pipeline & Follow-Up Reminders -->
        <div class="card custom-card mb-4">
            <div class="card-header justify-content-between">
                <div class="card-title"><i class="ri-compass-3-line text-primary me-1"></i>Inquiry Stage Progress &amp; Follow-Up Reminders</div>
                <a href="<?php echo base_url().'inquiry'; ?>" class="btn btn-sm btn-outline-primary">All Inquiries</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered align-middle text-nowrap w-100">
                        <thead class="table-light">
                            <tr>
                                <th>Client Name</th>
                                <th>What Was Asked (Discussion)</th>
                                <th>Stage Reached</th>
                                <th>Assigned Staff</th>
                                <th>Next Follow-Up</th>
                                <th>Send Reminder &amp; Update</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $inqList = $data['inquiry_followups'] ?? []; ?>
                            <?php if (count($inqList)): foreach ($inqList as $iq): ?>
                                <?php
                                    $due = $iq['i_followupdate'];
                                    $isDue = ($due && $due <= date('Y-m-d') && (int)$iq['ij_id'] !== 4 && (int)$iq['ij_id'] !== 5);
                                    $waNum = preg_replace('/\D+/', '', ($iq['i_isdcode'] ?: '91').$iq['i_mobile']);
                                    $cliMsg = "Hello {$iq['i_name']}, following up on your inquiry".($iq['i_asked'] ? " regarding: {$iq['i_asked']}" : '').". Let us know a good time to connect!";
                                    $waCli = $waNum ? 'https://wa.me/'.$waNum.'?text='.rawurlencode($cliMsg) : '';
                                    $stNum = preg_replace('/\D+/', '', (string)($iq['staff_mobile'] ?? ''));
                                    if (strlen($stNum) === 10) { $stNum = '91'.$stNum; }
                                    $stMsg = "Follow-Up Reminder: Please follow up with {$iq['i_name']} (+{$iq['i_isdcode']} {$iq['i_mobile']}). Stage: {$iq['ij_name']}. Asked: ".($iq['i_asked'] ?: $iq['i_desc']);
                                    $waStaff = $stNum ? 'https://wa.me/'.$stNum.'?text='.rawurlencode($stMsg) : '';
                                    $mailHref = !empty($iq['i_email']) ? 'mailto:'.$iq['i_email'].'?subject='.rawurlencode('Follow-up on your Inquiry').'&body='.rawurlencode($cliMsg) : '';
                                ?>
                                <tr class="<?php echo $isDue ? 'table-warning' : ''; ?>">
                                    <td>
                                        <div class="fw-semibold"><?php echo esc($iq['i_name']); ?></div>
                                        <small class="text-muted">+<?php echo esc($iq['i_isdcode'].' '.$iq['i_mobile']); ?></small>
                                    </td>
                                    <td style="white-space:normal;min-width:220px;"><?php echo esc($iq['i_asked'] ?: ($iq['i_desc'] ?: '-')); ?></td>
                                    <td>
                                        <span class="badge bg-primary"><?php echo esc($iq['ij_name'] ?: 'Registered'); ?></span>
                                    </td>
                                    <td><?php echo esc($iq['staff_name'] ?: 'Unassigned'); ?></td>
                                    <td>
                                        <?php echo $due ? date('d M Y', strtotime($due)) : '-'; ?>
                                        <?php if ($isDue): ?><span class="badge bg-danger ms-1">Due Now</span><?php endif; ?>
                                    </td>
                                    <td class="text-nowrap">
                                        <?php if ($waCli): ?>
                                            <a href="<?php echo $waCli; ?>" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-success py-0 px-2" title="Remind Client on WhatsApp"><i class="ri-whatsapp-line"></i> Client</a>
                                        <?php endif; ?>
                                        <?php if ($waStaff): ?>
                                            <a href="<?php echo $waStaff; ?>" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-success py-0 px-2" title="Remind Staff on WhatsApp"><i class="ri-notification-3-line"></i> Staff</a>
                                        <?php endif; ?>
                                        <?php if ($mailHref): ?>
                                            <a href="<?php echo $mailHref; ?>" class="btn btn-sm btn-outline-info py-0 px-2" title="Send Email Follow-up"><i class="ri-mail-send-line"></i></a>
                                        <?php endif; ?>
                                        <a href="<?php echo base_url().'viewinquirystatus/'.$iq['i_id']; ?>" class="btn btn-sm btn-outline-primary py-0 px-2">Update Stage</a>
                                    </td>
                                </tr>
                            <?php endforeach; else: ?>
                                <tr><td colspan="6" class="text-center text-muted py-3">No active inquiries yet.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- 2. Upcoming / Scheduled Staff Meetings & Tasks -->
        <div class="row g-3">
            <div class="col-lg-6">
                <div class="card custom-card h-100">
                    <div class="card-header justify-content-between">
                        <div class="card-title"><i class="ri-calendar-todo-line text-warning me-1"></i>Pending Meetings (Track Done / Not Done)</div>
                        <a href="<?php echo base_url().'appointments'; ?>" class="btn btn-sm btn-outline-primary">Manage</a>
                    </div>
                    <div class="card-body">
                        <?php $aps = $data['appointments'] ?? []; ?>
                        <?php if (count($aps)): ?>
                            <ul class="list-group list-group-flush">
                                <?php foreach ($aps as $ap): ?>
                                    <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                        <div>
                                            <div class="fw-semibold"><?php echo esc($ap['ap_title']); ?></div>
                                            <small class="text-muted"><?php echo date('d M Y', strtotime($ap['ap_date'])).' '.date('h:i A', strtotime($ap['ap_start_time'])); ?> &bull; Staff: <?php echo esc($ap['staff_name'] ?: '-'); ?> &bull; Client: <?php echo esc($ap['ap_client_name'] ?: '-'); ?></small>
                                        </div>
                                        <div class="d-flex gap-1">
                                            <a href="<?php echo base_url().'appointments/status/'.$ap['ap_id'].'/done'; ?>" class="btn btn-sm btn-success py-0 px-2">Done</a>
                                            <a href="<?php echo base_url().'appointments/status/'.$ap['ap_id'].'/missed'; ?>" class="btn btn-sm btn-outline-danger py-0 px-2">Missed</a>
                                        </div>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php else: ?>
                            <p class="text-muted mb-0">All meetings are up to date.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card custom-card h-100">
                    <div class="card-header justify-content-between">
                        <div class="card-title"><i class="ri-task-line text-danger me-1"></i>Pending Tasks</div>
                        <a href="<?php echo base_url().'tasks'; ?>" class="btn btn-sm btn-outline-primary">Manage</a>
                    </div>
                    <div class="card-body">
                        <?php $tks = $data['pending_tasks'] ?? []; ?>
                        <?php if (count($tks)): ?>
                            <ul class="list-group list-group-flush">
                                <?php foreach ($tks as $tk): ?>
                                    <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                        <div>
                                            <div class="fw-semibold"><?php echo esc($tk['tk_title']); ?> <span class="badge bg-light text-dark border"><?php echo esc($tk['tk_priority']); ?></span></div>
                                            <small class="text-muted">Due: <?php echo $tk['tk_due_date'] ? date('d M Y', strtotime($tk['tk_due_date'])) : '-'; ?> &bull; Staff: <?php echo esc($tk['staff_name'] ?: 'Unassigned'); ?></small>
                                        </div>
                                        <a href="<?php echo base_url().'tasks/status/'.$tk['tk_id'].'/completed'; ?>" class="btn btn-sm btn-success py-0 px-2">Mark Done</a>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php else: ?>
                            <p class="text-muted mb-0">No pending tasks.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
