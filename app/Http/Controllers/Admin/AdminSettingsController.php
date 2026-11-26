<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminSettingsController extends Controller
{
    /**
     * Show the settings page.
     */
    public function index()
    {
        $user = Auth::user();
        return view('admin.settings', compact('user'));
    }

    /**
     * Update personal info (name, email, phone, whatsapp, contact_email).
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name'          => 'required|string|max:255',
            'email'         => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'phone'         => 'nullable|string|max:30',
            'whatsapp'      => 'nullable|string|max:30',
            'contact_email' => 'nullable|email|max:255',
        ], [
            'name.required'  => 'يرجى إدخال الاسم الكامل',
            'email.required' => 'يرجى إدخال البريد الإلكتروني',
            'email.email'    => 'صيغة البريد الإلكتروني غير صحيحة',
            'email.unique'   => 'هذا البريد الإلكتروني مستخدم من قبل',
            'contact_email.email' => 'صيغة البريد الإلكتروني للتواصل غير صحيحة',
        ]);

        $user->update([
            'name'          => $request->name,
            'email'         => $request->email,
            'phone'         => $request->phone,
            'whatsapp'      => $request->whatsapp,
            'contact_email' => $request->contact_email,
        ]);

        return back()->with('success', '✅ تم تحديث معلومات الحساب بنجاح.');
    }

    /**
     * Update password only.
     */
    public function updatePassword(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'current_password'      => 'required',
            'new_password'          => 'required|string|min:8|confirmed',
        ], [
            'current_password.required'  => 'يرجى إدخال كلمة المرور الحالية',
            'new_password.required'      => 'يرجى إدخال كلمة المرور الجديدة',
            'new_password.min'           => 'كلمة المرور يجب أن تكون 8 أحرف على الأقل',
            'new_password.confirmed'     => 'كلمتا المرور غير متطابقتان',
        ]);

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'كلمة المرور الحالية غير صحيحة.'])->withInput();
        }

        $user->update(['password' => Hash::make($request->new_password)]);

        return back()->with('success_password', '🔒 تم تغيير كلمة المرور بنجاح.');
    }
}

