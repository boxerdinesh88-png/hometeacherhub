<?php

// A role ticks menu x action, saved as "teachers.list". Full admins (users.role = admin) can do everything.
// Creating, editing and deleting staff or roles always needs a full admin, or a staff member could promote themselves.
return [
    'actions' => ['show' => 'Show', 'create' => 'Create', 'list' => 'List', 'view' => 'View', 'edit' => 'Edit', 'delete' => 'Delete'],
    'menus' => [
        'dashboard' => 'Dashboard',
        'recent_logins' => 'Recent Logins',
        'my_clients' => 'My Clients',
        'previous_clients' => 'Previous Clients',
        'active_clients' => 'Active Clients',
        'teachers' => 'Teachers',
        'enquiries' => 'Enquiries',
        'staff' => 'Staff Management',
        'transactions' => 'Transactions',
        'payment_verification' => 'Payment Verification',
    ],
];
