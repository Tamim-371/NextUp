<?php

namespace App\Services;

use App\Models\User;
use App\UserRole;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthService
{
    public function __construct(private readonly BarberProfileService $barbers) {}

    public function register(array $data): User
    {
        $phone = $data['phone'] ?? null;

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $phone === '' ? null : $phone,
            'password' => $data['password'],
            'role' => UserRole::from($data['role']),
        ]);

        if ($user->isBarber()) {
            $this->barbers->createEmptyProfile($user);
        }

        return $user;
    }

    public function attemptLogin(array $credentials): ?User
    {
        $user = User::query()->where('email', $credentials['email'])->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            return null;
        }

        return $user;
    }

    /**
     * @return array{user: User, token: string}
     *
     * @throws ValidationException
     */
    public function login(array $credentials): array
    {
        $user = $this->attemptLogin($credentials);

        if (! $user) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        return [
            'user' => $user,
            'token' => $user->createToken('api-token')->plainTextToken,
        ];
    }

    public function logout(Request $request): void
    {
        $request->user()?->currentAccessToken()?->delete();
    }
}
