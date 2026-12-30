<div class="main-content app-content">
    <div class="container-fluid">
        <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb gap-2">
            <div>
                <h4 class="mb-1 fw-bold">Staff Tasks &amp; Action Items</h4>
                <p class="text-muted fs-12 mb-0">Assign follow-up tasks to staff members, track completion, and send reminders.</p>
            </div>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#taskModal">
                <i class="ri-task-line me-1"></i>Assign New Task
            </button>
        </div>

        <?php if (session()->getFlashdata('crm_msg')): ?>
            <div class="alert alert-success alert-dismissible fade show"><?php echo esc(session()->getFlashdata('crm_msg')); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        <?php endif; ?>

        <div class="mb-3 d-flex flex-wrap gap-2">
            <?php $st = $data['filter_status'] ?? 'all'; ?>
            <a href="<?php echo base_url().'tasks'; ?>" class="btn btn-sm <?php echo $st === 'all' ? 'btn-primary' : 'btn-outline-primary'; ?>">All</a>
            <a href="<?php echo base_url().'tasks?status=Pending'; ?>" class="btn btn-sm <?php echo $st === 'Pending' ? 'btn-warning' : 'btn-outline-warning'; ?>">Pending</a>
            <a href="<?php echo base_url().'tasks?status=In%20Progress'; ?>" class="btn btn-sm <?php echo $st === 'In Progress' ? 'btn-info' : 'btn-outline-info'; ?>">In Progress</a>
            <a href="<?php echo base_url().'tasks?status=Completed'; ?>" class="btn btn-sm <?php echo $st === 'Completed' ? 'btn-success' : 'btn-outline-success'; ?>">Completed</a>
        </div>

        <div class="card custom-card">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="file-export" class="table table-bordered align-middle text-nowrap w-100">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Task Title</th>
                                <th>Assigned Staff</th>
                                <th>Linked Inquiry</th>
                                <th>Due Date</th>
                                <th>Priority</th>
                                <th>Status</th>
                                <th>Actions &amp; Reminder</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $i = 1; foreach (($data['tasks'] ?? []) as $tk): ?>
                                <?php
                                    $isOverdue = ($tk['tk_status'] !== 'Completed' && !empty($tk['tk_due_date']) && $tk['tk_due_date'] < date('Y-m-d'));
                                    $remMsg = "Task Reminder for ".($tk['staff_name'] ?: 'Staff').": {$tk['tk_title']} (Due: ".date('d M Y', strtotime($tk['tk_due_date'])).", Priority: {$tk['tk_priority']}).";
                                    $mob = preg_replace('/\D+/', '', (string)$tk['staff_mobile']);
                                    if (strlen($mob) === 10) { $mob = '91'.$mob; }
                                    $waUrl = $mob ? 'https://wa.me/'.$mob.'?text='.rawurlencode($remMsg) : '';
                                    $mailUrl = !empty($tk['staff_email']) ? 'mailto:'.$tk['staff_email'].'?subject='.rawurlencode('Task Reminder: '.$tk['tk_title']).'&body='.rawurlencode($remMsg) : '';
                                ?>
                                <tr class="<?php echo $isOverdue ? 'table-danger' : ''; ?>">
                                    <td><?php echo $i++; ?></td>
                                    <td>
                                        <div class="fw-semibold"><?php echo esc($tk['tk_title']); ?></div>
                                        <?php if (!empty($tk['tk_description'])): ?>
                                            <small class="text-muted"><?php echo esc($tk['tk_description']); ?></small>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo esc($tk['staff_name'] ?: 'Unassigned'); ?></td>
                                    <td><?php echo esc($tk['inquiry_name'] ?: '-'); ?></td>
                                    <td>
                                        <?php echo $tk['tk_due_date'] ? date('d M Y', strtotime($tk['tk_due_date'])) : '-'; ?>
                                        <?php if ($isOverdue): ?><span class="badge bg-danger ms-1">Overdue</span><?php endif; ?>
                                    </td>
                                    <td>
                                        <?php $pCls = $tk['tk_priority'] === 'High' ? 'bg-danger' : ($tk['tk_priority'] === 'Low' ? 'bg-secondary' : 'bg-info text-dark'); ?>
                                        <span class="badge <?php echo $pCls; ?>"><?php echo esc($tk['tk_priority']); ?></span>
                                    </td>
                                    <td>
                                        <?php if ($tk['tk_status'] === 'Completed'): ?>
                                            <span class="badge bg-success">&#10003; Completed</span>
                                        <?php elseif ($tk['tk_status'] === 'In Progress'): ?>
                                            <span class="badge bg-info text-dark">In Progress</span>
                                        <?php else: ?>
                                            <span class="badge bg-warning text-dark">Pending</span>
                                        <?php endif; ?>
                                        <?php if ((int)$tk['tk_reminder_sent'] === 1): ?>
                                            <div class="text-success fs-11 mt-1"><i class="ri-check-double-line"></i> Reminded</div>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-nowrap">
                                        <?php if ($tk['tk_status'] === 'Pending'): ?>
                                            <a href="<?php echo base_url().'tasks/status/'.$tk['tk_id'].'/inprogress'; ?>" class="btn btn-sm btn-outline-info py-0 px-2">Start</a>
                                        <?php endif; ?>
                                        <?php if ($tk['tk_status'] !== 'Completed'): ?>
                                            <a href="<?php echo base_url().'tasks/status/'.$tk['tk_id'].'/completed'; ?>" class="btn btn-sm btn-success py-0 px-2"><i class="ri-check-line"></i> Done</a>
                                        <?php endif; ?>
                                        <?php if ($waUrl): ?>
                                            <a href="<?php echo $waUrl; ?>" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-success py-0 px-2 ds-tk-remind" data-id="<?php echo $tk['tk_id']; ?>" title="Send WhatsApp Reminder to Staff"><i class="ri-whatsapp-line"></i> Remind</a>
                                        <?php endif; ?>
                                        <?php if ($mailUrl): ?>
                                            <a href="<?php echo $mailUrl; ?>" class="btn btn-sm btn-outline-primary py-0 px-2 ds-tk-remind" data-id="<?php echo $tk['tk_id']; ?>" title="Send Email Reminder"><i class="ri-mail-send-line"></i></a>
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

