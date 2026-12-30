<?php

namespace App\Models;

use App\Enums\AttendanceStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** One student's line in a report. */
class Attendance extends Model
{
    protected $fillable = ['report_id', 'student_id', 'status', 'hizb', 'surah', 'remark'];

    protected function casts(): array
    {
        return ['status' => AttendanceStatus::class, 'hizb' => 'integer'];
    }

    public function report(): BelongsTo
    {
        return $this->belongsTo(Report::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }
}
