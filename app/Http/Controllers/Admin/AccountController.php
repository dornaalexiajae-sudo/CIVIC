<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreStaffAccountRequest;
use App\Models\Report;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * City admin manages staff accounts (admins, barangay officials, technicians).
 * Accounts are deactivated, never deleted, so audit rows keep their user_id links.
 */
class AccountController extends Controller
{
    public function index(Request $request): View
    {
        $role = $request->query('role');
        if (! is_string($role) || ! array_key_exists($role, User::ROLES)) {
            $role = null;
        }

        $accounts = User::query()
            ->whereIn('role', array_keys(User::ROLES))
            ->when($role, fn (Builder $q) => $q->where('role', $role))
            ->orderByDesc('is_active')
            ->orderBy('role')
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        $counts = User::query()
            ->whereIn('role', array_keys(User::ROLES))
            ->selectRaw('role, count(*) as total')
            ->groupBy('role')
            ->pluck('total', 'role');

        return view('admin.accounts.index', [
            'accounts' => $accounts,
            'role' => $role,
            'counts' => $counts,
        ]);
    }

    public function create(): View
    {
        return view('admin.accounts.form', $this->formData(new User(['role' => 'technician', 'is_active' => true])));
    }

    public function store(StoreStaffAccountRequest $request): RedirectResponse
    {
        $account = User::create([
            ...$request->accountData(),
            'password' => $request->validated('password'),
            'is_active' => true,
        ]);

        return redirect()->route('admin.accounts.index')
            ->with('success', "Account created for {$account->name}. Share the password with them in person.");
    }

    public function edit(User $account): View
    {
        $this->ensureStaff($account);

        return view('admin.accounts.form', $this->formData($account));
    }

    public function update(StoreStaffAccountRequest $request, User $account): RedirectResponse
    {
        $this->ensureStaff($account);

        $data = $request->accountData();

        if ($account->is($request->user()) && $data['role'] !== 'admin') {
            return back()->withErrors(['role' => "You can't remove your own admin role."])->withInput();
        }

        $account->fill($data);
        if ($request->filled('password')) {
            $account->password = $request->validated('password');
        }
        $account->save();

        return redirect()->route('admin.accounts.index')->with('success', "{$account->name}'s account was updated.");
    }

    /** Turns an account on or off. Inactive accounts can't log in or open staff pages. */
    public function toggle(Request $request, User $account): RedirectResponse
    {
        $this->ensureStaff($account);

        if ($account->is($request->user())) {
            return back()->withErrors(['account' => "You can't deactivate your own account."]);
        }

        $account->update(['is_active' => ! $account->is_active]);

        return back()->with('success', $account->is_active
            ? "{$account->name} can log in again."
            : "{$account->name} was deactivated and can no longer log in.");
    }

    private function ensureStaff(User $account): void
    {
        abort_unless(array_key_exists((string) $account->role, User::ROLES), 404);
    }

    /**
     * @return array{account: User, roles: array<string, string>, units: array<int, string>, barangays: array<int, string>}
     */
    private function formData(User $account): array
    {
        return [
            'account' => $account,
            'roles' => User::ROLES,
            'units' => Report::UNITS,
            'barangays' => config('barangays'),
        ];
    }
}
