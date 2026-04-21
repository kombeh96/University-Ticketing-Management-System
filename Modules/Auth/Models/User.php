<?php

namespace Modules\Auth\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Modules\Department\Models\Department;
use Modules\Ticket\Models\Ticket;
use App\Models\Role;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'user_type',
        'student_id',
        'employee_id',
        'department',
        'position',
        'hire_date',
        'employment_status',
        'department_id',
        'phone',
        'avatar',
        'is_active',
        'last_login_at',
        'last_login_ip',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_active' => 'boolean',
        'last_login_at' => 'datetime',
        'hire_date' => 'date',
    ];

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function roles()
    {
        return $this->belongsToMany(Role::class, 'role_user');
    }

    public function tickets()
    {
        return $this->hasMany(Ticket::class, 'user_id');
    }

    public function assignedTickets()
    {
        return $this->hasMany(Ticket::class, 'assigned_to');
    }

    public function hasRole($roleName)
    {
        return $this->roles()->where('name', $roleName)->exists();
    }

    public function hasPermission($permission)
    {
        return $this->roles()->whereHas('permissions', function ($query) use ($permission) {
            $query->where('name', $permission);
        })->exists();
    }

    public function isStudent()
    {
        return $this->user_type === 'student';
    }

    public function isStaff()
    {
        return in_array($this->user_type, ['staff', 'faculty', 'admin', 'super_admin']);
    }

    public function isFaculty()
    {
        return $this->user_type === 'faculty';
    }

    public function isDirector()
    {
        return $this->user_type === 'director';
    }

    public function isSupportOfficer()
    {
        return $this->hasRole('support_officer');
    }

    public function isDepartmentManager()
    {
        return $this->hasRole('department_manager');
    }

    public function isAdmin()
    {
        return in_array($this->user_type, ['admin', 'super_admin']);
    }

    public function isSuperAdmin()
    {
        return $this->user_type === 'super_admin';
    }

    public function getUserTypeLabelAttribute()
    {
        return [
            'student' => 'Student',
            'staff' => 'Staff',
            'faculty' => 'Faculty',
            'director' => 'Director',
            'admin' => 'Administrator',
            'super_admin' => 'Super Administrator',
        ][$this->user_type] ?? 'Unknown';
    }

    public function getUserTypeColorAttribute()
    {
        return [
            'student' => 'bg-blue-100 text-blue-800 dark:bg-blue-900/20 dark:text-blue-400',
            'staff' => 'bg-green-100 text-green-800 dark:bg-green-900/20 dark:text-green-400',
            'faculty' => 'bg-purple-100 text-purple-800 dark:bg-purple-900/20 dark:text-purple-400',
            'director' => 'bg-orange-100 text-orange-800 dark:bg-orange-900/20 dark:text-orange-400',
            'admin' => 'bg-red-100 text-red-800 dark:bg-red-900/20 dark:text-red-400',
            'super_admin' => 'bg-gray-100 text-gray-800 dark:bg-gray-900/20 dark:text-gray-400',
        ][$this->user_type] ?? 'bg-gray-100 text-gray-800 dark:bg-gray-900/20 dark:text-gray-400';
    }

    public function getEmploymentStatusLabelAttribute()
    {
        return [
            'active' => 'Active',
            'inactive' => 'Inactive',
            'terminated' => 'Terminated',
            'retired' => 'Retired',
        ][$this->employment_status] ?? 'Unknown';
    }

    public function getEmploymentStatusColorAttribute()
    {
        return [
            'active' => 'bg-green-100 text-green-800',
            'inactive' => 'bg-yellow-100 text-yellow-800',
            'terminated' => 'bg-red-100 text-red-800',
            'retired' => 'bg-gray-100 text-gray-800',
        ][$this->employment_status] ?? 'bg-gray-100 text-gray-800';
    }

    /**
     * Find department director or manager for notifications
     */
    public static function findDepartmentDirector($department)
    {
        return self::where('department', $department)
                   ->where(function($query) {
                       $query->where('user_type', 'director')
                             ->orWhere('user_type', 'faculty');
                   })
                   ->where('employment_status', 'active')
                   ->where('is_active', true)
                   ->first();
    }

    /**
     * Find all active staff in a department for assignment
     */
    public static function findDepartmentStaff($department)
    {
        return self::where(function($query) use ($department) {
                        $query->where('department', $department)
                              ->orWhere('department_id', $department);
                    })
                   ->where('user_type', 'staff')
                   ->where('employment_status', 'active')
                   ->where('is_active', true)
                   ->get();
    }

    /**
     * Check if user can manage department tickets
     */
    public function canManageDepartmentTickets($department = null)
    {
        $targetDepartment = $department ?: $this->department;
        
        // Super admins should not manage specific department tickets
        if ($this->isSuperAdmin()) {
            return false;
        }
        
        return ($this->isDirector() || $this->isFaculty()) && 
               $this->department === $targetDepartment &&
               $this->employment_status === 'active' &&
               $this->is_active;
    }

    /**
     * Check if user can assign tickets globally (super admin capability)
     */
    public function canAssignTicketsGlobally()
    {
        return $this->isSuperAdmin() && $this->is_active;
    }
}
