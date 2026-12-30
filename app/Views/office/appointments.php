<div class="main-content app-content">
    <div class="container-fluid">
        <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb gap-2">
            <div>
                <h4 class="mb-1 fw-bold">Staff Appointments &amp; Google Calendar (Gmail)</h4>
                <p class="text-muted fs-12 mb-0">Schedule meetings with Gmail Google Calendar invites (<strong class="text-primary">drishyasolutions@gmail.com</strong>), track whether meetings are Done or Missed, and send reminders.</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#appointmentModal">
                    <i class="ri-calendar-event-line me-1"></i>Schedule Meeting
                </button>
                <a href="<?php echo base_url().'followups'; ?>" class="btn btn-outline-warning">
                    <i class="ri-notification-3-line me-1"></i>Follow-Ups &amp; Reminders
                </a>
            </div>
        </div>

        <?php if (session()->getFlashdata('crm_msg')): ?>
            <div class="alert alert-success alert-dismissible fade show"><?php echo esc(session()->getFlashdata('crm_msg')); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('crm_error')): ?>
            <div class="alert alert-danger alert-dismissible fade show"><?php echo esc(session()->getFlashdata('crm_error')); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        <?php endif; ?>

        <div class="mb-3 d-flex flex-wrap gap-2">
            <?php $st = $data['filter_status'] ?? 'all'; ?>
            <a href="<?php echo base_url().'appointments'; ?>" class="btn btn-sm <?php echo $st === 'all' ? 'btn-primary' : 'btn-outline-primary'; ?>">All</a>
            <a href="<?php echo base_url().'appointments?status=Scheduled'; ?>" class="btn btn-sm <?php echo $st === 'Scheduled' ? 'btn-warning' : 'btn-outline-warning'; ?>">Scheduled</a>
            <a href="<?php echo base_url().'appointments?status=Done'; ?>" class="btn btn-sm <?php echo $st === 'Done' ? 'btn-success' : 'btn-outline-success'; ?>">Done</a>
            <a href="<?php echo base_url().'appointments?status=Missed'; ?>" class="btn btn-sm <?php echo $st === 'Missed' ? 'btn-danger' : 'btn-outline-danger'; ?>">Missed</a>
        </div>

        <div class="card custom-card">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="file-export" class="table table-bordered align-middle text-nowrap w-100">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Date &amp; Time</th>
                                <th>Meeting Title</th>
                                <th>Client / Visitor</th>
                                <th>Assigned Staff (Gmail)</th>
                                <th>Status</th>
                                <th>Google Calendar (Gmail)</th>
                                <th>Meeting Track &amp; Reminders</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $i = 1; foreach (($data['appointments'] ?? []) as $ap): ?>
                                <?php
                                    $startTs = strtotime($ap['ap_date'].' '.$ap['ap_start_time']);
                                    $endTime = $ap['ap_end_time'] ?: date('H:i:s', strtotime($ap['ap_start_time'].' +30 minutes'));
                                    $endTs = strtotime($ap['ap_date'].' '.$endTime);
                                    $gDates = date('Ymd\THis', $startTs).'/'.date('Ymd\THis', $endTs);
                                    $gDetails = trim("Client: {$ap['ap_client_name']} ({$ap['ap_client_mobile']})\nAssigned Staff: {$ap['staff_name']}\nNotes: {$ap['ap_notes']}");
                                    $attendees = array_values(array_unique(array_filter([
                                        'drishyasolutions@gmail.com',
                                        trim((string)$ap['staff_email']),
                                        trim((string)$ap['ap_client_email'])
                                    ])));
                                    $gCalUrl = 'https://calendar.google.com/calendar/render?action=TEMPLATE'
                                        .'&text='.rawurlencode($ap['ap_title'])
                                        .'&dates='.rawurlencode($gDates)
                                        .'&details='.rawurlencode($gDetails)
                                        .'&location='.rawurlencode($ap['ap_location'] ?: 'Office')
                                        .(count($attendees) ? '&add='.rawurlencode(implode(',', $attendees)) : '');

                                    $isOverdue = ($ap['ap_status'] === 'Scheduled' && $startTs < time());
                                    $remText = "Meeting Reminder: {$ap['ap_title']} on ".date('d M Y', strtotime($ap['ap_date']))." at ".date('h:i A', $startTs)." (Location: ".($ap['ap_location'] ?: 'Office').") with ".($ap['staff_name'] ?: 'our team').".";
                                    $waTarget = preg_replace('/\D+/', '', (string)$ap['ap_client_mobile']);
                                    if (strlen($waTarget) === 10) { $waTarget = '91'.$waTarget; }
                                    $waUrl = $waTarget ? 'https://wa.me/'.$waTarget.'?text='.rawurlencode($remText) : '';
                                    $mailTo = trim((string)($ap['ap_client_email'] ?: $ap['staff_email']));
                                    $mailUrl = $mailTo ? 'mailto:'.$mailTo.'?subject='.rawurlencode('Reminder: '.$ap['ap_title']).'&body='.rawurlencode($remText) : '';
                                ?>
                                <tr class="<?php echo $isOverdue ? 'table-warning' : ''; ?>">
                                    <td><?php echo $i++; ?></td>
                                    <td>
                                        <div class="fw-semibold"><?php echo date('d M Y', strtotime($ap['ap_date'])); ?></div>
                                        <small class="text-muted"><?php echo date('h:i A', $startTs).' - '.date('h:i A', $endTs); ?></small>
                                        <?php if ($isOverdue): ?><span class="badge bg-danger ms-1">Due</span><?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="fw-semibold"><?php echo esc($ap['ap_title']); ?></div>
                                        <small class="text-muted"><?php echo esc($ap['ap_location'] ?: 'Office'); ?></small>
                                    </td>
                                    <td>
                                        <div><?php echo esc($ap['ap_client_name'] ?: '-'); ?></div>
                                        <small class="text-muted"><?php echo esc($ap['ap_client_mobile']); ?> <?php echo esc($ap['ap_client_email']); ?></small>
                                    </td>
                                    <td>
                                        <div><?php echo esc($ap['staff_name'] ?: 'Unassigned'); ?></div>
                                        <small class="text-muted"><?php echo esc($ap['staff_email'] ?: ''); ?></small>
                                    </td>
                                    <td>
                                        <?php if ($ap['ap_status'] === 'Done'): ?>
                                            <span class="badge bg-success">&#10003; Done</span>
                                        <?php elseif ($ap['ap_status'] === 'Missed'): ?>
                                            <span class="badge bg-danger">&#10007; Missed</span>
                                        <?php elseif ($ap['ap_status'] === 'Cancelled'): ?>
                                            <span class="badge bg-secondary">Cancelled</span>
                                        <?php else: ?>
                                            <span class="badge bg-warning text-dark">Scheduled</span>
                                        <?php endif; ?>
                                        <?php if ((int)$ap['ap_reminder_sent'] === 1): ?>
                                            <div class="text-success fs-11 mt-1"><i class="ri-check-double-line"></i> Reminder sent</div>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-nowrap">
                                        <a href="<?php echo $gCalUrl; ?>" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-primary py-0 px-2" title="Open in Google Calendar with Gmail">
                                            <i class="ri-google-fill me-1"></i>Add to Gmail Calendar
                                        </a>
                                        <a href="<?php echo base_url().'appointments/ics/'.$ap['ap_id']; ?>" class="btn btn-sm btn-outline-secondary py-0 px-2" title="Download .ics Calendar Invite">
                                            .ics
                                        </a>
                                    </td>
                                    <td class="text-nowrap">
                                        <?php if ($ap['ap_status'] !== 'Done'): ?>
                                            <a href="<?php echo base_url().'appointments/status/'.$ap['ap_id'].'/done'; ?>" class="btn btn-sm btn-success py-0 px-2" title="Mark Meeting Done">
                                                <i class="ri-check-line"></i> Done
                                            </a>
                                        <?php endif; ?>
                                        <?php if ($ap['ap_status'] === 'Scheduled'): ?>
                                            <a href="<?php echo base_url().'appointments/status/'.$ap['ap_id'].'/missed'; ?>" class="btn btn-sm btn-outline-danger py-0 px-2" title="Mark Not Done / Missed">
                                                Missed
                                            </a>
                                        <?php endif; ?>
                                        <?php if ($waUrl): ?>
                                            <a href="<?php echo $waUrl; ?>" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-success py-0 px-2 ds-ap-remind" data-id="<?php echo $ap['ap_id']; ?>" title="Send WhatsApp Reminder">
                                                <i class="ri-whatsapp-line"></i> Remind
                                            </a>
                                        <?php endif; ?>
                                        <?php if ($mailUrl): ?>
                                            <a href="<?php echo $mailUrl; ?>" class="btn btn-sm btn-outline-info py-0 px-2 ds-ap-remind" data-id="<?php echo $ap['ap_id']; ?>" title="Send Email Reminder">
                                                <i class="ri-mail-send-line"></i>
                                            </a>
                                        <?php endif; ?>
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

