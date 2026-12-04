<?php

namespace App\Controllers;

use App\Models\EnrollmentModel;
use App\Models\PaymentModel;
use App\Models\StudentAssessmentModel;
use App\Models\StudentModel;

class ExportController extends BaseController
{
    public function students()
    {
        $students = (new StudentModel())->orderBy('last_name', 'ASC')->findAll();

        $rows = [['Student No.', 'LRN', 'Type', 'Last Name', 'First Name', 'Middle Name', 'Gender', 'Birth Date', 'Contact No.', 'Guardian Name', 'Guardian Contact', 'Previous School']];

        foreach ($students as $s) {
            $rows[] = [
                $s['student_no'],
                $s['lrn'] ?? '',
                $s['student_type'],
                $s['last_name'],
                $s['first_name'],
                $s['middle_name'] ?? '',
                $s['gender'],
                $s['birth_date'],
                $s['contact_no'] ?? '',
                $s['guardian_name'],
                $s['guardian_contact'],
                $s['previous_school'] ?? '',
            ];
        }

        return $this->streamCsv('AimeeSystem_Students_' . date('Y-m-d') . '.csv', $rows);
    }

    public function enrollments()
    {
        $enrollments = (new EnrollmentModel())->getEnrollmentsWithDetails()->findAll();

        $rows = [['Enrollment No.', 'Student No.', 'Full Name', 'School Year', 'Term/Semester', 'Department', 'Level', 'Strand/Course', 'Type', 'Status']];

        foreach ($enrollments as $e) {
            $rows[] = [
                $e['enrollment_no'],
                $e['student_no'],
                $e['last_name'] . ', ' . $e['first_name'],
                $e['school_year'],
                $e['semester'],
                $e['department'],
                $e['level_name'],
                $e['program_code'] ?? 'N/A',
                $e['enrollment_type'],
                $e['status'],
            ];
        }

        return $this->streamCsv('AimeeSystem_Enrollments_' . date('Y-m-d') . '.csv', $rows);
    }

    public function balances()
    {
        $enrollments     = (new EnrollmentModel())->getEnrollmentsWithDetails()->where('enrollments.status !=', 'Cancelled')->findAll();
        $assessmentModel = new StudentAssessmentModel();
        $paymentModel    = new PaymentModel();

        $rows = [['Enrollment No.', 'Student No.', 'Full Name', 'Level', 'Term', 'Total Assessment', 'Total Paid', 'Remaining Balance', 'Status']];

        foreach ($enrollments as $enr) {
            $assessment  = $assessmentModel->where('enrollment_id', $enr['id'])->first();
            $totalBilled = $assessment ? (float) $assessment['total_amount'] : 0.0;
            $totalPaid   = $paymentModel->getTotalPaidByEnrollment((int) $enr['id']);
            $balance     = max(0, $totalBilled - $totalPaid);

            $rows[] = [
                $enr['enrollment_no'],
                $enr['student_no'],
                $enr['last_name'] . ', ' . $enr['first_name'],
                $enr['level_name'],
                $enr['school_year'] . ' ' . $enr['semester'],
                number_format($totalBilled, 2, '.', ''),
                number_format($totalPaid, 2, '.', ''),
                number_format($balance, 2, '.', ''),
                $enr['status'],
            ];
        }

        return $this->streamCsv('AimeeSystem_Balances_' . date('Y-m-d') . '.csv', $rows);
    }

    private function streamCsv(string $filename, array $rows)
    {
        $handle = fopen('php://temp', 'r+');
        // Add UTF-8 BOM so Excel opens special characters (like ₱ or ñ) cleanly
        fwrite($handle, "\xEF\xBB\xBF");

        foreach ($rows as $row) {
            fputcsv($handle, $row);
        }

        rewind($handle);
        $csvContent = stream_get_contents($handle);
        fclose($handle);

        return $this->response
            ->setHeader('Content-Type', 'text/csv; charset=UTF-8')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setBody($csvContent);
    }
}