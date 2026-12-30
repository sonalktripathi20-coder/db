<div class="main-content app-content">
    <div class="container-fluid">
        <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb gap-2">
            <div>
                <h4 class="mb-1 fw-bold">My Appointments &amp; Google Calendar</h4>
                <p class="text-muted fs-12 mb-0">Sync scheduled meetings to your Gmail Google Calendar, mark Done/Missed, and send client reminders.</p>
            </div>
        </div>

        <?php if (session()->getFlashdata('crm_msg')): ?>
            <div class="alert alert-success alert-dismissible fade show"><?php echo esc(session()->getFlashdata('crm_msg')); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        <?php endif; ?>

        <div class="mb-3 d-flex flex-wrap gap-2">
            <?php $st = $data['filter_status'] ?? 'all'; ?>
            <a href="<?php echo base_url().'staffappointments'; ?>" class="btn btn-sm <?php echo $st === 'all' ? 'btn-primary' : 'btn-outline-primary'; ?>">All</a>
            <a href="<?php echo base_url().'staffappointments?status=Scheduled'; ?>" class="btn btn-sm <?php echo $st === 'Scheduled' ? 'btn-warning' : 'btn-outline-warning'; ?>">Scheduled</a>
            <a href="<?php echo base_url().'staffappointments?status=Done'; ?>" class="btn btn-sm <?php echo $st === 'Done' ? 'btn-success' : 'btn-outline-success'; ?>">Done</a>
            <a href="<?php echo base_url().'staffappointments?status=Missed'; ?>" class="btn btn-sm <?php echo $st === 'Missed' ? 'btn-danger' : 'btn-outline-danger'; ?>">Missed</a>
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
                                <th>Client</th>
                                <th>Status</th>
                                <th>Google Calendar (Gmail)</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $i = 1; foreach (($data['appointments'] ?? []) as $ap): ?>
                                <?php
                                    $startTs = strtotime($ap['ap_date'].' '.$ap['ap_start_time']);
                                    $endTime = $ap['ap_end_time'] ?: date('H:i:s', strtotime($ap['ap_start_time'].' +30 minutes'));
                                    $endTs = strtotime($ap['ap_date'].' '.$endTime);
                                    $gDates = date('Ymd\THis', $startTs).'/'.date('Ymd\THis', $endTs);
                                    $gDetails = trim("Client: {$ap['ap_client_name']} ({$ap['ap_client_mobile']})\nNotes: {$ap['ap_notes']}");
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
                                    $remText = "Meeting Reminder: {$ap['ap_title']} on ".date('d M Y', strtotime($ap['ap_date']))." at ".date('h:i A', $startTs)." (".($ap['ap_location'] ?: 'Office').").";
                                    $waTarget = preg_replace('/\D+/', '', (string)$ap['ap_client_mobile']);
                                    if (strlen($waTarget) === 10) { $waTarget = '91'.$waTarget; }
                                    $waUrl = $waTarget ? 'https://wa.me/'.$waTarget.'?text='.rawurlencode($remText) : '';
                                ?>
                                <tr>
                                    <td><?php echo $i++; ?></td>
                                    <td>
                                        <div class="fw-semibold"><?php echo date('d M Y', strtotime($ap['ap_date'])); ?></div>
                                        <small class="text-muted"><?php echo date('h:i A', $startTs).' - '.date('h:i A', $endTs); ?></small>
                                    </td>
                                    <td>
                                        <div class="fw-semibold"><?php echo esc($ap['ap_title']); ?></div>
                                        <small class="text-muted"><?php echo esc($ap['ap_location'] ?: 'Office'); ?></small>
                                    </td>
                                    <td>
                                        <div><?php echo esc($ap['ap_client_name'] ?: '-'); ?></div>
                                        <small class="text-muted"><?php echo esc($ap['ap_client_mobile']); ?></small>
                                    </td>
                                    <td>
                                        <?php if ($ap['ap_status'] === 'Done'): ?>
                                            <span class="badge bg-success">&#10003; Done</span>
                                        <?php elseif ($ap['ap_status'] === 'Missed'): ?>
                                            <span class="badge bg-danger">&#10007; Missed</span>
                                        <?php else: ?>
                                            <span class="badge bg-warning text-dark">Scheduled</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-nowrap">
                                        <a href="<?php echo $gCalUrl; ?>" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-primary py-0 px-2"><i class="ri-google-fill me-1"></i>Add to Gmail Calendar</a>
                                        <a href="<?php echo base_url().'appointments/ics/'.$ap['ap_id']; ?>" class="btn btn-sm btn-outline-secondary py-0 px-2">.ics</a>
                                    </td>
                                    <td class="text-nowrap">
                                        <?php if ($ap['ap_status'] !== 'Done'): ?>
                                            <a href="<?php echo base_url().'staffappointments/status/'.$ap['ap_id'].'/done'; ?>" class="btn btn-sm btn-success py-0 px-2"><i class="ri-check-line"></i> Done</a>
                                        <?php endif; ?>
                                        <?php if ($ap['ap_status'] === 'Scheduled'): ?>
                                            <a href="<?php echo base_url().'staffappointments/status/'.$ap['ap_id'].'/missed'; ?>" class="btn btn-sm btn-outline-danger py-0 px-2">Missed</a>
                                        <?php endif; ?>
                                        <?php if ($waUrl): ?>
                                            <a href="<?php echo $waUrl; ?>" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-success py-0 px-2"><i class="ri-whatsapp-line"></i> Remind</a>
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
