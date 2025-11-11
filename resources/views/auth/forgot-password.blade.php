@extends('templates.auth.master')
@section('content')
    <div class="position-relative">
        <div class="authentication-wrapper authentication-basic container-p-y">
            <div class="authentication-inner py-4">
                <!-- Logo -->
                <div class="card p-2">
                    <!-- Logo -->
                    <div class="app-brand justify-content-center mt-5">
                        <a href="javascript:;" class="app-brand-link gap-2">
                <span class="app-brand-logo demo">
                 <img src="{{url('uploads/logo/icon-logo.jpg')}}" alt="" style="width: 250px">
                </span> </a>
                    </div>
                    <!-- /Logo -->
                    <div class="card-body mt-2">
                        <h4 class="mb-2">{{ __('auth.forgot_password_title') }}</h4>
                        <p class="mb-4">{{ __('auth.forgot_password_description') }}</p>
                        <form class="mb-3 frm_reset_pass" id="frm_reset_pass" onsubmit="event.preventDefault(); return send_mail_reset()" method="POST">
                            <div class="form-floating form-floating-outline mb-3">
                                <input
                                    type="text"
                                    class="form-control"
                                    name="email"
                                    placeholder="{{ __('auth.email_placeholder_forgot') }}"
                                    autofocus/>
                                <label>{{ __('auth.email_label') }}</label>
                            </div>
                            <button class="btn btn-primary d-grid w-100">{{ __('auth.send_request') }}</button>
                        </form>
                        <div class="text-center">
                            <a href="{{url('/')}}" class="d-flex align-items-center justify-content-center">
                                <i class="mdi mdi-chevron-left scaleX-n1-rtl mdi-24px"></i>
                               {{ __('auth.back_to_login') }}
                            </a>
                        </div>
                    </div>
                </div>
                <!-- /Forgot Password -->
                <img
                    alt="mask"
                    src="{{url('template/auth/img/illustrations/auth-basic-forgot-password-mask-light.png')}}"
                    class="authentication-image d-none d-lg-block"
                    data-app-light-img="illustrations/auth-basic-forgot-password-mask-light.png"
                    data-app-dark-img="illustrations/auth-basic-forgot-password-mask-dark.png"/>
            </div>
        </div>
    </div>

@endsection
@push('js')
    <script>
        var routeSendMail = "{{route('auth.send-mail-forgot-pass')}}"
        var routeformCode = "{{route('auth.form-code')}}"
    </script>
    <script src="{{ url('js/auth/forgot.js') }}"></script>
@endpush
