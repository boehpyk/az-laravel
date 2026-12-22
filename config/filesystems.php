<?php

// Framework default is storage/app/private; EventFiles/LinkFiles write to "public/..." on this disk.
return [
    'disks' => [
        'local' => [
            'driver' => 'local',
            'root' => storage_path('app'),
            'visibility' => 'public', // nginx reads the files as another user
            'throw' => true,
        ],
    ],
];
