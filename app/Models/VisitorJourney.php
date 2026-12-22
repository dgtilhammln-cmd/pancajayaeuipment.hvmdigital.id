<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VisitorJourney extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'visitor_uid',
        'ip_hash',
        'device_type',
        'screen_res',
        'browser',
        'os',
        'referrer_source',
        'city',
        'page_path',
        'page_title',
        'duration_sec',
        'scroll_pct',
        'action_event',
        'created_at',
    ];

    protected $casts = [
        'duration_sec' => 'integer',
        'scroll_pct'   => 'integer',
        'created_at'   => 'datetime',
    ];

    /**
     * Auto-clean records older than configured retention days (0 = manual only).
     */
    public static function pruneOldRecords(?int $days = null): int
    {
        $retention = $days ?? (int) Setting::get('ux_retention_days', '14');
        if ($retention <= 0) {
            return 0;
        }

        return static::where('created_at', '<', now()->subDays($retention))->delete();
    }
}
