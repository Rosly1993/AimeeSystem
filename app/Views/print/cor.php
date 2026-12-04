<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Certificate of Registration — <?= esc($enrollment['enrollment_no']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; color: #18181B; background: #F4F4F5; font-size: 12.5px; }
        .sheet { max-width: 820px; margin: 24px auto; background: #FFF; padding: 36px 42px; border-top: 5px solid #800000; box-shadow: 0 8px 24px rgba(0,0,0,0.08); }
        .school-title { color: #800000; font-weight: 800; letter-spacing: -0.02em; font-size: 20px; }
        .doc-badge { background: #FEF3C7; color: #78350F; border: 1px solid #F59E0B; font-weight: 700; padding: 4px 12px; border-radius: 4px; font-size: 11px; letter-spacing: 0.05em; }
        .tbl-cor th { background: #800000 !important; color: #FFF !important; font-size: 11px; text-transform: uppercase; letter-spacing: 0.04em; }
        .sig-line { border-top: 1px solid #52525B; width: 210px; margin: 38px auto 4px; }
        @media print {
            body { background: #FFF; }
            .sheet { margin: 0; padding: 12px; box-shadow: none; max-width: 100%; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body>
    <div class="text-center mt-3 no-print">
        <button onclick="window.print()" class="btn btn-sm text-white fw-semibold px-4" style="background:#800000;">Print / Save as PDF</button>
        <button onclick="window.close()" class="btn btn-sm btn-light border px-3">Close</button>
    </div>

    <div class="sheet">
        <div class="d-flex justify-content-between align-items-start border-bottom pb-3 mb-3">
            <div>
                <div class="school-title">AimeeSystem Academic Institution</div>
                <div class="text-muted small">Office of the Campus Registrar • Official Enrollment Record</div>
            </div>
            <div class="text-end">
                <div class="doc-badge mb-1">CERTIFICATE OF REGISTRATION</div>
                <div class="fw-bold small"><?= esc($enrollment['enrollment_no']) ?></div>
            </div>
        </div>

        <!-- Student Details Grid -->
        <table class="table table-sm table-bordered mb-3">
            <tr>
                <th class="bg-light" style="width: 18%;">Student No.</th>
                <td class="fw-bold" style="width: 32%;"><?= esc($enrollment['student_no']) ?></td>
                <th class="bg-light" style="width: 18%;">School Year</th>
                <td style="width: 32%;"><?= esc($enrollment['school_year']) ?> • <?= esc($enrollment['semester']) ?></td>
            </tr>
            <tr>
                <th class="bg-light">Full Name</th>
                <td class="fw-bold"><?= esc(strtoupper($enrollment['last_name'] . ', ' . $enrollment['first_name'] . ' ' . ($enrollment['middle_name'] ?? ''))) ?></td>
                <th class="bg-light">Level / Program</th>
                <td><?= esc($enrollment['level_name']) ?><?= ! empty($enrollment['program_code']) ? ' (' . esc($enrollment['program_code']) . ')' : '' ?></td>
            </tr>
            <tr>
                <th class="bg-light">Classification</th>
                <td><?= esc($enrollment['enrollment_type']) ?></td>
                <th class="bg-light">Status</th>
                <td class="fw-bold"><?= esc(strtoupper($enrollment['status'])) ?></td>
            </tr>
        </table>

        <!-- Tagged Subjects Table -->
        <table class="table table-sm table-bordered tbl-cor mb-3">
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Subject Title</th>
                    <th class="text-center">Units</th>
                    <th>Schedule</th>
                    <th>Room</th>
                    <th>Instructor</th>
                </tr>
            </thead>
            <tbody>
                <?php $totalUnits = 0.0; ?>
                <?php if (empty($subjects)): ?>
                    <tr><td colspan="6" class="text-center text-muted py-3">No subjects tagged yet.</td></tr>
                <?php else: ?>
                    <?php foreach ($subjects as $s): ?>
                        <?php $totalUnits += (float) $s['units']; ?>
                        <tr>
                            <td class="fw-bold"><?= esc($s['subject_code']) ?></td>
                            <td><?= esc($s['subject_name']) ?></td>
                            <td class="text-center"><?= number_format((float) $s['units'], 1) ?></td>
                            <td><?= esc($s['schedule'] ?: 'TBA') ?></td>
                            <td><?= esc($s['room_code'] ?? ($s['room'] ?? 'TBA')) ?></td>
                            <td><?= esc($s['teacher_name'] ?? 'TBA') ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
            <tfoot>
                <tr class="fw-bold bg-light">
                    <td colspan="2" class="text-end">Total Academic Units:</td>
                    <td class="text-center"><?= number_format($totalUnits, 1) ?></td>
                    <td colspan="3"></td>
                </tr>
            </tfoot>
        </table>

        <!-- Assessment Summary -->
        <div class="row g-3 align-items-center mb-4">
            <div class="col-7">
                <?php if ($assessment): ?>
                    <table class="table table-sm table-bordered mb-0">
                        <tr><th class="bg-light">Tuition Fee</th><td class="text-end">₱<?= number_format((float) $assessment['tuition_fee'], 2) ?></td></tr>
                        <tr><th class="bg-light">Miscellaneous & Other Fees</th><td class="text-end">₱<?= number_format((float) $assessment['misc_fee'] + (float) $assessment['other_fees'], 2) ?></td></tr>
                        <tr><th class="bg-light">Discount / Scholarship</th><td class="text-end text-success">-₱<?= number_format((float) $assessment['discount_amount'], 2) ?></td></tr>
                        <tr class="fw-bold"><th class="bg-light">Total Net Assessment</th><td class="text-end">₱<?= number_format((float) $assessment['total_amount'], 2) ?></td></tr>
                        <tr><th class="bg-light">Total Amount Paid</th><td class="text-end">₱<?= number_format((float) $totalPaid, 2) ?></td></tr>
                        <tr class="fw-bold"><th class="bg-light">Remaining Balance</th><td class="text-end">₱<?= number_format(max(0, (float) $assessment['total_amount'] - (float) $totalPaid), 2) ?></td></tr>
                    </table>
                <?php else: ?>
                    <div class="border rounded p-3 text-muted small">Tuition assessment not yet finalized by Accounting.</div>
                <?php endif; ?>
            </div>
            <div class="col-5 text-center">
                <div class="sig-line"></div>
                <div class="fw-bold small">Campus Registrar</div>
                <div class="text-muted" style="font-size: 11px;">Printed on <?= date('M d, Y h:i A') ?></div>
            </div>
        </div>
    </div>
</body>
</html>