<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Models\Wallet;
use App\Services\TermiiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{
    protected $termiiService;

    public function __construct(TermiiService $termiiService)
    {
        $this->termiiService = $termiiService;
    }

    public function register(RegisterRequest $request)
    {
        $data = $request->validated();
        $data['password'] = Hash::make($data['password']);
        $data['status'] = 'active';

        $user = User::create($data);

        // Initialize User's Fintech Wallet
        Wallet::create([
            'user_id' => $user->id,
            'available_balance' => 0.00,
            'escrow_balance' => 0.00,
            'caution_balance' => 0.00,
            'currency' => 'NGN'
        ]);

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'User registered successfully.',
            'user' => new UserResource($user),
            'access_token' => $token,
            'token_type' => 'Bearer',
        ], 201);
    }

    public function login(LoginRequest $request)
    {
        $credentials = $request->validated();
        $user = User::where('email', $credentials['login'])
            ->orWhere('phone', $credentials['login'])
            ->first();

        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid credentials.',
            ], 401);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Logged in successfully.',
            'user' => new UserResource($user),
            'access_token' => $token,
            'token_type' => 'Bearer',
        ]);
    }

    public function requestOtp(Request $request)
    {
        $request->validate(['phone' => ['required', 'string']]);
        
        $phone = $request->input('phone');
        $channel = $request->input('channel', 'whatsapp'); // sms or whatsapp

        $result = $this->termiiService->sendOtp($phone, $channel);

        if ($result['success']) {
            return response()->json([
                'success' => true,
                'message' => $result['message'],
                'pin_id' => $result['pin_id'],
                'sandbox_pin' => $result['mock_pin'] ?? null, // Returned only in development
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => $result['message'],
        ], 400);
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'phone' => ['required', 'string'],
            'pin_id' => ['required', 'string'],
            'pin' => ['required', 'string', 'length:6'],
        ]);

        $phone = $request->input('phone');
        $pinId = $request->input('pin_id');
        $pin = $request->input('pin');

        $isVerified = $this->termiiService->verifyOtp($pinId, $pin);

        if (!$isVerified) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid or expired OTP pin.',
            ], 400);
        }

        // Authenticate user by phone
        $user = User::where('phone', $phone)->first();
        if (!$user) {
            return response()->json([
                'success' => true,
                'message' => 'OTP verified, user profile creation required.',
                'phone_verified' => true,
            ]);
        }

        $user->update(['phone_verified_at' => now()]);
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'OTP verified. Logged in.',
            'user' => new UserResource($user),
            'access_token' => $token,
            'token_type' => 'Bearer',
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Logged out successfully.',
        ]);
    }

    public function me(Request $request)
    {
        return response()->json([
            'success' => true,
            'user' => new UserResource($request->user()),
        ]);
    }
}
