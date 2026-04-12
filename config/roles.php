<?php
return [

    'admin' => [
        ['name' => 'Dashboard', 'route' => 'dashboard'],
        ['name' => 'Manage Users', 'route' => 'users'],
        //['name' => 'Approve Medications', 'route' => '/prescriptions'],
    ],

    'doctor' => [
        ['name' => 'Dashboard', 'route' => 'dashboard'],
        ['name' => 'Patient Questions', 'route' => 'doctor.patients'],
        //['name' => 'Prescriptions', 'route' => '/doctor/prescriptions'],
    ],

    'user' => [
        ['name' => 'Dashboard', 'route' => 'dashboard'],
        ['name' => 'My Profile', 'route' => 'profile'],
        ['name' => 'Submit Question', 'route' => 'questions.create'],
        ['name' => 'My Questions', 'route' => 'my.questions'],
        ['name' => 'My Prescriptions', 'route' => 'my.prescriptions'],
    ],

];
