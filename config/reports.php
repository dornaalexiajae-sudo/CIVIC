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

];
