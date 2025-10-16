<?php

return [
    // Keep config minimal: ensure temporary files are written to a writable path
    'temporary_files' => [
        // Use /tmp on serverless providers like Vercel; fallback to PHP's sys temp
        'local_path' => env('EXCEL_TEMP_PATH', sys_get_temp_dir()),
        'remote_disk' => env('EXCEL_TEMP_DISK', null),
        'remote_prefix' => null,
        'force_resync_remote' => env('EXCEL_TEMP_FORCE_RESYNC', false),
    ],
];

