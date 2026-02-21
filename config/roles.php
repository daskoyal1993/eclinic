<?php
return [

    'admin' => [
        ['name' => 'Dashboard', 'route' => '/dashboard'],
        ['name' => 'Manage Users', 'route' => '/users'],
        ['name' => 'Approve Medications', 'route' => '/prescriptions'],
    ],

    'doctor' => [
        ['name' => 'Dashboard', 'route' => '/dashboard'],
        ['name' => 'Patient Questions', 'route' => '/questions'],
        ['name' => 'Prescriptions', 'route' => '/prescriptions'],
    ],

    'user' => [
        ['name' => 'Dashboard', 'route' => '/dashboard'],
        ['name' => 'My Profile', 'route' => '/profile'],
        ['name' => 'Submit Question', 'route' => '/questions/create'],
        ['name' => 'My Prescriptions', 'route' => '/my-prescriptions'],
    ],

];
