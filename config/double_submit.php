<?php

/*
|--------------------------------------------------------------------------
| Double-tap protection (App\Http\Middleware\PreventDoubleSubmit)
|--------------------------------------------------------------------------
| Every web POST/PUT/PATCH/DELETE is fingerprinted (who, where, what was sent). While one copy runs,
| an identical second copy waits for it and gets the same answer instead of running again, so a
| double tap (or a retry on a slow connection) never files a report or dispatches a crew twice.
*/

return [

    'enabled' => (bool) env('DOUBLE_SUBMIT_GUARD', true),

    // How long (seconds) the answer to a finished request is replayed to an identical copy.
    'window_seconds' => 3,

    // How long (seconds) a second copy waits for the first before answering "already sending".
    'wait_seconds' => 8,

    // A running request holds its lock at most this long (seconds), even if the process dies.
    'lock_seconds' => 30,

    // Sign-in, sign-up and sign-out change the session id, so a replay there could undo it.
    // They keep their own throttle and the page's busy button instead.
    'except' => [
        'signin', 'register', 'adminlogin', 'techlogin', 'forgot-password', 'reset-password',
        'logout', '*/logout',
    ],
];
