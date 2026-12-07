<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\User;
use Illuminate\Http\RedirectResponse;

class userManagementController extends Controller
{
    //


    private const STAFF_ROLES = ['admin', 'social_worker'];

    private const ROLES = [...self::STAFF_ROLES, 'client'];

    
     public function index(Request $request): \Illuminate\View\View
    {

  


     $query = User::query();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $requestedRole = $request->query('role');
        $activeRole = in_array($requestedRole, self::ROLES, true) ? $requestedRole : 'client';
        $query->where('role', $activeRole);

        $users = $query->latest()->paginate(10)->withQueryString();

        $totalAdmins = User::where('role', 'admin')->count();
        $totalWorkers = User::where('role', 'social_worker')->count();
        $totalClients = User::where('role', 'client')->count();



            return view('admin.userManagement', compact(
            'users',
            'activeRole',
            'totalAdmins',
            'totalWorkers',
            'totalClients'
        ));
    }


     public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', Rule::in(self::ROLES)],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => $validated['role'],
        ]);

        return redirect()
            ->route('admin.userManagement')
            ->with('success', 'User created successfully.');
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $isClient = $user->role === 'client';

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'password' => [Rule::excludeIf($isClient), 'nullable', 'string', 'min:8', 'confirmed'],
            'role' => [Rule::excludeIf($isClient), 'required', Rule::in(self::STAFF_ROLES)],
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->role = $validated['role'] ?? $user->role;

        if (! empty($validated['password'])) {
            $user->password = $validated['password'];
        }

        $user->save();

        return redirect()
            ->route('admin.userManagement')
            ->with('success', 'User updated successfully.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return redirect()
                ->route('admin.userManagement')
                ->with('error', 'You cannot delete your own account.');
        }

        $user->delete();

        return redirect()
            ->route('admin.userManagement')
            ->with('success', 'User deleted successfully.');
    }

}
