<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Official Receipt — <?= esc($payment['or_number']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; color: #18181B; background: #F4F4F5; font-size: 13px; }
        .receipt-box { max-width: 660px; margin: 28px auto; background: #FFF; padding: 34px 40px; border-top: 5px solid #800000; border-bottom: 4px solid #F59E0B; box-shadow: 0 8px 24px rgba(0,0,0,0.08); }
        .or-tag { color: #800000; font-weight: 800; font-size: 18px; }
        @media print {
            body { background: #FFF; }
            .receipt-box { margin: 0; box-shadow: none; max-width: 100%; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body>
    <div class="text-center mt-3 no-print">
        <button onclick="window.print()" class="btn btn-sm text-white fw-semibold px-4" style="background:#800000;">Print Official Receipt</button>
        <button onclick="window.close()" class="btn btn-sm btn-light border px-3">Close</button>
    </div>

    <div class="receipt-box">
        <div class="d-flex justify-content-between align-items-start border-bottom pb-3 mb-3">
            <div>
                <div class="fw-bold fs-5" style="color:#800000;">AimeeSystem Academic Institution</div>
                <div class="text-muted small">Finance & Cashiering Office</div>
            </div>
            <div class="text-end">
                <div class="text-uppercase text-muted" style="font-size: 10px; letter-spacing: 0.08em;">Official Receipt</div>
                <div class="or-tag"><?= esc($payment['or_number']) ?></div>
                <div class="text-muted small">Date: <?= date('M d, Y', strtotime($payment['payment_date'])) ?></div>
            </div>
        </div>

        <table class="table table-sm table-borderless mb-3">
            <tr>
                <td class="text-muted" style="width: 30%;">Received From:</td>
                <td class="fw-bold"><?= esc(strtoupper($payment['last_name'] . ', ' . $payment['first_name'])) ?> (<?= esc($payment['student_no']) ?>)</td>
            </tr>
            <tr>
                <td class="text-muted">Level & Term:</td>
                <td><?= esc($payment['level_name']) ?><?= ! empty($payment['program_code']) ? ' (' . esc($payment['program_code']) . ')' : '' ?> • SY <?= esc($payment['school_year']) ?> (<?= esc($payment['semester']) ?>)</td>
            </tr>
            <tr>
                <td class="text-muted">Enrollment Ref:</td>
                <td><?= esc($payment['enrollment_no']) ?></td>
            </tr>
            <tr>
                <td class="text-muted">Payment Method:</td>
                <td><?= esc($payment['payment_method']) ?><?= ! empty($payment['reference_no']) ? ' • Ref: ' . esc($payment['reference_no']) : '' ?></td>
            </tr>
        </table>

        <div class="p-3 rounded-3 mb-3 d-flex justify-content-between align-items-center" style="background:#FEF3C7; border:1px solid #F59E0B;">
            <span class="fw-bold text-uppercase small" style="color:#78350F;">Amount Paid</span>
            <span class="fw-bold fs-4" style="color:#800000;">₱<?= number_format((float) $payment['amount_paid'], 2) ?></span>
        </div>

        <?php if ($assessment): ?>
            <div class="d-flex justify-content-between small text-muted border-top pt-2 mb-4">
                <span>Total Assessment: ₱<?= number_format((float) $assessment['total_amount'], 2) ?></span>
                <span>Cumulative Paid: ₱<?= number_format((float) $totalPaid, 2) ?></span>
                <span class="fw-bold text-dark">Remaining Balance: ₱<?= number_format(max(0, (float) $assessment['total_amount'] - (float) $totalPaid), 2) ?></span>
            </div>
        <?php endif; ?>

        <div class="d-flex justify-content-between align-items-end pt-3">
            <div class="text-muted" style="font-size: 11px;">System-generated receipt • AimeeSystem</div>
            <div class="text-center" style="width: 200px;">
                <div class="fw-semibold small border-bottom pb-1"><?= esc($payment['cashier_name'] ?? 'Authorized Cashier') ?></div>
                <div class="text-muted" style="font-size: 11px;">Cashier / Finance Officer</div>
            </div>
        </div>
    </div>
</body>
</html>