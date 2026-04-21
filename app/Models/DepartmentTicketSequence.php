<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Modules\Department\Models\Department;

class DepartmentTicketSequence extends Model
{
    use HasFactory;

    protected $fillable = [
        'department_id',
        'year',
        'sequence',
    ];

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public static function getNextSequence($departmentId, $year = null)
    {
        if ($year === null) {
            $year = date('Y');
        }

        $sequence = self::where('department_id', $departmentId)
            ->where('year', $year)
            ->lockForUpdate()
            ->first();

        if (!$sequence) {
            $sequence = self::create([
                'department_id' => $departmentId,
                'year' => $year,
                'sequence' => 1,
            ]);
        } else {
            $sequence->increment('sequence');
            $sequence->refresh();
        }

        return $sequence->sequence;
    }
}
