<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        return view('users.index', [
            'users' => User::query()
                ->with('role')
                ->when($search !== '', function ($query) use ($search): void {
                    $query->where(function ($query) use ($search): void {
                        $query->where('name', 'like', '%'.$search.'%')
                            ->orWhere('email', 'like', '%'.$search.'%')
                            ->orWhereHas('role', fn ($roleQuery) => $roleQuery->where('name', 'like', '%'.$search.'%'));
                    });
                })
                ->orderBy('name')
                ->get(),
            'search' => $search,
            'roles' => Role::query()->orderBy('name')->get(),
        ]);
    }

    public function show(User $user): View
    {
        $user->load('role');

        return view('users.show', ['user' => $user]);
    }

    public function edit(User $user): View
    {
        return view('users.edit', [
            'user' => $user,
            'roles' => Role::query()->orderBy('name')->get(),
        ]);
    }

    public function store(StoreUserRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['username'] = $this->resolveUsername($data['username'] ?? null, $data['name']);
        $data['password'] = Hash::make($data['password']);
        $data['status'] = $request->boolean('status');

        User::create($data);

        return to_route('users.index')->with('success', 'User berhasil ditambahkan.');
    }

    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        $data = $request->validated();
        $data['username'] = $this->resolveUsername($data['username'] ?? null, $data['name'], $user);

        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        } else {
            $data['password'] = Hash::make($data['password']);
        }
        $data['status'] = $request->boolean('status');

        $user->update($data);

        return to_route('users.index')->with('success', 'User berhasil diperbarui.');
    }

    private function resolveUsername(?string $username, string $name, ?User $ignore = null): string
    {
        $base = Str::of($username ?: $name)->ascii()->lower()->replaceMatches('/[^a-z0-9_-]+/', '-')->trim('-')->value() ?: 'user';
        $candidate = $base;
        $counter = 2;

        while (User::query()->where('username', $candidate)->when($ignore, fn ($query) => $query->where('id', '!=', $ignore->getKey()))->exists()) {
            $candidate = $base.'-'.$counter++;
        }

        return $candidate;
    }

    public function destroy(User $user): RedirectResponse
    {
        if ($user->is(Auth::user())) {
            return to_route('users.index')->withErrors(['user' => 'Akun yang sedang digunakan tidak dapat dihapus.']);
        }

        $user->delete();

        return to_route('users.index')->with('success', 'User berhasil dihapus.');
    }
}