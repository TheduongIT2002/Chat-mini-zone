<?php

return [
    'login' => 'Login',
    'register' => 'Register Account',
    'name_regex' => 'Please enter a valid name',
    'name_required' => 'Please enter your name',
    'name_max' => 'The name field must not exceed 128 characters',

    'email_required' => 'Please enter your email',
    'email' => 'You have not entered the correct email format',
    'email_unique' => 'This email has already been registered',
    'email_not_found' => 'Email has not been registered in the system',
    'email_exist' => 'This email has already been registered',

    'password_required' => 'Please enter your password',
    'password_min' => 'Password must be at least 8 characters',
    'password_max' => 'Password must not exceed 64 characters',
    'password_old_fail' => 'Old password is incorrect',
    'password_new_suitable' => 'New password is invalid',
    'password_auth_suitable' => 'Password is invalid',

    'password_confirm_required' => 'Please do not leave the Re-enter Password field blank',
    'password_confirm_required_with' => 'Passwords do not match',
    'password_cf_suitable' => 'Re-entered password is invalid',
    'password_confirm_required_suitable' => 'Re-entered password is invalid',

    'password_new_required' => 'Please enter new password',
    'password_new_min' => 'New password must be at least 8 characters',
    'password_new_max' => 'New password must not exceed 64 characters',

    'address_required' => 'Please enter your address',
    'phone_required' => 'Please enter your phone number',
    'phone_min' => 'Please enter a valid phone number',

    'login_fail' => 'Email or password is incorrect',

    'avatar_format' => 'Please select the correct image format',
    'avatar_file_max' => 'The file you upload must not exceed 2M',
    'avatar_required' => 'Please select an avatar',

    'level_null' => 'Please create access permissions first',
    'level_unnique' => 'This access name already exists',

    'code_required' => 'Please enter the confirmation code',
    'code_check_fail' => 'The confirmation code is incorrect. Please check again',
    'code_expired' => 'The confirmation code has expired',

    'address_max' => 'The address field must not exceed 128 characters',

    'name_web_required' => "Please enter the website name",
    'name_web_regex' => "Website name must not contain special characters",
    'name_web_max' => 'You have entered too many characters',

    'policy_required' => "You cannot leave the privacy policy blank",

    'birthday_fail' => 'Please enter a valid date of birth',
    'birthday_required' => 'Please enter your date of birth',

    'name_gr_required' => 'Please enter group name',
    'name_group_max' => 'Group name must not exceed 128 characters',
    'name_gr_regex' => 'Group name must not contain whitespace characters',
    'name_gr_unique' => 'This group name is already in use, please enter a new group name',

    'description_gr_required' => 'Please enter group description',
    'description_gr_max' => 'Group description must not exceed 255 characters',

    'title_post_gr_required' => 'Please enter post title',
    'title_post_gr_max' => 'You have entered a title exceeding 255 characters',
    'content_post_required' => 'Please enter post content',

    'comment_post_required' => 'Please enter comment content',
    'comment_post_max' => 'You have entered content exceeding 255 characters',

    'for_got_pass'  => 'Forgot Password',
    'confirm_otp'  => 'Forgot Password',

    'send_mail_success' => 'The system has sent you a confirmation code. Please check your mailbox to enter your confirmation code',

    // Login page
    'welcome_message' => 'Welcome to chat zone! 👋',
    'login_description' => 'Please login or register to access the system',
    'email_label' => 'Email *',
    'password_label' => 'Password *',
    'email_placeholder' => 'Please enter your email',
    'password_helper' => 'Password must be 8 to 64 characters, contain a-z, A-Z, and 0-9 characters, excluding spaces and Vietnamese accents',
    'remember_me' => 'Remember my password',
    'forgot_password' => 'Forgot password?',
    'confirm_button' => 'Confirm',
    'no_account' => "Don't have an account?",
    'register_now' => 'Register account',
    'or' => 'or',
    
    // Register page
    'register_welcome' => 'Register Account 🚀',
    'register_description' => 'Register an account to login to the system!',
    'name_label' => 'Full Name *',
    'name_placeholder' => 'Please enter your name',
    'password_confirm_label' => 'Re-enter Password *',
    'phone_label' => 'Phone *',
    'phone_placeholder' => 'Please enter your phone number',
    'address_label' => 'Address',
    'address_placeholder' => 'Please enter your address',
    'province_placeholder' => 'Select province/city',
    'district_placeholder' => 'Select district',
    'ward_placeholder' => 'Select ward',
    'have_account' => 'Already have an account?',
    'login_now' => 'Login now',
    
    // Forgot Password page
    'forgot_password_title' => 'Forgot Password? 🔒',
    'forgot_password_description' => 'Enter your email and we will send you instructions to reset your password',
    'email_placeholder_forgot' => 'Enter your email',
    'send_request' => 'Send Request',
    'back_to_login' => 'Back to Login',
    
    // OTP Verification page
    'otp_verification_title' => 'OTP Verification 🔒',
    'otp_description' => 'The system has just sent you a message containing the account verification code, please check your device and enter the code in the box below. Thank you!',
    'otp_note' => 'Note: The code is valid for 2 minutes.',
    'code_placeholder' => 'Enter your verification code',
    'back_button' => 'Back',
    
    // Reset Password page
    'reset_password_title' => 'Reset Password 🔒',
    'reset_password_description' => 'Your new password must be different from previously used passwords',
    'new_password_label' => 'New Password *',
    'confirm_new_password_label' => 'Re-enter New Password *',
    'password_requirements' => 'New password must be 8 to 64 characters, contain a-z, A-Z, and 0-9 characters, excluding spaces and Vietnamese accents',
];
