<?php

namespace App\Http\Controllers\Api\V1;

use App\Domain\Entities\User;
use App\Http\Controllers\Controller;
use App\Services\Referral\ReferralService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Authentication Controller
 */
class AuthController extends Controller
{
    public function __construct(
        protected ReferralService $referralService
    ) {}

    /**
     * Register new user
     * 
     * @unauthenticated
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'invite_code' => 'nullable|string|exists:invite_tokens,token',
        ]);

        // Generate unique invite code for user
        do {
            $inviteCode = Str::random(16);
        } while (User::where('invite_code', $inviteCode)->exists());

        $inviterId = null;
        if (!empty($validated['invite_code'])) {
            $inviteToken = \App\Models\InviteToken::where('token', $validated['invite_code'])
                ->where('is_active', true)
                ->first();

            if ($inviteToken && $inviteToken->canBeUsed()) {
                $inviterId = $inviteToken->user_id;
                $inviteToken->increment('used_count');
            }
        }

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'inviter_id' => $inviterId,
            'invite_code' => $inviteCode,
        ]);

        // Create referral stats
        if ($inviterId) {
            $this->referralService->bindInviter($user->id, $inviterId);
        }

        // Create default account
        \App\Models\Account::create([
            'user_id' => $user->id,
            'currency' => 'USDT',
            'balance' => 0,
            'frozen' => 0,
            'type' => 'contract',
        ]);

        // Create profit summary
        \App\Models\UserProfitSummary::create([
            'user_id' => $user->id,
            'total_profit' => 0,
            'total_bonus' => 0,
            'total_withdrawn' => 0,
        ]);

        $token = auth('api')->login($user);

        return response()->json([
            'message' => 'Registration successful',
            'user' => $user,
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => config('jwt.ttl') * 60,
        ], 201);
    }

    /**
     * Login user
     * 
     * @unauthenticated
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $credentials['email'])->first();

        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        if ($user->is_locked) {
            return response()->json([
                'message' => 'Account is locked',
            ], 403);
        }

        $token = auth('api')->login($user);

        return response()->json([
            'message' => 'Login successful',
            'user' => $user,
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => config('jwt.ttl') * 60,
        ]);
    }

    /**
     * Logout user
     */
    public function logout()
    {
        auth('api')->logout();

        return response()->json([
            'message' => 'Successfully logged out',
        ]);
    }

    /**
     * Refresh token
     */
    public function refresh()
    {
        $token = auth('api')->refresh();

        return response()->json([
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => config('jwt.ttl') * 60,
        ]);
    }

    /**
     * Get current user
     */
    public function me()
    {
        return response()->json([
            'user' => auth('api')->user(),
        ]);
    }
}