<!-- New Task Modal -->
<div class="modal fade" id="taskModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="post" action="<?php echo base_url().'tasks/save'; ?>" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Assign Staff Task</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body row g-3">
                <div class="col-12">
                    <label class="form-label">Task Title *</label>
                    <input type="text" name="tk_title" class="form-control" required placeholder="e.g. Send revised quotation to client">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Assign Staff</label>
                    <select name="staff_id" class="form-select">
                        <option value="0">-- Select Staff --</option>
                        <?php foreach (($data['staff_list'] ?? []) as $s): ?>
                            <option value="<?php echo $s['st_id']; ?>"><?php echo esc($s['st_name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Priority</label>
                    <select name="tk_priority" class="form-select">
                        <option value="High">High</option>
                        <option value="Medium" selected>Medium</option>
                        <option value="Low">Low</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Due Date</label>
                    <input type="date" name="tk_due_date" class="form-control" value="<?php echo date('Y-m-d'); ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Link to Inquiry (optional)</label>
                    <select name="i_id" class="form-select">
                        <option value="">-- None --</option>
                        <?php if (is_array($data['inquiries'] ?? null)): foreach ($data['inquiries'] as $iq): ?>
                            <option value="<?php echo $iq['i_id']; ?>"><?php echo esc($iq['i_name'].' ('.$iq['i_mobile'].')'); ?></option>
                        <?php endforeach; endif; ?>
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label">Description / Notes</label>
                    <textarea name="tk_description" class="form-control" rows="2" placeholder="Task instructions..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Assign Task</button>
            </div>
        </form>
    </div>
</div>

<script>
$(function () {
    $(document).on('click', '.ds-tk-remind', function () {
        var id = $(this).data('id');
        if (id) { $.post('<?php echo base_url().'tasks/reminded/'; ?>' + id); }
    });
});
</script>
