<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dispensation extends Model
{
    use HasFactory;

    /**
     * Atribut yang dapat diisi secara massal.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'student_name',
        'student_class',
        'guardian_id',
        'picket_teacher_id',
        'dispensation_date',
        'dispensation_time',
        'reason',
        'guardian_status',
        'picket_teacher_status',
        'final_status',
        'rejection_reason',
        'pdf_path',
        'token', // Token untuk tracking
    ];

    /**
     * Mendapatkan data wali kelas yang terkait dengan dispensasi.
     */
    public function guardian()
    {
        return $this->belongsTo(User::class, 'guardian_id');
    }

    /**
     * Mendapatkan data guru piket yang terkait dengan dispensasi.
     */
    public function picketTeacher()
    {
        return $this->belongsTo(User::class, 'picket_teacher_id');
    }
}

