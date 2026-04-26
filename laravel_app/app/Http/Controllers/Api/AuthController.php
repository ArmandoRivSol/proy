<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Mail\WelcomeUserMail;
use App\Models\ApiToken;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function register(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', 'min:8'],
            'device_name' => ['nullable', 'string', 'max:100'],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => 'student',
            'theme' => 'light',
        ]);

        try {
            Mail::to($user->email)->send(new WelcomeUserMail($user, false, null));
        } catch (\Throwable $e) {
            report($e);
        }

        [$plainToken, $tokenModel] = $this->issueToken($user, $data['device_name'] ?? 'android');

        return response()->json([
            'message' => 'Cuenta creada correctamente.',
            'token' => $plainToken,
            'token_type' => 'Bearer',
            'expires_at' => optional($tokenModel->expires_at)?->toISOString(),
            'user' => $this->userData($user),
        ], 201);
    }

    public function login(Request $request): JsonResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'device_name' => ['nullable', 'string', 'max:100'],
        ]);

        if (! Auth::attempt([
            'email' => $data['email'],
            'password' => $data['password'],
        ])) {
            return response()->json([
                'message' => 'Credenciales incorrectas.',
            ], 422);
        }

        /** @var \App\Models\User $user */
        $user = Auth::user();

        [$plainToken, $tokenModel] = $this->issueToken($user, $data['device_name'] ?? 'android');

        return response()->json([
            'message' => 'Inicio de sesión correcto.',
            'token' => $plainToken,
            'token_type' => 'Bearer',
            'expires_at' => optional($tokenModel->expires_at)?->toISOString(),
            'user' => $this->userData($user),
        ]);
    }

    public function forgotPassword(Request $request): JsonResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        $status = Password::sendResetLink($request->only('email'));

        if ($status !== Password::RESET_LINK_SENT) {
            return response()->json([
                'message' => __($status),
            ], 422);
        }

        return response()->json([
            'message' => 'Se envió el enlace de recuperación.',
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $token = $request->attributes->get('api_token_model');

        if ($token) {
            $token->delete();
        }

        return response()->json([
            'message' => 'Sesión cerrada correctamente.',
        ]);
    }

    public function updateAvatar(Request $request): JsonResponse
    {
        $request->validate([
            'avatar' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $user = $request->user();

        if (! $user) {
            return response()->json([
                'message' => 'Usuario no autenticado.',
            ], 401);
        }

        if ($user->avatar) {
            Storage::disk('public')->delete($user->avatar);
        }

        $file = $request->file('avatar');

        $filename = 'avatars/' . Str::uuid() . '.' . $file->getClientOriginalExtension();

        Storage::disk('public')->putFileAs(
            'avatars',
            $file,
            basename($filename)
        );

        $user->avatar = $filename;
        $user->save();
        $user->refresh();

        return response()->json([
            'message' => 'Avatar actualizado correctamente.',
            'user' => $this->userData($user),
        ]);
    }

    protected function issueToken(User $user, string $deviceName): array
    {
        $plainToken = Str::random(80);

        $token = ApiToken::create([
            'user_id' => $user->id,
            'name' => $deviceName,
            'token_hash' => hash('sha256', $plainToken),
            'expires_at' => now()->addDays(30),
        ]);

        return [$plainToken, $token];
    }

    protected function userData(User $user): array
    {
        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
            'specialty' => $user->specialty,
            'theme' => $user->theme,
            'avatar' => $user->avatar,
            'avatar_url' => $user->avatar
                ? url('/api/v1/avatars/' . basename($user->avatar))
                : null,
        ];
    }
}