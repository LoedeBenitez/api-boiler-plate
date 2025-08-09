<?php

namespace App\Http\Controllers\Authentication;

use App\Http\Controllers\Controller;
use App\Traits\ResponseTrait;
use Exception;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    use ResponseTrait;
    public function onLogin(Request $request)
    {
        $fields = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);
        try {
            $authAttempt = auth()->attempt([
                'email' => $fields['email'],
                'password' => $fields['password'],
            ]);
            if (!$authAttempt) {
                return $this->dataResponse('error', 401, __('response.login_failed'));
            }

            $token = auth()->user()->createToken('appToken')->plainTextToken;
            $data = [
                'token' => $token,
                'user' => auth()->user(),
            ];
            return $this->dataResponse('success', 200, __('response.login_success'), $data);
        } catch (Exception $exception) {
            return $this->dataResponse('error', 404, $exception->getMessage());
        }
    }

    public function onLogout()
    {
        try {
            auth()->user()->tokens()->delete();
            return $this->dataResponse('success', 200, __('response.logout_success'));
        } catch (Exception $exception) {
            return $this->dataResponse('error', 404, $exception->getMessage());
        }
    }
}
