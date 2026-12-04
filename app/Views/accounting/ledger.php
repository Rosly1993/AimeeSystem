<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
    $totalBilled = $assessment ? (float) $assessment['total_amount'] : 0.0;
    $balance     = max(0, $totalBilled - $totalPaid);
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <div class="d-flex align-items-center gap-2">
            <h5 class="fw-bold mb-0"><?= esc($enrollment['last_name'] . ', ' . $enrollment['first_name']) ?></h5>
            <span class="badge bg-brand-tint"><?= esc($enrollment['status']) ?></span>
        </div>
        <div class="text-muted small mt-1">
            <?= esc($enrollment['student_no']) ?> • <?= esc($enrollment['level_name']) ?><?= $enrollment['program_code'] ? " ({$enrollment['program_code']})" : '' ?> • <?= esc("{$enrollment['semester']} SY {$enrollment['school_year']}") ?> • Tagged Units: <strong><?= number_format($totalUnits, 1) ?></strong>
        </div>
    </div>
    <a href="<?= site_url('accounting') ?>" class="btn btn-sm btn-light border fw-semibold">Back to Balances</a>
</div>

<!-- Balance Summary Strip -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card">
            <div class="card-body p-3">
                <div class="text-muted small">Total Net Assessment</div>
                <h4 class="fw-bold mb-0">₱<?= number_format($totalBilled, 2) ?></h4>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-body p-3">
                <div class="text-muted small">Total Payments Posted</div>
                <h4 class="fw-bold text-success mb-0">₱<?= number_format($totalPaid, 2) ?></h4>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card" style="border-left: 3px solid var(--brand) !important;">
            <div class="card-body p-3">
                <div class="text-muted small">Remaining Balance</div>
                <h4 class="fw-bold text-brand mb-0">₱<?= number_format($balance, 2) ?></h4>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Left Column: Assessment Form -->
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header">
                <span class="fw-bold small">1. Tuition & Fee Assessment</span>
            </div>
            <div class="card-body p-4">
                <form action="<?= site_url('accounting/assess/' . $enrollment['id']) ?>" method="post">
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Tuition Fee (₱)</label>
                        <input type="number" step="0.01" name="tuition_amount" class="form-control" required
                               value="<?= esc($assessment['tuition_amount'] ?? number_format($suggestedTuition, 2, '.', '')) ?>">
                        <?php if ($schedule && (float) $schedule['tuition_per_unit'] > 0): ?>
                            <div class="form-text">Auto-computed: <?= $totalUnits ?> units × ₱<?= number_format($schedule['tuition_per_unit'], 2) ?>/unit</div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Miscellaneous Fees (₱)</label>
                        <input type="number" step="0.01" name="misc_amount" class="form-control" required
                               value="<?= esc($assessment['misc_amount'] ?? ($schedule['misc_fee'] ?? '0.00')) ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Other / Laboratory Fees (₱)</label>
                        <input type="number" step="0.01" name="other_amount" class="form-control" required
                               value="<?= esc($assessment['other_amount'] ?? ($schedule['other_fees'] ?? '0.00')) ?>">
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-semibold">Scholarship / Discount (₱)</label>
                        <input type="number" step="0.01" name="discount_amount" class="form-control" required
                               value="<?= esc($assessment['discount_amount'] ?? '0.00') ?>">
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        <?= $assessment ? 'Update Assessment' : 'Save & Finalize Assessment' ?>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Right Column: Record Payment + Payment History -->
    <div class="col-lg-7">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span class="fw-bold small">2. Post Payment (Cashier)</span>
                <span class="text-muted small">Next OR: <strong><?= esc($nextOrNumber) ?></strong></span>
            </div>
            <div class="card-body p-4">
                <?php if (! $assessment): ?>
                    <div class="text-muted small">Save the student's tuition assessment on the left before recording a payment.</div>
                <?php else: ?>
                    <form action="<?= site_url('accounting/pay/' . $enrollment['id']) ?>" method="post" class="row g-3">
                        <?= csrf_field() ?>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Amount Paid (₱) *</label>
                            <input type="number" step="0.01" name="amount_paid" class="form-control" placeholder="0.00" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Payment Method *</label>
                            <select name="payment_method" class="form-select">
                                <option value="Cash">Cash</option>
                                <option value="GCash">GCash</option>
                                <option value="Bank Transfer">Bank Transfer</option>
                                <option value="Check">Check</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Payment Date *</label>
                            <input type="date" name="payment_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Reference No. <span class="text-muted">(GCash/Bank)</span></label>
                            <input type="text" name="reference_no" class="form-control" placeholder="Optional">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Remarks</label>
                            <input type="text" name="remarks" class="form-control" placeholder="e.g., Downpayment, Prelim, Full Payment">
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary px-4">Post Payment & Issue OR</button>
                        </div>
                    </form>
                <?php endif; ?>
            </div>
        </div>

        <!-- Payment History Table -->
        <div class="card">
            <div class="card-header">
                <span class="fw-bold small">Official Receipt History</span>
            </div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>OR Number</th>
                            <th>Date</th>
                            <th>Method</th>
                            <th>Remarks</th>
                            <th class="text-end">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($payments)): ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4 small">No payments recorded yet.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($payments as $p): ?>
                                <tr>
                                    <td class="fw-bold text-brand"><?= esc($p['or_number']) ?></td>
                                    <td class="small"><?= esc($p['payment_date']) ?></td>
                                    <td class="small"><?= esc($p['payment_method']) ?><?= $p['reference_no'] ? " ({$p['reference_no']})" : '' ?></td>
                                    <td class="small text-muted"><?= esc($p['remarks'] ?: '—') ?></td>
                                    <td class="text-end fw-bold text-success">₱<?= number_format($p['amount_paid'], 2) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>