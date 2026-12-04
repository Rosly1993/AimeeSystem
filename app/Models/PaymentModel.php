<?php

namespace App\Models;

use CodeIgniter\Model;

class PaymentModel extends Model
{
    protected $table         = 'payments';
    protected $primaryKey    = 'id';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'or_number',
        'enrollment_id',
        'amount_paid',
        'payment_method',
        'reference_no',
        'payment_date',
        'remarks',
        'received_by',
    ];

    public function generateOrNumber(): string
    {
        $prefix = 'OR-' . date('Y') . '-';
        $count  = $this->like('or_number', $prefix, 'after')->countAllResults() + 1;
        return sprintf('%s%06d', $prefix, $count);
    }

    public function getTotalPaidByEnrollment(int $enrollmentId): float
    {
        $row = $this->selectSum('amount_paid')
            ->where('enrollment_id', $enrollmentId)
            ->first();

        return (float) ($row['amount_paid'] ?? 0);
    }
}