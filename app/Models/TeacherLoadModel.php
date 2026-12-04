<?php

namespace App\Models;

use CodeIgniter\Model;

class TeacherLoadModel extends Model
{
    protected $table         = 'teacher_loads';
    protected $primaryKey    = 'id';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'academic_year_id',
        'subject_id',
        'teacher_id',
        'section_id',
        'room_id',
        'days',
        'start_time',
        'end_time',
        'schedule',
        'room',
    ];

    public function getLoadsWithDetails(?int $academicYearId = null, ?int $teacherId = null)
    {
        $builder = $this->select('
                teacher_loads.*,
                academic_years.school_year,
                academic_years.semester,
                subjects.subject_code,
                subjects.subject_name,
                subjects.units,
                subjects.grade_level_id,
                subjects.program_id,
                grade_levels.department,
                grade_levels.level_name,
                programs.code AS program_code,
                users.full_name AS teacher_name,
                sections.section_name,
                rooms.room_code,
                rooms.room_name
            ')
            ->join('academic_years', 'academic_years.id = teacher_loads.academic_year_id')
            ->join('subjects', 'subjects.id = teacher_loads.subject_id')
            ->join('grade_levels', 'grade_levels.id = subjects.grade_level_id')
            ->join('programs', 'programs.id = subjects.program_id', 'left')
            ->join('users', 'users.id = teacher_loads.teacher_id', 'left')
            ->join('sections', 'sections.id = teacher_loads.section_id', 'left')
            ->join('rooms', 'rooms.id = teacher_loads.room_id', 'left')
            ->orderBy('teacher_loads.id', 'DESC');

        if ($academicYearId) {
            $builder->where('teacher_loads.academic_year_id', $academicYearId);
        }

        if ($teacherId) {
            $builder->where('teacher_loads.teacher_id', $teacherId);
        }

        return $builder->findAll();
    }

    /**
     * Expand schedule codes (e.g., "MWF", "TTH", "M-F", "SAT") into individual day tokens.
     */
    public static function expandDays(?string $days): array
    {
        $days = strtoupper(trim((string) $days));
        if ($days === '') {
            return [];
        }

        return match ($days) {
            'M-F'   => ['M', 'T', 'W', 'TH', 'F'],
            'MWF'   => ['M', 'W', 'F'],
            'TTH'   => ['T', 'TH'],
            'MW'    => ['M', 'W'],
            'WF'    => ['W', 'F'],
            'SAT'   => ['SAT'],
            'M'     => ['M'],
            'T'     => ['T'],
            'W'     => ['W'],
            'TH'    => ['TH'],
            'F'     => ['F'],
            default => array_filter(array_map('trim', explode(',', $days))),
        };
    }

    /**
     * Find all existing loads in a term that overlap with the given days & time window.
     */
    public function findOverlappingLoads(int $academicYearId, string $days, string $startTime, string $endTime): array
    {
        $targetDays = self::expandDays($days);
        if (empty($targetDays)) {
            return [];
        }

        $candidates = $this->select('
                teacher_loads.*,
                subjects.subject_code,
                subjects.subject_name,
                users.full_name AS teacher_name,
                rooms.room_code,
                rooms.room_name
            ')
            ->join('subjects', 'subjects.id = teacher_loads.subject_id')
            ->join('users', 'users.id = teacher_loads.teacher_id', 'left')
            ->join('rooms', 'rooms.id = teacher_loads.room_id', 'left')
            ->where('teacher_loads.academic_year_id', $academicYearId)
            ->where('teacher_loads.start_time IS NOT NULL')
            ->where('teacher_loads.end_time IS NOT NULL')
            ->where('teacher_loads.start_time <', $endTime)
            ->where('teacher_loads.end_time >', $startTime)
            ->findAll();

        $conflicts = [];
        foreach ($candidates as $row) {
            $existingDays = self::expandDays($row['days'] ?? '');
            if (! empty(array_intersect($targetDays, $existingDays))) {
                $conflicts[] = $row;
            }
        }

        return $conflicts;
    }
}