
@extends('templates.auth.master')
@section('content')
    <style>
        .error {
            border-color: red;
        }

        .hidden {
            display: block;
        }

        /* Hide password reveal button in Edge */
        input[type="password"]::-ms-reveal {
            display: none !important;
        }
    </style>
    <div class="position-relative">
        <div class="authentication-wrapper authentication-basic container-p-y">
            <div class="authentication-inner py-4">
                <div class="card p-2">
                    <!-- Logo -->
                    <div class="app-brand justify-content-center mt-5">
                        <a href="javascript:;" class="app-brand-link gap-2">
                <span class="app-brand-logo demo">
                 <img src="{{url('uploads/logo/icon-logo.jpg')}}" alt="" style="width: 250px">
                </span> </a>
                    </div>
                    <!-- /Logo -->
                    <!-- Reset Password -->
                    <div class="card-body mt-2">
                        <h4 style="text-align: center" class="mb-2 fw-semibold">{{ __('auth.reset_password_title') }}</h4>
                        <p class="mb-4">{{ __('auth.reset_password_description') }}</p>
                        <form id="" class="mb-0 frm_reset_pass" onsubmit="event.preventDefault(); return reset_pass()"
                              method="POST">
                            <div class="mb-3 form-password-toggle">
                                <div class="input-group input-group-merge">
                                    <div class="form-floating form-floating-outline">
                                        <input
                                            oninput="checkPassword()"
                                            type="password"
                                            id="password-input"
                                            class="form-control"
                                            name="password"
                                            placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                                            aria-describedby="password"/>
                                        <label for="password">{{ __('auth.new_password_label') }}</label>

                                    </div>
                                    <span class="input-group-text pass cursor-pointer"
                                          id="multicol-confirm-password2 "><i
                                            class="mdi mdi-eye-off-outline"></i></span>
                                </div>
                                <div class="invalid-feedback-pw"></div>
                                <div id="defaultFormControlHelp" class="form-text">
                                    {{ __('auth.password_requirements') }}
                                </div>
                            </div>
                            <div class="mb-3 form-password-toggle">
                                <div class="input-group input-group-merge">
                                    <div class="form-floating form-floating-outline">
                                        <input
                                            oninput="checkPassword()"
                                            type="password"
                                            id="password-input-cf"
                                            class="form-control"
                                            name="confirm_password"
                                            onpaste="return false;"
                                            placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                                            aria-describedby="password"/>
                                        <label for="confirm-password">{{ __('auth.confirm_new_password_label') }}</label>
                                    </div>
                                    <span class="input-group-text pass-cf cursor-pointer-cf"
                                          id="multicol-confirm-password2">
                                    <i class="mdi mdi-eye-off-outline"></i>
                                     </span>
                                </div>
                                <div class="invalid-feedback-cf-pw"></div>
                            </div>
                            <button class="btn btn-primary d-grid w-100 mb-3">{{ __('auth.confirm_button') }}</button>
                            <div class="text-center">
                                <a href="{{url('/')}}" class="d-flex align-items-center justify-content-center">
                                    <i class="mdi mdi-chevron-left scaleX-n1-rtl mdi-24px"></i>
                                    {{ __('auth.back_to_login') }}
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
                <!-- /Reset Password -->
                <img
                    alt="mask"
                    src="{{url('template/auth/img/illustrations/auth-basic-register-mask-light.png')}}"
                    class="authentication-image d-none d-lg-block"
                    data-app-light-img="illustrations/auth-basic-register-mask-light.png"
                    data-app-dark-img="illustrations/auth-basic-register-mask-dark.png"/>
            </div>
        </div>
    </div>
@endsection
@push('js')
    <script>
        var routeUserProfile = "{{ route('users.profile') }}"
        var routeSaveResetPass = "{{route('auth.handle-reset-pass')}}"
    </script>
    <script src="{{ url('js/auth/forgot.js') }}"></script>
@endpush
