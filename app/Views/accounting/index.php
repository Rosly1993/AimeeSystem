<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h5 class="fw-bold mb-1" style="letter-spacing: -0.02em;">Student Balances & Billing</h5>
        <p class="text-muted small mb-0">Check unpaid balances, generate assessments, and post cashier payments.</p>
    </div>

    <div class="d-flex align-items-center gap-3">
        <div class="px-3 py-2 rounded-3 bg-white border">
            <span class="text-muted small me-2">Total Unpaid Balance:</span>
            <span class="fw-bold text-brand">₱<?= number_format($totalReceivables, 2) ?></span>
        </div>
        <a href="<?= site_url('accounting/fees') ?>" class="btn btn-light border btn-sm px-3 py-2 fw-semibold">
            <i class="bi bi-sliders me-1"></i> Fee Schedules
        </a>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <form method="get" action="<?= site_url('accounting') ?>" class="d-flex gap-2">
            <input type="text" name="q" value="<?= esc($search ?? '') ?>" class="form-control form-control-sm" style="width: 260px;" placeholder="Search Student Name, ID, Enrollment No...">
            <button type="submit" class="btn btn-sm btn-light border fw-semibold px-3">Search</button>
            <a href="<?= site_url('export/balances') ?>" class="btn btn-light border btn-sm px-3 py-2 fw-semibold">
    <i class="bi bi-file-earmark-excel text-success me-1"></i> Export Excel
</a>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Student</th>
                    <th>Level & Term</th>
                    <th>Total Assessment</th>
                    <th>Total Paid</th>
                    <th>Remaining Balance</th>
                    <th>Status</th>
                    <th class="text-end">Ledger</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($ledger)): ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted py-5">No enrolled students found.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($ledger as $row): ?>
                        <tr>
                            <td>
                                <div class="fw-semibold"><?= esc($row['last_name'] . ', ' . $row['first_name']) ?></div>
                                <div class="text-muted small"><?= esc($row['student_no']) ?> • <?= esc($row['enrollment_no']) ?></div>
                            </td>
                            <td>
                                <div class="small fw-medium"><?= esc($row['level_name']) ?><?= $row['program_code'] ? " ({$row['program_code']})" : '' ?></div>
                                <div class="text-muted" style="font-size: 0.75rem;"><?= esc($row['semester']) ?> • SY <?= esc($row['school_year']) ?></div>
                            </td>
                            <td class="small fw-semibold">
                                <?= $row['is_assessed'] ? '₱' . number_format($row['total_billed'], 2) : '<span class="text-muted">Not Assessed</span>' ?>
                            </td>
                            <td class="small text-success fw-semibold">
                                ₱<?= number_format($row['total_paid'], 2) ?>
                            </td>
                            <td>
                                <?php if (! $row['is_assessed']): ?>
                                    <span class="badge bg-brand-tint">Pending Assessment</span>
                                <?php elseif ($row['balance'] <= 0): ?>
                                    <span class="badge bg-success-subtle text-success border border-success-subtle">Fully Paid</span>
                                <?php else: ?>
                                    <span class="fw-bold text-danger">₱<?= number_format($row['balance'], 2) ?></span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border"><?= esc($row['status']) ?></span>
                            </td>
                            <td class="text-end">
                                <a href="<?= site_url('accounting/ledger/' . $row['id']) ?>" class="btn btn-sm btn-primary">
                                    Open Ledger
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>