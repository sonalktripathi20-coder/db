<div class="main-content app-content">
    <div class="container-fluid">
        <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb gap-2">
            <div>
                <h4 class="mb-1 fw-bold">My Inquiry Follow-Ups</h4>
                <p class="text-muted fs-12 mb-0">View inquiries assigned to you, what the client asked, stage reached, and send WhatsApp/Email follow-ups.</p>
            </div>
        </div>

        <div class="card custom-card">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="file-export" class="table table-bordered align-middle text-nowrap w-100">
                        <thead>
                            <tr>
                                <th>Client Name</th>
                                <th>What Was Asked (Discussion)</th>
                                <th>Stage Reached</th>
                                <th>Next Follow-Up</th>
                                <th>Send Reminder</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach (($data['inquiry_followups'] ?? []) as $iq): ?>
                                <?php
                                    $due = $iq['i_followupdate'];
                                    $isDue = ($due && $due <= date('Y-m-d') && (int)$iq['ij_id'] !== 4 && (int)$iq['ij_id'] !== 5);
                                    $waNum = preg_replace('/\D+/', '', ($iq['i_isdcode'] ?: '91').$iq['i_mobile']);
                                    $cliMsg = "Hello {$iq['i_name']}, following up on your inquiry".($iq['i_asked'] ? " regarding: {$iq['i_asked']}" : '').". Let us know a good time to connect!";
                                    $waCli = $waNum ? 'https://wa.me/'.$waNum.'?text='.rawurlencode($cliMsg) : '';
                                    $mailHref = !empty($iq['i_email']) ? 'mailto:'.$iq['i_email'].'?subject='.rawurlencode('Follow-up on your Inquiry').'&body='.rawurlencode($cliMsg) : '';
                                ?>
                                <tr class="<?php echo $isDue ? 'table-warning' : ''; ?>">
                                    <td>
                                        <div class="fw-semibold"><?php echo esc($iq['i_name']); ?></div>
                                        <small class="text-muted">+<?php echo esc($iq['i_isdcode'].' '.$iq['i_mobile']); ?></small>
                                    </td>
                                    <td style="white-space:normal;min-width:220px;"><?php echo esc($iq['i_asked'] ?: ($iq['i_desc'] ?: '-')); ?></td>
                                    <td><span class="badge bg-primary"><?php echo esc($iq['ij_name'] ?: 'Registered'); ?></span></td>
                                    <td>
                                        <?php echo $due ? date('d M Y', strtotime($due)) : '-'; ?>
                                        <?php if ($isDue): ?><span class="badge bg-danger ms-1">Due Now</span><?php endif; ?>
                                    </td>
                                    <td class="text-nowrap">
                                        <?php if ($waCli): ?>
                                            <a href="<?php echo $waCli; ?>" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-success py-0 px-2"><i class="ri-whatsapp-line"></i> Client</a>
                                        <?php endif; ?>
                                        <?php if ($mailHref): ?>
                                            <a href="<?php echo $mailHref; ?>" class="btn btn-sm btn-outline-info py-0 px-2"><i class="ri-mail-send-line"></i></a>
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
