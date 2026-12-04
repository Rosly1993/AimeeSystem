<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h5 class="fw-bold mb-1" style="letter-spacing: -0.02em;">My Balance & Statement of Account</h5>
        <p class="text-muted small mb-0">View your assessed tuition fees, official receipts, and remaining balance.</p>
    </div>

    <div class="px-3 py-2 rounded-3 bg-white border" style="border-left: 3px solid var(--brand) !important;">
        <span class="text-muted small me-2">Total Remaining Balance:</span>
        <span class="fw-bold text-brand fs-6">₱<?= number_format($overallBalance, 2) ?></span>
    </div>
</div>

<?php if (empty($ledgers)): ?>
    <div class="card">
        <div class="card-body text-center py-5 text-muted">
            No billing or enrollment records found yet.
        </div>
    </div>
<?php else: ?>
    <?php foreach ($ledgers as $item): ?>
        <?php
            $enr        = $item['enrollment'];
            $assessment = $item['assessment'];
            $payments   = $item['payments'];
        ?>
        <div class="card mb-4">
            <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <span class="fw-bold small"><?= esc("{$enr['semester']} — SY {$enr['school_year']}") ?></span>
                    <span class="text-muted small ms-2">• <?= esc($enr['level_name']) ?><?= $enr['program_code'] ? " ({$enr['program_code']})" : '' ?></span>
                </div>
                <div>
                    <?php if (! $assessment): ?>
                        <span class="badge bg-brand-tint">Pending Accounting Assessment</span>
                    <?php elseif ($item['balance'] <= 0): ?>
                        <span class="badge bg-success-subtle text-success border border-success-subtle">Fully Paid</span>
                    <?php else: ?>
                        <span class="fw-bold text-danger small">Balance: ₱<?= number_format($item['balance'], 2) ?></span>
                    <?php endif; ?>
                </div>
            </div>

            <div class="card-body p-4">
                <?php if (! $assessment): ?>
                    <p class="text-muted small mb-0">Your tuition assessment for this term is being processed by Accounting.</p>
                <?php else: ?>
                    <div class="row g-3 mb-4">
                        <div class="col-6 col-md-3">
                            <div class="p-3 rounded-3 bg-light">
                                <div class="text-muted" style="font-size: 0.75rem;">Tuition + Misc + Other</div>
                                <div class="fw-bold small mt-1">
                                    ₱<?= number_format($assessment['tuition_amount'] + $assessment['misc_amount'] + $assessment['other_amount'], 2) ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="p-3 rounded-3 bg-light">
                                <div class="text-muted" style="font-size: 0.75rem;">Discount / Scholarship</div>
                                <div class="fw-bold small mt-1 text-secondary">- ₱<?= number_format($assessment['discount_amount'], 2) ?></div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="p-3 rounded-3 bg-light">
                                <div class="text-muted" style="font-size: 0.75rem;">Total Paid</div>
                                <div class="fw-bold small mt-1 text-success">₱<?= number_format($item['total_paid'], 2) ?></div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="p-3 rounded-3 bg-brand-tint">
                                <div style="font-size: 0.75rem;">Remaining Balance</div>
                                <div class="fw-bold small mt-1">₱<?= number_format($item['balance'], 2) ?></div>
                            </div>
                        </div>
                    </div>

                    <h6 class="fw-bold small text-muted text-uppercase mb-2" style="font-size: 0.72rem;">Payment History</h6>
                    <div class="table-responsive">
                        <table class="table table-sm align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>OR Number</th>
                                    <th>Date</th>
                                    <th>Method</th>
                                    <th>Remarks</th>
                                    <th class="text-end">Amount Paid</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($payments)): ?>
                                    <tr>
                                        <td colspan="5" class="text-muted small py-3">No payments posted yet.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($payments as $p): ?>
                                        <tr>
                                            <td class="fw-semibold text-brand small"><?= esc($p['or_number']) ?></td>
                                            <td class="small"><?= esc($p['payment_date']) ?></td>
                                            <td class="small"><?= esc($p['payment_method']) ?></td>
                                            <td class="small text-muted"><?= esc($p['remarks'] ?: '—') ?></td>
                                            <td class="text-end fw-semibold text-success small">₱<?= number_format($p['amount_paid'], 2) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>
<?= $this->endSection() ?>