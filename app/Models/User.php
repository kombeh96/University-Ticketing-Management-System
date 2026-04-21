<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'user_type',
        'student_id',
        'employee_id',
        'phone',
        'department',
        'position',
        'hire_date',
        'employment_status',
        'is_active',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function roles()
    {
        return $this->belongsToMany(Role::class, 'user_roles');
    }

    public function permissions()
    {
        return $this->belongsToMany(Permission::class, 'role_permissions', 'role_id', 'permission_id', 'user_roles', 'user_id', 'role_id');
    }

    public function hasRole($role)
    {
        if (is_string($role)) {
            return $this->roles->contains('name', $role);
        }
        return $this->roles->contains($role);
    }

    public function getPermissionsAttribute()
    {
        $permissions = [];
        foreach ($this->roles as $role) {
            foreach ($role->permissions as $permission) {
                $permissions[] = $permission;
            }
        }
        return collect($permissions)->unique('id');
    }

    public function hasPermission($permission)
    {
        // Super Admin has all permissions
        if ($this->hasRole('super_admin')) {
            return true;
        }
        
        foreach ($this->roles as $role) {
            if ($role->hasPermission($permission)) {
                return true;
            }
        }
        return false;
    }

    public function isSuperAdmin()
    {
        return $this->hasRole('super_admin');
    }

    public function isAdmin()
    {
        return $this->hasRole('admin') || $this->isSuperAdmin();
    }

    public function isManager()
    {
        return $this->hasRole('manager') || $this->isAdmin();
    }

    public function isAgent()
    {
        return $this->hasRole('agent') || $this->isManager();
    }

    // Helper methods for display
    public function getUserTypeColorAttribute()
    {
        $colors = [
            'student' => 'bg-purple-100 text-purple-800 dark:bg-purple-900/20 dark:text-purple-400',
            'staff' => 'bg-blue-100 text-blue-800 dark:bg-blue-900/20 dark:text-blue-400',
            'faculty' => 'bg-green-100 text-green-800 dark:bg-green-900/20 dark:text-green-400',
            'director' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/20 dark:text-yellow-400',
            'admin' => 'bg-red-100 text-red-800 dark:bg-red-900/20 dark:text-red-400',
            'super_admin' => 'bg-indigo-100 text-indigo-800 dark:bg-indigo-900/20 dark:text-indigo-400',
        ];

        return $colors[$this->user_type] ?? 'bg-gray-100 text-gray-800 dark:bg-gray-900/20 dark:text-gray-400';
    }

    public function getUserTypeLabelAttribute()
    {
        $labels = [
            'student' => 'Student',
            'staff' => 'Staff',
            'faculty' => 'Faculty',
            'director' => 'Director',
            'admin' => 'Administrator',
            'super_admin' => 'Super Administrator',
        ];

        return $labels[$this->user_type] ?? ucfirst($this->user_type);
    }

    public function getEmploymentStatusColorAttribute()
    {
        $colors = [
            'active' => 'bg-green-100 text-green-800 dark:bg-green-900/20 dark:text-green-400',
            'inactive' => 'bg-gray-100 text-gray-800 dark:bg-gray-900/20 dark:text-gray-400',
            'terminated' => 'bg-red-100 text-red-800 dark:bg-red-900/20 dark:text-red-400',
            'retired' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/20 dark:text-yellow-400',
        ];

        return $colors[$this->employment_status] ?? 'bg-gray-100 text-gray-800 dark:bg-gray-900/20 dark:text-gray-400';
    }

    public function getEmploymentStatusLabelAttribute()
    {
        $labels = [
            'active' => 'Active',
            'inactive' => 'Inactive',
            'terminated' => 'Terminated',
            'retired' => 'Retired',
        ];

        return $labels[$this->employment_status] ?? ucfirst($this->employment_status);
    }

    // Missing method for director check
    public function isDirector()
    {
        return $this->user_type === 'director';
    }

    /**
     * Find director's department using flexible matching
     */
    private function findDirectorDepartment($directorDepartmentField)
    {
        // Try exact match first
        $department = \Modules\Department\Models\Department::where('name', $directorDepartmentField)->first();
        if ($department) {
            return $department;
        }

        // Try partial match with keywords
        $keywords = explode(' ', $directorDepartmentField);
        foreach ($keywords as $keyword) {
            if (strlen($keyword) > 2) { // Only use meaningful keywords
                $department = \Modules\Department\Models\Department::where('name', 'LIKE', '%' . $keyword . '%')->first();
                if ($department) {
                    return $department;
                }
            }
        }

        // Special mappings for common variations
        $mappings = [
            'IT Department' => 'IT Department',
            'IT' => 'IT Department',
            'Human Resources' => 'Human Resources',
            'HR' => 'Human Resources',
            'Computer Science' => 'Computer Science',
            'CS' => 'Computer Science',
            'Business Administration' => 'Business Administration',
            'BA' => 'Business Administration',
            'Administration' => 'Administration',
            'Student Affairs' => 'Student Affairs',
            'Procurement' => 'Procurement',
            'Registry' => 'Records',
            'Audit' => 'Audit',
        ];

        if (isset($mappings[$directorDepartmentField])) {
            return \Modules\Department\Models\Department::where('name', $mappings[$directorDepartmentField])->first();
        }

        return null;
    }

    /**
     * Check if user can manage department tickets
     */
    public function canManageDepartmentTickets($department = null)
    {
        // Super admins should not manage specific department tickets
        if ($this->isSuperAdmin()) {
            return false;
        }
        
        // Use flexible department matching
        $directorDept = $this->findDirectorDepartment($this->department);
        $ticketDept = \Modules\Department\Models\Department::where('name', $department)->first();
        
        return ($this->isDirector() || $this->user_type === 'faculty') && 
               $directorDept && $ticketDept && $directorDept->id === $ticketDept->id &&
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

    /**
     * Find department director or manager for notifications
     */
    public static function findDepartmentDirector($department)
    {
        return self::where('department', $department)
                   ->where(function($query) {
                       $query->where('user_type', 'director')
                             ->orWhere('user_type', 'faculty') // Faculty can also be department heads
                             ->orWhere('user_type', 'staff');
                   })
                   ->where('is_active', true)
                   ->orderByRaw("FIELD(user_type, 'director', 'faculty', 'staff') ASC")
                   ->first();
    }

    /**
     * Find staff members for a specific department
     */
    public static function findDepartmentStaff(string $department)
    {
        return self::where('department', $department)
            ->where('is_active', true)
            ->whereIn('user_type', ['staff', 'faculty', 'director'])
            ->orderBy('name')
            ->get();
    }
}
