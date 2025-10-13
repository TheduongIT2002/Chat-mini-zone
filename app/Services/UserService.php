<?php

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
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
        ]);

        // Update basic fields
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

        // Handle avatar upload
        if ($req->hasFile('avatar')) {
            $avatar = $req->file('avatar');
            
            // Delete old avatar if exists
            if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                Storage::disk('public')->delete($user->avatar);
            }
            
            // Generate unique filename
            $filename = 'avatar_' . $user->id . '_' . time() . '.' . $avatar->getClientOriginalExtension();
            
            // Store file
            $path = $avatar->storeAs('uploads/avatars', $filename, 'public');
            
            // Update user avatar path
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
}



