<?php

return [
    'modules' => [
        'Core',
        'Auth',
        'Master',
        'Inventory',
        'Sales',
        'Purchasing',
        'Finance',
        'Reporting',
    ],

    'queues' => [
        'default',
        'emails',
        'reports',
        'imports',
        'exports',
        'heavy-jobs',
        'notifications',
        'integrations',
    ],
];
