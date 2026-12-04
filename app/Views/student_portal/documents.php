<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h5 class="fw-bold mb-1" style="letter-spacing: -0.02em;">Online Document Request</h5>
        <p class="text-muted small mb-0">Request your Copy of Grades, TOR, Diploma, or Certifications and upload proof of payment.</p>
    </div>

    <div>
        <?php if ($unpaidBalance > 0): ?>
            <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-3 py-2">
                <i class="bi bi-exclamation-circle me-1"></i> Unsettled Balance: ₱<?= number_format($unpaidBalance, 2) ?>
            </span>
        <?php else: ?>
            <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2">
                <i class="bi bi-check-circle me-1"></i> Financially Cleared
            </span>
        <?php endif; ?>
    </div>
</div>

<?php if ($unpaidBalance > 0): ?>
    <div class="alert alert-warning border-0 shadow-sm small rounded-3 mb-4">
        <i class="bi bi-info-circle-fill me-2"></i>
        <strong>Clearance Notice:</strong> You currently have an unsettled tuition balance of <strong>₱<?= number_format($unpaidBalance, 2) ?></strong>. You may submit a request now, but the Registrar can only <strong>release</strong> your document once your account balance is fully settled.
    </div>
<?php endif; ?>

<div class="row g-4">
    <!-- Request Form -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <span class="fw-bold small">Submit New Request</span>
            </div>
            <div class="card-body p-4">
                <?php if (empty($enrollments)): ?>
                    <div class="text-center py-4">
                        <div class="p-3 rounded-circle bg-brand-tint d-inline-flex mb-3">
                            <i class="bi bi-journal-x fs-4"></i>
                        </div>
                        <h6 class="fw-bold small">No Enrollment Record Found</h6>
                        <p class="text-muted small mb-0">
                            Document requests are only available once you have at least one active or past enrollment record on file.
                        </p>
                    </div>
                <?php else: ?>
                    <form action="<?= site_url('my-documents/store') ?>" method="post" enctype="multipart/form-data">
                        <?= csrf_field() ?>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Academic Term / Record *</label>
                            <select name="enrollment_id" class="form-select" required>
                                <?php foreach ($enrollments as $enr): ?>
                                    <option value="<?= $enr['id'] ?>" <?= old('enrollment_id') == $enr['id'] ? 'selected' : '' ?>>
                                        <?= esc("SY {$enr['school_year']} — {$enr['semester']} ({$enr['level_name']})") ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="form-text">Only terms with your enrollment record are listed.</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Document Type *</label>
                            <select name="document_type" class="form-select" required>
                                <option value="Copy of Grades">Copy of Grades</option>
                                <option value="Transcript of Records (TOR)">Transcript of Records (TOR)</option>
                                <option value="Diploma">Diploma</option>
                                <option value="Certificate of Enrollment">Certificate of Enrollment</option>
                                <option value="Good Moral Certificate">Good Moral Certificate</option>
                            </select>
                        </div>

                        <div class="row g-2 mb-3">
                            <div class="col-8">
                                <label class="form-label small fw-semibold">Purpose *</label>
                                <input type="text" name="purpose" class="form-control" placeholder="e.g., Scholarship, Employment" value="<?= old('purpose') ?>" required>
                            </div>
                            <div class="col-4">
                                <label class="form-label small fw-semibold">Copies *</label>
                                <input type="number" name="copies" class="form-control" min="1" max="10" value="<?= old('copies', 1) ?>" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Payment Reference / OR No. <span class="text-muted">(Optional)</span></label>
                            <input type="text" name="payment_ref_no" class="form-control" placeholder="e.g., GCash Ref or OR#" value="<?= old('payment_ref_no') ?>">
                        </div>

                        <div class="mb-4">
                            <label class="form-label small fw-semibold">Upload Proof of Payment * <span class="text-muted">(JPG, PNG, PDF)</span></label>
                            <input type="file" name="proof_of_payment" class="form-control" accept="image/png,image/jpeg,image/webp,application/pdf" required>
                            <div class="form-text">Upload a clear screenshot or receipt of your document fee payment (Max 4MB).</div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-send me-1"></i> Submit Document Request
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
<!-- Request History -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <span class="fw-bold small">My Request History</span>
            </div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Request No.</th>
                            <th>Document & Term</th>
                            <th>Clearance Progress</th>
                            <th>Status</th>
                            <th>Remarks</th>
                            <th class="text-end">Slip</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($requests)): ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted py-5 small">
                                    No document requests submitted yet.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php
                                $pill = static fn(string $s) => match ($s) {
                                    'Approved' => 'bg-success-subtle text-success border border-success-subtle',
                                    'Hold'     => 'bg-danger-subtle text-danger border border-danger-subtle',
                                    default    => 'bg-gold-tint border border-warning-subtle',
                                };
                            ?>
                            <?php foreach ($requests as $r): ?>
                                <tr>
                                    <td>
                                        <div class="fw-bold text-brand small"><?= esc($r['request_no']) ?></div>
                                        <div class="text-muted" style="font-size: 0.72rem;"><?= date('M d, Y', strtotime($r['created_at'])) ?></div>
                                    </td>
                                    <td>
                                        <div class="fw-semibold small"><?= esc($r['document_type']) ?> <span class="text-muted">(x<?= esc($r['copies']) ?>)</span></div>
                                        <div class="text-muted" style="font-size: 0.74rem;">
                                            <?= ! empty($r['school_year']) ? esc("SY {$r['school_year']} • {$r['semester']}") : '' ?>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex flex-wrap gap-1">
                                            <span class="badge <?= $pill($r['teacher_clearance'] ?? 'Pending') ?>" style="font-size: 0.68rem;">Teacher: <?= esc($r['teacher_clearance'] ?? 'Pending') ?></span>
                                            <span class="badge <?= $pill($r['accounting_clearance'] ?? 'Pending') ?>" style="font-size: 0.68rem;">Acct: <?= esc($r['accounting_clearance'] ?? 'Pending') ?></span>
                                            <span class="badge <?= $pill($r['registrar_clearance'] ?? 'Pending') ?>" style="font-size: 0.68rem;">Reg: <?= esc($r['registrar_clearance'] ?? 'Pending') ?></span>
                                        </div>
                                    </td>
                                    <td>
                                        <?php
                                            $badge = match($r['status']) {
                                                'Released'         => 'bg-success-subtle text-success border border-success-subtle',
                                                'Ready for Pickup' => 'bg-info-subtle text-info-emphasis border border-info-subtle',
                                                'Rejected'         => 'bg-danger-subtle text-danger border border-danger-subtle',
                                                default            => 'bg-light text-dark border',
                                            };
                                        ?>
                                        <span class="badge rounded-pill <?= $badge ?>"><?= esc($r['status']) ?></span>
                                    </td>
                                    <td class="small text-muted">
                                        <?= esc($r['registrar_remarks'] ?: ($r['accounting_remarks'] ?: ($r['teacher_remarks'] ?: '—'))) ?>
                                    </td>
                                    <td class="text-end">
                                        <a href="<?= site_url('print/clearance/' . $r['id']) ?>" target="_blank" class="btn btn-sm btn-light border">
                                            <i class="bi bi-printer text-brand me-1"></i> Slip
                                        </a>
                                    </td>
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