<!-- Schedule Appointment Modal -->
<div class="modal fade" id="appointmentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <form method="post" action="<?php echo base_url().'appointments/save'; ?>" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold"><i class="ri-calendar-check-line text-primary me-2"></i>Schedule Staff Appointment</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body row g-3">
                <?php $pf = $data['prefill'] ?? ['name'=>'','mobile'=>'','email'=>'','staff'=>0]; ?>
                <div class="col-md-8">
                    <label class="form-label">Meeting Title / Agenda *</label>
                    <input type="text" name="ap_title" class="form-control" required placeholder="e.g. Product Demo &amp; Proposal Discussion">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Assign Staff (Gmail)</label>
                    <select name="staff_id" class="form-select">
                        <option value="0">-- Select Staff --</option>
                        <?php foreach (($data['staff_list'] ?? []) as $s): ?>
                            <option value="<?php echo $s['st_id']; ?>" <?php echo ((int)$pf['staff'] === (int)$s['st_id']) ? 'selected' : ''; ?>>
                                <?php echo esc($s['st_name'].($s['st_email'] ? ' ('.$s['st_email'].')' : '')); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Client / Visitor Name</label>
                    <input type="text" name="ap_client_name" class="form-control" value="<?php echo esc($pf['name']); ?>" placeholder="Client name">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Client Mobile (for WhatsApp reminder)</label>
                    <input type="text" name="ap_client_mobile" class="form-control" value="<?php echo esc($pf['mobile']); ?>" placeholder="10-digit mobile">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Client Gmail / Email (for Calendar invite)</label>
                    <input type="email" name="ap_client_email" class="form-control" value="<?php echo esc($pf['email'] ?: 'drishyasolutions@gmail.com'); ?>" placeholder="drishyasolutions@gmail.com">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Meeting Date *</label>
                    <input type="date" name="ap_date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Start Time *</label>
                    <input type="time" name="ap_start_time" class="form-control" value="11:00" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">End Time</label>
                    <input type="time" name="ap_end_time" class="form-control" value="11:30">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Location / Google Meet Link</label>
                    <input type="text" name="ap_location" class="form-control" value="Office / Google Meet">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Discussion / Notes</label>
                    <input type="text" name="ap_notes" class="form-control" placeholder="Agenda notes...">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Save Appointment</button>
            </div>
        </form>
    </div>
</div>

<script>
$(function () {
    <?php if (!empty($pf['name']) || !empty($pf['mobile'])): ?>
    bootstrap.Modal.getOrCreateInstance(document.getElementById('appointmentModal')).show();
    <?php endif; ?>
    $(document).on('click', '.ds-ap-remind', function () {
        var id = $(this).data('id');
        if (id) { $.post('<?php echo base_url().'appointments/reminded/'; ?>' + id); }
    });
});
</script>
