<?php

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserService
{
    public function updateProfile(Request $req)
    {
        $user = auth()->user();
    
        // Validate request
        $validated = $req->validate([
            'name' => 'sometimes|string|max:255',
            'phone' => 'sometimes|string|max:20',
            'address' => 'sometimes|string|max:500',
            'province' => 'sometimes|string|max:100',
            'district' => 'sometimes|string|max:100',
            'wards' => 'sometimes|string|max:100',
            'birthday' => 'sometimes|date',
            'avatar' => 'sometimes|image|mimes:jpeg,png,jpg,gif', 
            'user_id' => 'sometimes|string|max:100',
        ]);

        
        if ($req->has('name')) {
            $user->name = $req->name;
        }
        if ($req->has('phone')) {
            $user->phone = $req->phone;
        }
        if ($req->has('address')) {
            $user->address = $req->address;
        }
        if ($req->has('province')) {
            $user->province = $req->province;
        }
        if ($req->has('district')) {
            $user->district = $req->district;
        }
        if ($req->has('wards')) {
            $user->wards = $req->wards;
        }
        if ($req->has('birthday')) {
            $user->birthday = $req->birthday;
        }
        if ($req->has('user_id')) {
            $user->user_id = $req->user_id;
        }

       
        if ($req->hasFile('avatar')) {
            $avatar = $req->file('avatar');
            
          
            if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                Storage::disk('public')->delete($user->avatar);
            }
            
        
            $filename = 'avatar_' . $user->id . '_' . time() . '.' . $avatar->getClientOriginalExtension();
            
          
            $path = $avatar->storeAs('uploads/avatars', $filename, 'public');
            
         
            $user->avatar = $path;
        }

        $user->save();
        
        return [
            'status' => 200,
            'message' => 'Cập nhật profile thành công!',
            'data' => [
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'address' => $user->address,
                'province' => $user->province,
                'district' => $user->district,
                'wards' => $user->wards,
                'avatar' => $user->avatar ? Storage::url($user->avatar) : null,
            ]
        ];
    }

    public function changePassword(Request $req)
    {
        $user = auth()->user();
        
        // Validate request
        $validated = $req->validate([
            'oldpswd' => 'required|string',
            'newpswd' => 'required|string|min:6',
            'repswd' => 'required|string|same:newpswd',
        ], [
            'oldpswd.required' => 'Vui lòng nhập mật khẩu cũ',
            'newpswd.required' => 'Vui lòng nhập mật khẩu mới',
            'newpswd.min' => 'Mật khẩu mới phải có ít nhất 6 ký tự',
            'repswd.required' => 'Vui lòng nhập lại mật khẩu mới',
            'repswd.same' => 'Mật khẩu nhập lại không khớp',
        ]);

        // Kiểm tra mật khẩu cũ có đúng không
        if (!Hash::check($req->oldpswd, $user->password)) {
            throw new \Exception('Mật khẩu cũ không đúng');
        }

        // Kiểm tra mật khẩu mới không được trùng với mật khẩu cũ
        if (Hash::check($req->newpswd, $user->password)) {
            throw new \Exception('Mật khẩu mới không được trùng với mật khẩu cũ');
        }

        // Cập nhật mật khẩu mới
        $user->password = Hash::make($req->newpswd);
        $user->save();

        return [
            'status' => 200,
            'message' => 'Đổi mật khẩu thành công!',
        ];
    }

    public function updateBanner(Request $req)
    {
        $user = auth()->user();
        
        // Validate request
        $validated = $req->validate([
            'banner' => 'required|image|mimes:jpeg,png,jpg,gif|max:5120',
        ], [
            'banner.required' => 'Vui lòng chọn ảnh bìa',
            'banner.image' => 'File phải là hình ảnh',
            'banner.mimes' => 'Ảnh bìa phải có định dạng: jpeg, png, jpg, gif',
            'banner.max' => 'Ảnh bìa không được vượt quá 5MB',
        ]);

        if ($req->hasFile('banner')) {
            $banner = $req->file('banner');
            
            // Delete old banner if exists
            if ($user->banner && Storage::disk('public')->exists($user->banner)) {
                Storage::disk('public')->delete($user->banner);
            }
            
            // Generate unique filename
            $filename = 'banner_' . $user->id . '_' . time() . '.' . $banner->getClientOriginalExtension();
            
            // Store banner
            $path = $banner->storeAs('uploads/banners', $filename, 'public');
            
            // Update user banner
            $user->banner = $path;
            $user->save();
            
            return [
                'success' => true,
                'status' => 200,
                'message' => 'Cập nhật ảnh bìa thành công!',
                'banner_url' => Storage::url($path),
            ];
        }

        throw new \Exception('Không tìm thấy file ảnh bìa');
    }
}



