<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Api\V1\Concerns\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Requests\Auth\UpdatePasswordRequest;
use App\Http\Requests\Auth\UpdateProfilePhotoRequest;
use App\Http\Requests\Auth\UpdateProfileRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\PersonalAccessToken;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AuthController extends Controller
{
    use ApiResponse;

    public function register(RegisterRequest $request): JsonResponse
    {
        $user = User::create($request->validated());

        $token = $user->createToken('mobile-app')->plainTextToken;

        return $this->success([
            'user' => new UserResource($user),
            'token' => $token,
            'token_type' => 'Bearer',
        ], 'Registrasi berhasil.', 201);
    }

    public function login(LoginRequest $request): JsonResponse
    {
        $user = User::where('email', $request->string('email'))->first();

        if (! $user || ! Hash::check((string) $request->input('password'), $user->password)) {
            return $this->error('Email atau password salah.', [
                'email' => ['Kredensial yang diberikan tidak cocok.'],
            ], 401);
        }

        $token = $user->createToken('mobile-app')->plainTextToken;

        return $this->success([
            'user' => new UserResource($user),
            'token' => $token,
            'token_type' => 'Bearer',
        ], 'Login berhasil.');
    }

    public function logout(Request $request): JsonResponse
    {
        $token = $request->user()->currentAccessToken();

        if ($token instanceof PersonalAccessToken) {
            $token->delete();
        }

        return $this->success(null, 'Logout berhasil.');
    }

    public function me(Request $request): JsonResponse
    {
        return $this->success(new UserResource($request->user()), 'Data pengguna berhasil diambil.');
    }

    public function updateProfile(UpdateProfileRequest $request): JsonResponse
    {
        $request->user()->update($request->validated());

        return $this->success(new UserResource($request->user()->fresh()), 'Profil berhasil diperbarui.');
    }

    public function uploadPhoto(UpdateProfilePhotoRequest $request): JsonResponse
    {
        $disk = (string) config('services.ecocycle.scan_disk', 'local');
        $user = $request->user();

        if ($user->profile_photo) {
            Storage::disk($disk)->delete($user->profile_photo);
        }

        $path = $request->file('photo')->store('profile-photos/'.$user->id, $disk);
        $user->update(['profile_photo' => $path]);

        return $this->success(new UserResource($user->fresh()), 'Foto profil berhasil diperbarui.');
    }

    public function photo(Request $request): StreamedResponse
    {
        $disk = (string) config('services.ecocycle.scan_disk', 'local');
        $path = $request->user()->profile_photo;

        abort_unless($path && Storage::disk($disk)->exists($path), 404, 'Foto profil tidak ditemukan.');

        return Storage::disk($disk)->response($path);
    }

    public function updatePassword(UpdatePasswordRequest $request): JsonResponse
    {
        $user = $request->user();
        $user->update(['password' => (string) $request->string('new_password')]);

        $currentToken = $user->currentAccessToken();

        if ($currentToken instanceof PersonalAccessToken) {
            $user->tokens()->whereKeyNot($currentToken->id)->delete();
        }

        return $this->success(null, 'Password berhasil diperbarui.');
    }
}
