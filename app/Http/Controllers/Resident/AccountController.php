<?php

namespace App\Http\Controllers\Resident;

use App\Http\Controllers\AccountController as StaffAccountController;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Resident "Account settings": same validation and saving as the staff account page
 * (update / updatePassword are inherited), shown in the public site's look.
 */
class AccountController extends StaffAccountController
{
    public function edit(Request $request): View
    {
        return view('resident.account', ['user' => $request->user()]);
    }
}
