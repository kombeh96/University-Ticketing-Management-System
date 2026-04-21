<?php

require_once __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class');
$kernel->bootstrap();

echo "=== SUPER ADMIN TICKET PERMISSIONS DEBUG ===\n\n";

// Get super admin user
$superAdmin = \Modules\Auth\Models\User::where('user_type', 'super_admin')->first();
if (!$superAdmin) {
    echo "No super admin user found!\n";
    exit;
}

echo "Super Admin User:\n";
echo "  - ID: " . $superAdmin->id . "\n";
echo "  - Name: " . $superAdmin->name . "\n";
echo "  - Email: " . $superAdmin->email . "\n";
echo "  - User Type: " . $superAdmin->user_type . "\n";
echo "  - Is Active: " . ($superAdmin->is_active ? 'YES' : 'NO') . "\n\n";

// Get super admin role
$superAdminRole = \Modules\Auth\Models\Role::where('name', 'super_admin')->first();
if ($superAdminRole) {
    echo "Super Admin Role: " . $superAdminRole->display_name . "\n";
    echo "Role Permissions: " . $superAdminRole->permissions->count() . "\n";
    
    echo "\nPermissions:\n";
    foreach ($superAdminRole->permissions as $permission) {
        echo "  - " . $permission->name . " (" . $permission->display_name . ")\n";
    }
} else {
    echo "Super admin role not found!\n";
}

echo "\n=== USER PERMISSION CHECKS ===\n";
echo "hasPermission('tickets.all'): " . ($superAdmin->hasPermission('tickets.all') ? 'YES' : 'NO') . "\n";
echo "hasPermission('tickets.view'): " . ($superAdmin->hasPermission('tickets.view') ? 'YES' : 'NO') . "\n";
echo "hasPermission('tickets.manage'): " . ($superAdmin->hasPermission('tickets.manage') ? 'YES' : 'NO') . "\n";
echo "hasPermission('tickets.assign'): " . ($superAdmin->hasPermission('tickets.assign') ? 'YES' : 'NO') . "\n";
echo "hasPermission('tickets.create'): " . ($superAdmin->hasPermission('tickets.create') ? 'YES' : 'NO') . "\n";
echo "hasPermission('tickets.edit'): " . ($superAdmin->hasPermission('tickets.edit') ? 'YES' : 'NO') . "\n";

echo "\n=== TICKET VISIBILITY LOGIC SIMULATION ===\n";

// Simulate the current logic
$filters = [];
if ($superAdmin->user_type === 'director') {
    $filters['department_director'] = $superAdmin->id();
    echo "Logic: Director - filtering by department_director\n";
} elseif ($superAdmin->user_type === 'staff' || $superAdmin->user_type === 'faculty') {
    $filters['assigned_or_created'] = $superAdmin->id();
    echo "Logic: Staff/Faculty - filtering by assigned_or_created\n";
} elseif (!$superAdmin->hasPermission('tickets.all')) {
    if ($superAdmin->hasPermission('tickets.assign')) {
        $filters['assigned_or_created'] = $superAdmin->id();
        echo "Logic: Manager with assign permission - filtering by assigned_or_created\n";
    } else {
        $filters['assigned_or_created'] = $superAdmin->id();
        echo "Logic: Regular user - filtering by assigned_or_created\n";
    }
} else {
    echo "Logic: User has tickets.all permission - NO FILTERING\n";
}

echo "Applied Filters: " . json_encode($filters) . "\n";

echo "\n=== CURRENT TICKETS COUNT ===\n";

// Test current filtering
$totalTickets = \Modules\Ticket\Models\Ticket::count();
echo "Total tickets in system: " . $totalTickets . "\n";

// Test with current logic
$ticketService = new \Modules\Ticket\Services\TicketService();
$filteredTickets = $ticketService->getTickets($filters, 1000);
echo "Tickets super admin can currently see: " . $filteredTickets->count() . "\n";

if ($filteredTickets->count() < $totalTickets) {
    echo "ISSUE: Super admin is NOT seeing all tickets!\n";
} else {
    echo "GOOD: Super admin can see all tickets!\n";
}

echo "\n=== DEBUG COMPLETE ===\n";
