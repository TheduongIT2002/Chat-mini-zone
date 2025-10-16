<?php

return [
    'login' => 'Đăng Nhập',
    'register' => 'Đăng Ký Tài Khoản',
    'name_regex' => 'Vui lòng nhập họ tên hợp lệ',
    'name_required' => 'Vui lòng nhập tên',
    'name_max' => 'Trường tên không được quá 128 kí tự',

    'email_required' => 'Bạn vui lòng nhập email',
    'email' => 'Bạn chưa nhập đúng định dạng của email',
    'email_unique' => 'Email này đã được đăng kí',
    'email_not_found' => 'Email chưa được đăng kí trên hệ thống',
    'email_exist' => 'Email này đã được đăng kí',

    'password_required' => 'Bạn vui lòng nhập mật khẩu',
    'password_min' => 'Bạn phải nhập mật khẩu trên 8 kí tự',
    'password_max' => 'Bạn đã nhập mật khẩu quá 64 kí tự',
    'password_old_fail' => 'Mật khẩu cũ không chính xác',
    'password_new_suitable' => 'Mật khẩu mới không hợp lệ',
    'password_auth_suitable' => 'Mật khẩu không hợp lệ',


    'password_confirm_required' => 'Bạn vui lòng không để trống trường Nhập lại mật khẩu',
    'password_confirm_required_with' => 'Mật khẩu nhập lại không khớp nhau',
    'password_cf_suitable' => 'Mật khẩu nhập lại không hợp lệ',
    'password_confirm_required_suitable' => 'Mật khẩu nhập lại không hợp lệ',

    'password_new_required' => 'Vui lòng nhập mật khẩu mới',
    'password_new_min' => 'Bạn phải nhập mật khẩu mới trên 8 kí tự',
    'password_new_max' => 'Bạn đã nhập mật khẩu mới quá 64 kí tự',


    'address_required' => 'Bạn vui lòng nhập địa chỉ',
    'phone_required' => 'Bạn vui lòng nhập số điện thoại',
    'phone_min' => 'Bạn vui lòng nhập số điện thoại hợp lệ',

    'login_fail' => 'Email hoặc mật khẩu không chính xác',

    'avatar_format' => 'Bạn vui lòng chọn đúng định dạng ảnh',
    'avatar_file_max' => 'File bạn tải lên không được quá 2M',
    'avatar_required' => 'Bạn vui lòng chọn ảnh đại diên',

    'level_null' => 'Bạn vui tạo quyền truy cập trước',
    'level_unnique' => 'Tên truy cập này đã tồn tại',

    'code_required' => 'Bạn vui lòng nhập mã xác nhận',
    'code_check_fail' => 'Mã xác nhận không chính xác. Vui lòng kiểm tra lại',
    'code_expired' => 'Mã xác nhận đã hệt hiệu lực',

    'address_max' => 'Trường địa chỉ không được quá 128 kí tự',

    'name_web_required' => "Bạn vui lòng nhập tên website",
    'name_web_regex' => "Tên website không được nhập kí tự đặc biệt",
    'name_web_max' => 'Bạn đã nhập quá số kí tự cho phép',

    'policy_required' => "Bạn không được để trống chính sách bảo mật",

    'birthday_fail' => 'Vui lòng nhập ngày sinh hợp lệ',
    'birthday_required' => 'Bạn vui lòng nhập ngày sinh',

    'name_gr_required' => 'Vui lòng nhập tên nhóm',
    'name_group_max' => 'Tên nhóm không được vượt quá 128 kí tự',
    'name_gr_regex' => 'Tên nhóm không được chứa kí  tự khoảng trắng',
    'name_gr_unique' => 'Tên nhóm này đã được sử dụng, vui lòng nhập lại tên nhóm',

    'description_gr_required' => 'Vui lòng nhập mô tả của nhóm',
    'description_gr_max' => 'Mô tả nhóm không được vượt quá 255 kí tự',

    'title_post_gr_required' => 'Bạn vui lòng nhập tiêu đề bài viết',
    'title_post_gr_max' => 'Bạn đã nhập tiêu đề quá 255 kí tự',
    'content_post_required' => 'Bạn vui lòng nhập nội dung bài viết',

    'comment_post_required' => 'Bạn vui lòng nhập nội dung bình luận',
    'comment_post_max' => 'Bạn đã nhập quá nội dung quá 255 kí  tự',

    'for_got_pass'  => 'Quên Mật Khẩu',
    'confirm_otp'  => 'Quên Mật Khẩu',

    'send_mail_success' => 'Hệ thống đã gửi cho bạn một mã xác nhận. Bạn vui lòng kiểm tra hòm thư để nhập mã xác nhận của mình',

    // Login page
    'welcome_message' => 'Chào bạn đến với chat zone! 👋',
    'login_description' => 'Vui lòng đăng nhập hoặc đăng ký để truy cập hệ thống',
    'email_label' => 'Email *',
    'password_label' => 'Mật khẩu *',
    'email_placeholder' => 'Vui lòng nhập email',
    'password_helper' => 'Mật khẩu phải từ 8 đến 64 ký tự, chứa các ký tự a-z, A-Z, và 0-9, không bao gồm khoảng trắng và tiếng Việt có dấu',
    'remember_me' => 'Nhớ mật khẩu của tôi',
    'forgot_password' => 'Quên mật khẩu?',
    'confirm_button' => 'Xác nhận',
    'no_account' => 'Bạn chưa tài khoản?',
    'register_now' => 'Đăng ký tài khoản',
    'or' => 'hoặc',
    
    // Register page
    'register_welcome' => 'Đăng ký tài khoản 🚀',
    'register_description' => 'Đăng ký tài khoản để có thể đăng nhập hệ thống!',
    'name_label' => 'Họ tên *',
    'name_placeholder' => 'Vui lòng nhập tên',
    'password_confirm_label' => 'Nhập lại mật khẩu *',
    'phone_label' => 'Điện thoại *',
    'phone_placeholder' => 'Vui lòng nhập số điện thoại',
    'address_label' => 'Địa chỉ',
    'address_placeholder' => 'Vui lòng nhập địa chỉ',
    'province_placeholder' => 'Chọn tỉnh/thành',
    'district_placeholder' => 'Chọn quận/huyện',
    'ward_placeholder' => 'Chọn phường/xã',
    'have_account' => 'Bạn đã có sẵn tài khoản?',
    'login_now' => 'Đăng nhập ngay',
    
    // Forgot Password page
    'forgot_password_title' => 'Quên mật khẩu? 🔒',
    'forgot_password_description' => 'Nhập email của bạn và chúng tôi sẽ gửi cho bạn hướng dẫn để đặt lại mật khẩu của bạn',
    'email_placeholder_forgot' => 'Nhập email của bạn',
    'send_request' => 'Gửi yêu cầu',
    'back_to_login' => 'Quay lại đăng nhập',
    
    // OTP Verification page
    'otp_verification_title' => 'Xác thực OTP 🔒',
    'otp_description' => 'Hệ thống vừa gửi cho bạn tin nhắn có chứa mã xác nhận tài khoản, hãy kiểm tra thiết bị và nhập mã vào ô bên dưới. Xin cảm ơn!',
    'otp_note' => 'Lưu ý: Mã có hiệu lực trong vòng 2 phút.',
    'code_placeholder' => 'Nhập mã xác nhận của bạn',
    'back_button' => 'Quay lại',
    
    // Reset Password page
    'reset_password_title' => 'Đổi lại mật khẩu 🔒',
    'reset_password_description' => 'Mật khẩu mới của bạn phải khác với mật khẩu đã sử dụng trước đó',
    'new_password_label' => 'Mật khẩu mới *',
    'confirm_new_password_label' => 'Nhập lại mật khẩu mới *',
    'password_requirements' => 'Mật khẩu mới phải từ 8 đến 64 ký tự, chứa các ký tự a-z, A-Z, và 0-9, không bao gồm khoảng trắng và tiếng Việt có dấu',
];
