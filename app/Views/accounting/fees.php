<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="fw-bold mb-1">Tuition & Fee Schedules</h5>
        <p class="text-muted small mb-0">Configure flat-rate tuition for Daycare/Basic Ed or per-unit rates for College.</p>
    </div>
    <a href="<?= site_url('accounting') ?>" class="btn btn-sm btn-light border fw-semibold">Back to Balances</a>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header"><span class="fw-bold small">Set / Update Fee Rate</span></div>
            <div class="card-body p-4">
                <form action="<?= site_url('accounting/fees/store') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Grade / Year Level *</label>
                        <select name="grade_level_id" class="form-select" required>
                            <?php foreach ($gradeLevels as $gl): ?>
                                <option value="<?= $gl['id'] ?>"><?= esc("{$gl['department']} — {$gl['level_name']}") ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Program / Strand <span class="text-muted">(Optional override)</span></label>
                        <select name="program_id" class="form-select">
                            <option value="">-- Default for Entire Level --</option>
                            <?php foreach ($programs as $p): ?>
                                <option value="<?= $p['id'] ?>"><?= esc("{$p['code']} — {$p['name']}") ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Tuition Per Unit (₱) <span class="text-muted">(College)</span></label>
                        <input type="number" step="0.01" name="tuition_per_unit" class="form-control" value="0.00">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Flat Base Tuition (₱) <span class="text-muted">(Daycare/K-12)</span></label>
                        <input type="number" step="0.01" name="base_tuition" class="form-control" value="0.00">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Miscellaneous Fee (₱)</label>
                        <input type="number" step="0.01" name="misc_fee" class="form-control" value="0.00">
                    </div>
                    <div class="mb-4">
                        <label class="form-label small fw-semibold">Other / Lab Fees (₱)</label>
                        <input type="number" step="0.01" name="other_fees" class="form-control" value="0.00">
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Save Fee Schedule</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Level / Program</th>
                            <th>Per Unit</th>
                            <th>Base Tuition</th>
                            <th>Misc Fee</th>
                            <th>Other Fees</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($schedules as $s): ?>
                            <tr>
                                <td>
                                    <div class="fw-semibold small"><?= esc($s['level_name']) ?><?= $s['program_code'] ? " ({$s['program_code']})" : '' ?></div>
                                    <div class="text-muted" style="font-size: 0.72rem;"><?= esc($s['department']) ?></div>
                                </td>
                                <td class="small">₱<?= number_format($s['tuition_per_unit'], 2) ?></td>
                                <td class="small">₱<?= number_format($s['base_tuition'], 2) ?></td>
                                <td class="small">₱<?= number_format($s['misc_fee'], 2) ?></td>
                                <td class="small">₱<?= number_format($s['other_fees'], 2) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>