<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExamReportTask extends Model
{
    use HasFactory;
    protected $table = 'exam_report_tasks';
    protected $guarded = ['id'];
    public function exam()
    {
        return $this->belongsTo(Exam::class);
    }

}
