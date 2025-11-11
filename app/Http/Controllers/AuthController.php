<?php

namespace App\Http\Controllers;
use App\Models\Password_reset;
use App\Models\User;
use App\Services\AuthService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;


class AuthController extends Controller
{
 protected $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    public function Login()
    {
        $page_title = trans('auth.login');
        return view('auth.login', compact('page_title'));
    }

    public function checkLogin(Request $request)
    {
        $check = $this->authService->checkProcessLogin($request);
        if ($check['success']){
            return response()->json([
                'status' => 200,
                'message' => $check['message']
            ]);
        }else{
            return response()->json([
                'status' => 400,
                'errors' => $check['message']
            ]);
        }

    }
    /* end login */


    public function Register(){
        $page_title = __('auth.register');
        return view('auth.register', compact('page_title'));
    }

    public function handleRegister(Request $request)
    {
        $check = $this->authService->processRegister($request);

        if ($check['success']){
            return response()->json([
                'status' => 200,
                'message' => $check['message']
            ]);
        }else{
            return response()->json([
                'status' => 400,
                'errors' => $check['message']
            ]);
        }

    }
    /* end register */

    public function loginGoogle(){
        return Socialite::driver('google')
            ->with(['prompt' => 'select_account'])
            ->redirect();
    }

    public function loginGoogleCallback(Request $request)
    {
        try {
            $user = Socialite::driver('google')->stateless()->user();
            
            if (!$user || !$user->email) {
                Log::error('Google OAuth: User data missing', ['user' => $user]);
                return redirect()->route('auth.login')
                    ->with('error', 'Không thể lấy thông tin từ Google. Vui lòng thử lại.');
            }
            
            $existingUser = User::where('email', $user->email)->first();
            
            if ($existingUser) {
                Auth::login($existingUser, true);
            } else {
                $newUser = User::create([
                    'name' => $user->name,
                    'email' => $user->email,
                    'password' => Hash::make('TV123456'),
                ]);
                Auth::login($newUser, true);
            }
            
            return redirect()->route('users.profile');
            
        } catch (\Exception $e) {
            Log::error('Google OAuth Callback Error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'request' => $request->all()
            ]);
            
            return redirect()->route('auth.login')
                ->with('error', 'Đăng nhập bằng Google thất bại: ' . $e->getMessage());
        }
    }
    /* end login google */

    public function forgotPassword()
    {
        $page_title = __('auth.for_got_pass');
        return view('auth.forgot-password', compact('page_title'));
    }

    public function sendMailForgotPassword(Request $request){
        $sendMail = $this->authService->processSendMailForgotPass($request);

        if ($sendMail['success']){
            return response()->json([
                'status' => 200,
                'success' => $sendMail['message']
            ]);
        }else{
            return response()->json([
                'status' => 400,
                'errors' => $sendMail['message']
            ]);
        }
    }

    public function formCode()
    {
        $page_title = trans('auth.confirm_otp');
        return view('auth.form-code', compact('page_title'));
    }

    public function checkCode(Request $request)
    {
        $result = $this->authService->checkCode($request);

        if ($result['success']) {
            return response()->json(['status' => 200]);
        } else {
            return response()->json([
                'status' => 400,
                'errors' => $result['errors']
            ]);
        }
    }


    public function resetPass()
    {
        $page_title = 'Đổi mật khẩu';

        return view('auth.form-reset-pass', compact('page_title'));
    }


    public function handleResetPass(Request $request)
    {
        $result = $this->authService->processSaveResetPass($request);

        if ($result['success']) {
            return response()->json([
                'status' => 200,
                'msg' => $result['msg']
            ]);
        } else {
            return response()->json([
                'status' => 400,
                'errors' => $result['errors'] ?? $result['msg']
            ]);
        }
    }

    // end reset passProfile

    public function logout(Request $request){
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect(route('auth.login'));
    }


}
