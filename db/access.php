<?php

# Defines capabilities like 'manage'

$capabilities = [
    'local/oa_locations:manage' => [
        'captype' => 'write',
        'contextlevel' => CONTEXT_SYSTEM,
        'archetypes' => [
            'manager' => CAP_ALLOW
        ]
    ]
];
