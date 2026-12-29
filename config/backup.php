<?php

return [
    // Kitni purani backups rakhi jayen (us se purani khud saaf ho jati hain).
    'keep' => (int) env('BACKUP_KEEP', 14),

    // Daily auto backup ka time (24 ghantay wala, Asia/Karachi).
    'daily_time' => env('BACKUP_DAILY_TIME', '23:30'),
];
