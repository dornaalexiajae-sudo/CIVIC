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

];
