<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="mb-4">
    <h5 class="fw-bold mb-1" style="letter-spacing: -0.02em;">Document Requests & Financial Clearance</h5>
    <p class="text-muted small mb-0">Verify uploaded proof of payment and check student clearance before releasing requested documents.</p>
</div>

<div class="card">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <form method="get" action="<?= site_url('document-requests') ?>" class="d-flex flex-wrap gap-2">
            <input type="text" name="q" value="<?= esc($search ?? '') ?>" class="form-control form-control-sm" style="width: 230px;" placeholder="Request No, Student ID, Name...">
            <select name="status" class="form-select form-select-sm" style="width: 190px;">
                <option value="">All Request Statuses</option>
                <?php foreach (['Pending Verification', 'Processing', 'Ready for Pickup', 'Released', 'Rejected'] as $st): ?>
                    <option value="<?= $st ?>" <?= ($status ?? '') === $st ? 'selected' : '' ?>><?= $st ?></option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="btn btn-sm btn-light border fw-semibold px-3">Filter</button>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Request & Date</th>
                    <th>Student</th>
                    <th>Requested Document</th>
                    <th>Proof of Payment</th>
                    <th>Account Clearance</th>
                    <th>Status</th>
                    <th class="text-end">Process / Release</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($requests)): ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted py-5 small">No document requests found.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($requests as $r): ?>
                        <?php $isCleared = (float) $r['unpaid_balance'] <= 0; ?>
                        <tr>
                            <td>
                                <div class="fw-bold text-brand small"><?= esc($r['request_no']) ?></div>
                                <div class="text-muted" style="font-size: 0.73rem;"><?= date('M d, Y', strtotime($r['created_at'])) ?></div>
                            </td>
                            <td>
                                <div class="fw-semibold small"><?= esc($r['last_name'] . ', ' . $r['first_name']) ?></div>
                                <div class="text-muted" style="font-size: 0.74rem;"><?= esc($r['student_no']) ?></div>
                            </td>
                           <td>
    <div class="fw-semibold small"><?= esc($r['document_type']) ?> (x<?= esc($r['copies']) ?>)</div>
    <div class="text-muted" style="font-size: 0.74rem;">
        <?= ! empty($r['school_year']) ? esc("SY {$r['school_year']} • {$r['semester']} • ") : '' ?><?= esc($r['purpose']) ?>
    </div>
</td>
                            <td>
                                <a href="<?= base_url($r['proof_of_payment']) ?>" target="_blank" class="btn btn-sm btn-light border">
                                    <i class="bi bi-receipt text-brand me-1"></i> View Receipt
                                </a>
                                <?php if ($r['payment_ref_no']): ?>
                                    <div class="text-muted mt-1" style="font-size: 0.71rem;">Ref: <?= esc($r['payment_ref_no']) ?></div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($isCleared): ?>
                                    <span class="badge bg-success-subtle text-success border border-success-subtle">
                                        <i class="bi bi-shield-check me-1"></i> Cleared (₱0.00)
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle">
                                        <i class="bi bi-lock-fill me-1"></i> Hold: ₱<?= number_format($r['unpaid_balance'], 2) ?>
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php
                                    $badge = match($r['status']) {
                                        'Released'         => 'bg-success-subtle text-success border border-success-subtle',
                                        'Ready for Pickup' => 'bg-info-subtle text-info-emphasis border border-info-subtle',
                                        'Rejected'         => 'bg-danger-subtle text-danger border border-danger-subtle',
                                        default            => 'bg-gold-tint border border-warning-subtle',
                                    };
                                ?>
                                <span class="badge rounded-pill <?= $badge ?>"><?= esc($r['status']) ?></span>
                            </td>
                            <td class="text-end">
                                <button type="button" class="btn btn-sm btn-primary"
                                        data-bs-toggle="modal"
                                        data-bs-target="#processDocModal<?= $r['id'] ?>">
                                    Manage
                                </button>

                                <!-- Process & Release Modal -->
                                <div class="modal fade text-start" id="processDocModal<?= $r['id'] ?>" tabindex="-1">
                                    <div class="modal-dialog">
                                        <form action="<?= site_url('document-requests/status/' . $r['id']) ?>" method="post" class="modal-content border-0 shadow">
                                            <?= csrf_field() ?>
                                            <div class="modal-header">
                                                <h6 class="modal-title fw-bold">Process <?= esc($r['request_no']) ?></h6>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <?php if (! $isCleared): ?>
                                                    <div class="alert alert-danger border-0 small py-2 mb-3">
                                                        <i class="bi bi-exclamation-triangle-fill me-1"></i>
                                                        <strong>Financial Hold:</strong> Student has an unpaid balance of <strong>₱<?= number_format($r['unpaid_balance'], 2) ?></strong>. Releasing is locked until settled in Accounting.
                                                    </div>
                                                <?php endif; ?>

                                                <div class="mb-3">
                                                    <label class="form-label small fw-semibold">Update Request Status *</label>
                                                    <select name="status" class="form-select" required>
                                                        <?php foreach (['Pending Verification', 'Processing', 'Ready for Pickup', 'Released', 'Rejected'] as $st): ?>
                                                            <option value="<?= $st ?>"
                                                                    <?= $r['status'] === $st ? 'selected' : '' ?>
                                                                    <?= ($st === 'Released' && ! $isCleared) ? 'disabled' : '' ?>>
                                                                <?= $st ?><?= ($st === 'Released' && ! $isCleared) ? ' (Blocked — Unsettled Balance)' : '' ?>
                                                            </option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>

                                                <div class="mb-2">
                                                    <label class="form-label small fw-semibold">Registrar Remarks / Pickup Instructions</label>
                                                    <input type="text" name="registrar_remarks" class="form-control"
                                                           placeholder="e.g., Claim at Window 2, or Settle balance first"
                                                           value="<?= esc($r['registrar_remarks'] ?? '') ?>">
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Close</button>
                                                <button type="submit" class="btn btn-primary">Save Update</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>