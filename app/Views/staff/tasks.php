<div class="main-content app-content">
    <div class="container-fluid">
        <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb gap-2">
            <div>
                <h4 class="mb-1 fw-bold">My Tasks</h4>
                <p class="text-muted fs-12 mb-0">Track tasks assigned to you and mark them In Progress or Completed.</p>
            </div>
        </div>

        <?php if (session()->getFlashdata('crm_msg')): ?>
            <div class="alert alert-success alert-dismissible fade show"><?php echo esc(session()->getFlashdata('crm_msg')); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        <?php endif; ?>

        <div class="mb-3 d-flex flex-wrap gap-2">
            <?php $st = $data['filter_status'] ?? 'all'; ?>
            <a href="<?php echo base_url().'stafftasks'; ?>" class="btn btn-sm <?php echo $st === 'all' ? 'btn-primary' : 'btn-outline-primary'; ?>">All</a>
            <a href="<?php echo base_url().'stafftasks?status=Pending'; ?>" class="btn btn-sm <?php echo $st === 'Pending' ? 'btn-warning' : 'btn-outline-warning'; ?>">Pending</a>
            <a href="<?php echo base_url().'stafftasks?status=In%20Progress'; ?>" class="btn btn-sm <?php echo $st === 'In Progress' ? 'btn-info' : 'btn-outline-info'; ?>">In Progress</a>
            <a href="<?php echo base_url().'stafftasks?status=Completed'; ?>" class="btn btn-sm <?php echo $st === 'Completed' ? 'btn-success' : 'btn-outline-success'; ?>">Completed</a>
        </div>

        <div class="card custom-card">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="file-export" class="table table-bordered align-middle text-nowrap w-100">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Task Title</th>
                                <th>Linked Inquiry</th>
                                <th>Due Date</th>
                                <th>Priority</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $i = 1; foreach (($data['tasks'] ?? []) as $tk): ?>
                                <?php $isOverdue = ($tk['tk_status'] !== 'Completed' && !empty($tk['tk_due_date']) && $tk['tk_due_date'] < date('Y-m-d')); ?>
                                <tr class="<?php echo $isOverdue ? 'table-danger' : ''; ?>">
                                    <td><?php echo $i++; ?></td>
                                    <td>
                                        <div class="fw-semibold"><?php echo esc($tk['tk_title']); ?></div>
                                        <?php if (!empty($tk['tk_description'])): ?><small class="text-muted"><?php echo esc($tk['tk_description']); ?></small><?php endif; ?>
                                    </td>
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
                                    </td>
                                    <td class="text-nowrap">
                                        <?php if ($tk['tk_status'] === 'Pending'): ?>
                                            <a href="<?php echo base_url().'stafftasks/status/'.$tk['tk_id'].'/inprogress'; ?>" class="btn btn-sm btn-outline-info py-0 px-2">Start</a>
                                        <?php endif; ?>
                                        <?php if ($tk['tk_status'] !== 'Completed'): ?>
                                            <a href="<?php echo base_url().'stafftasks/status/'.$tk['tk_id'].'/completed'; ?>" class="btn btn-sm btn-success py-0 px-2"><i class="ri-check-line"></i> Done</a>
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
