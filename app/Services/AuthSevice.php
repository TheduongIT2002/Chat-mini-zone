<?php

namespace App\Services;


use App\Mail\SendCodeForgotPassEmail;
use App\Models\password_reset;
use App\Models\User;
use Exception;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Mail\RegistrationSuccessEmail;
use Illuminate\Support\Facades\Mail;

class AuthSevice
{


    public function checkProcessLogin($request)
    {
        $result = [
            'message' => '',
            'success' => false,
        ];
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|min:8|max:64'
        ], [
            'email.required' => __('auth.email_required'),
            'email.email' => __('auth.email'),

            'password.required' => __('auth.password_required'),
            'password.min' => __('auth.password_min'),
            'password.max' => __('auth.password_max'),
        ]);
        if (!empty($validator->fails())) {
            $result = [
                'message' => $validator->messages(),
                'success' => false,
            ];
            return $result;
        }

        $email = $request->email;
        $password = $request->password;
        $emailCheck = User::where('email', $email)->first();
        if ($emailCheck) {
            if (Auth::attempt(['email' => $email, 'password' => $password])) {
                $result['success'] = true;
            } else {
                $result['success'] = false;
                $result['message'] = ['fail' => __('auth.login_fail')];
            }
        } else {
            $result['success'] = false;
            $result['message'] = ['not_found' => __('auth.email_not_found')];
        }

        return $result;
    }

    public function processRegister($request)
    {
        $result = [
            'message' => '',
            'success' => false,
        ];
        DB::beginTransaction();

        $validator = Validator::make($request->all(), [
            'phone' => 'required|min:10',
            'name' => 'required|max:128|regex:/^[\p{L}\s]+$/u',
            'email' => 'required|email|unique:users',
            'password' => 'required|max:64|regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)[a-zA-Z\d]{8,}$/u',
            'password_confirm' => 'required',
            'address' => 'max:128'
        ], [
            'phone.required' => __('auth.phone_required'),
            'name.regex' => __('auth.name_regex'),
            'name.required' => __('auth.name_required'),
            'name.max' => __('auth.name_max'),

            'email.unique' => __('auth.email_unique'),
            'email.required' => __('auth.email_required'),
            'email.email' => __('auth.email'),

            'password.required' => __('auth.password_required'),
            'password.min' => __('auth.password_min'),
            'password.max' => __('auth.password_max'),
            'password.regex' => __('auth.password_auth_suitable'),

            'password_confirm.required' => __('auth.password_confirm_required'),
            'password_confirm.required_with' => __('auth.password_confirm_required_with'),
            'password_confirm.same' => __('auth.password_confirm_required_with'),
            'address.max' => __('auth.address_max')
        ]);
        if (!empty($validator->fails())) {
            $result = [
                'message' => $validator->messages(),
                'success' => false,
            ];
        }
        try {
            $save = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'phone' => $request->phone,
                'address' => $request->address,
                'province' => $request->province,
                'district' => $request->district,
                'wards' => $request->wards
            ]);
            DB::commit();
            if ($save) {
                Mail::to($save->email)->queue(new RegistrationSuccessEmail($save));
                Auth::login($save);
                $result = [
                    'message' => 'Tạo tài khoản thành công',
                    'success' => true,
                ];
            } else {
                $result = [
                    'message' => 'Có lỗi xảy ra khi thêm',
                    'success' => false,
                ];
            }
        } catch (Exception $e) {
            Log::error($e);
            DB::rollback();
        }

        return $result;
    }

    public function processSendMailForgotPass($request){
        $validate = Validator::make($request->all(), [
            'email' => 'required|email'
        ], [
            'email.required' => __('auth.email_required'),
            'email.email' => __('auth.email')
        ]);

        if ($validate->fails()) {
            $result = [
                'message' => $validate->messages(),
                'success' => false,
            ];
        } else {
            try {
                DB::transaction(function () use ($request) {
                    $values = $request->post();
                    $code = Str::random(12);
                    $expiresAt = Carbon::now()->addMinutes(2);
                    $row = Password_reset::where("email", $values['email'])->first();

                    if (!$row) {
                        Password_reset::create([
                            'email' => $values['email'],
                            'code' => $code,
                            'expires_at' => $expiresAt
                        ]);
                    } else {
                        $row->update([
                            'code' => $code,
                            'expires_at' => $expiresAt
                        ]);
                    }

                    $user = User::where('email', $values['email'])->first();

                    if (empty($user)) {
                        throw new \Exception(__('auth.email_not_found'));
                    }

                    Mail::to($user->email)->queue(new sendCodeForgotPassEmail($user, $code));
                });

                $result = [
                    'message' => __('auth.send_mail_success'),
                    'success' => true,
                ];
            } catch (\Exception $e) {
                Log::error($e);
                $result = [
                    'message' => $e->getMessage(),
                    'success' => false,
                ];
            }
        }

        return $result;
    }

    public function checkCode( $request)
    {
        $validator = Validator::make($request->all(), [
            'code' => 'required',
        ], [
            'code.required' => __('errors.code_required'),
        ]);

        if ($validator->fails()) {
            return [
                'success' => false,
                'errors' => $validator->messages()
            ];
        }

        $code = $request->post('code');
        $row = Password_reset::where('code', $code)->first();

        if ($row) {
            $expiresAt = Carbon::parse($row->expires_at);
            if (Carbon::now()->lte($expiresAt)) {
                $user = User::where('email', $row->email)->first();
                session(['user_id' => $user->id]);
                $row->delete();
                session()->put('otp_authenticated', true);
                return ['success' => true];
            } else {
                return [
                    'success' => false,
                    'errors' => ['fail' => __('auth.code_expired')]
                ];
            }
        } else {
            return [
                'success' => false,
                'errors' => ['fail' => __('auth.code_check_fail')]
            ];
        }
    }

    public function processSaveResetPass( $request)
    {
        $validator = Validator::make($request->all(), [
            'password' => 'required|min:8|max:64|regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)[a-zA-Z\d\s]+$/u',
            'confirm_password' => 'required|required_with:password|same:password'
        ], [
            'password.required' => __('errors.password_required'),
            'password.min' => __('errors.password_min'),
            'password.max' => __('errors.password_max'),
            'password.regex' => __('errors.password_suitable'),

            'confirm_password.required' => __('errors.password_confirm_required'),
            'confirm_password.required_with' => __('errors.password_confirm_required_with'),
            'confirm_password.same' => __('errors.password_confirm_required_with'),
        ]);

        if ($validator->fails()) {
            return [
                'success' => false,
                'errors' => $validator->messages()
            ];
        }

        $user_id = session('user_id');
        $user = User::find($user_id);
        if ($user) {
            $user->update([
                'password' => Hash::make($request->password)
            ]);
            Auth::login($user);
            session()->forget('user_id');
            return [
                'success' => true,
                'msg' => 'Đổi mật khẩu thành công và đã đăng nhập vào website'
            ];
        } else {
            return [
                'success' => false,
                'msg' => 'Có lỗi xảy ra, vui lòng thử lại sau'
            ];
        }
    }

}
