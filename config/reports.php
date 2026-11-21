<?php

/*
|--------------------------------------------------------------------------
| Report service levels
|--------------------------------------------------------------------------
| A report is "overdue" when it has waited longer than this many days at one step.
| Shown as the Overdue tab and a per-row note in the Citizen Stream and barangay portal.
*/

return [

    'overdue_days' => [
        // Received, nobody has verified or rejected it yet (counted from submission).
        'pending' => 3,

        // Verified, but no crew dispatched yet (counted from verification).
        'in_review' => 5,

        // A crew flagged its job as blocked and nobody has reassigned it (counted from the flag).
        'blocked' => 2,
    ],

    /*
    |--------------------------------------------------------------------------
    | Suggested crew visit date (dispatch window)
    |--------------------------------------------------------------------------
    | App\Services\DispatchScheduler picks the visit date the dispatch window fills in.
    | Urgent reports (priority "urgent", including every calamity) go out today; after
    | urgent_same_day_until they go out first thing the next day. Normal reports get the
    | crew's first open working day from tomorrow, aiming for within normal_within_days.
    */
    'dispatch' => [
        // Last hour (24h clock) an urgent job can still be sent out the same day.
        'urgent_same_day_until' => 15,

        // Target for normal reports: visited within this many days of dispatch.
        'normal_within_days' => 3,

        // Most open jobs one crew takes on a single day; full days are skipped.
        'crew_daily_jobs' => 4,

        // Days crews work on normal jobs (1 = Monday ... 7 = Sunday). Urgent jobs go out any day.
        'work_days' => [1, 2, 3, 4, 5, 6],
    ],

    /*
    |--------------------------------------------------------------------------
    | AI-generated photo check (Sightengine "genai" model)
    |--------------------------------------------------------------------------
    | Each resident photo gets a 0-1 score for "made by AI". Runs only when enabled AND the Sightengine
    | keys are set in config/services.php; otherwise reports are accepted unchecked.
    */
    'ai_check' => [
        'enabled' => (bool) env('AI_CHECK_ENABLED', true),

        // Reject the photo when the score is above this.
        'reject_above' => (float) env('AI_CHECK_REJECT_ABOVE', 0.85),

        // Accept, but flag it for staff, when the score is above this.
        'flag_above' => (float) env('AI_CHECK_FLAG_ABOVE', 0.5),

        // When the service is down or misconfigured: "open" accepts the report unchecked (staff see
        // "not checked"); "closed" asks the resident to try again later.
        'fail_mode' => env('AI_CHECK_FAIL_MODE', 'open'),

        'timeout' => (int) env('AI_CHECK_TIMEOUT', 10),
    ],

    /*
    |--------------------------------------------------------------------------
    | Spam guard (App\Services\SpamGuard)
    |--------------------------------------------------------------------------
    | Every submit is scored from the sender's recent reports (same IP, mobile number or account).
    | Signals add points; a total of block_at or more refuses the report. Nothing is saved when refused.
    |   cooldown      a report sent less than cooldown_seconds ago
    |   burst         several reports inside burst_window_seconds (2 = 20, 3 = 50, burst_max or more = 100)
    |   repeated_text the same words as an earlier report from the sender (60 for one, 100 for two)
    |   daily_limit   daily_max reports already filed in the lookback window
    |   honeypot      the hidden "website" field was filled in (bots do, people never see it)
    | A sender who keeps being refused is banned for a while (see the ban settings below).
    */
    'spam' => [
        'enabled' => (bool) env('REPORT_SPAM_GUARD', true),

        'block_at' => 100,

        'cooldown_seconds' => 45,

        'burst_window_seconds' => 600,

        'burst_max' => 4,

        // Share of words two descriptions have in common (0-1) to count as the same text.
        'similar_text' => 0.8,

        // How far back (hours) earlier reports are compared.
        'lookback_hours' => 24,

        // Most reports one sender may file in the lookback window (a whole day by default).
        'daily_max' => 10,

        // Temporary ban: a sender refused this many times inside strike_window_minutes is blocked
        // outright. Each new ban lasts the next number of minutes (the last one repeats).
        // A device with the "cp_device" cookie is banned by that cookie, any other sender by IP.
        'strikes_to_ban' => 3,

        'strike_window_minutes' => 60,

        'ban_minutes' => [15, 60, 1440],
    ],

    /*
    |--------------------------------------------------------------------------
    | Photo location check (App\Services\PhotoLocationMatcher)
    |--------------------------------------------------------------------------
    | The form sends where the photo was taken (EXIF GPS, or the phone's GPS at the camera). When the
    | pin the resident set is farther than this many metres from it, the photo's location wins.
    */
    'photo_location' => [
        'tolerance_m' => (int) env('REPORT_PHOTO_LOCATION_TOLERANCE_M', 100),
    ],

    /*
    |--------------------------------------------------------------------------
    | Photo storage disk
    |--------------------------------------------------------------------------
    | Where App\Support\PhotoStore keeps report photos. "public" is the local disk (default, fine on
    | a normal server). Set REPORT_PHOTO_DISK=r2_public on hosts with an ephemeral filesystem (free
    | containers); that disk needs R2_PUBLIC_BUCKET and a public URL (R2_PUBLIC_URL).
    */
    'photo_disk' => env('REPORT_PHOTO_DISK', 'public'),

    /*
    |--------------------------------------------------------------------------
    | Queued intake (GET /api/upload-url, POST /api/reports)
    |--------------------------------------------------------------------------
    | Devices upload photos straight to R2, then POST the report. The endpoint answers 202 and
    | App\Jobs\ProcessIncomingReport writes it to the database from the queue.
    */
    'intake' => [
        // Disk holding presigned uploads until the worker has processed them.
        'staging_disk' => env('INTAKE_STAGING_DISK', 'r2'),

        // How long a presigned upload URL stays valid.
        'upload_url_minutes' => (int) env('INTAKE_UPLOAD_URL_MINUTES', 10),

        // How long a retry with the same idempotency_key is recognised from the cache. The unique
        // index on reports.idempotency_key still catches later retries.
        'claim_hours' => (int) env('INTAKE_CLAIM_HOURS', 24),

        // Queue name used for intake jobs.
        'queue' => env('INTAKE_QUEUE', 'default'),

        // Cache store holding claims and job status. null = the default store (use redis in production).
        'cache_store' => env('INTAKE_CACHE_STORE'),
    ],

];
