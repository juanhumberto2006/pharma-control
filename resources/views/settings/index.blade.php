@extends('layouts.app')

@section('title', __('messages.settings_title') . ' - Pharma Control')
@section('page-title', __('messages.settings_title'))
@section('page-subtitle', __('messages.settings_subtitle'))

@section('content')
<div class="max-w-2xl space-y-6">
    <!-- Profile Settings -->
    <div class="bg-white rounded-xl p-8 border border-gray-200">
        <h3 class="text-lg font-semibold text-gray-800 mb-6">{{ __('messages.settings_profile') }}</h3>
        <form method="POST" action="{{ route('settings.profile') }}" class="space-y-5">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.user_full_name') }} *</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.user_email') }} *</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.user_phone') }}</label>
                    <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.user_employee_id') }}</label>
                    <input type="text" value="{{ $user->employee_id }}" disabled class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm bg-gray-50 text-gray-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.user_role') }}</label>
                    <input type="text" value="{{ $user->role_label }}" disabled class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm bg-gray-50 text-gray-500">
                </div>
            </div>
            <button type="submit" class="px-6 py-2.5 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition-colors text-sm">{{ __('messages.settings_update_profile') }}</button>
        </form>
    </div>

    <!-- Password Settings -->
    <div class="bg-white rounded-xl p-8 border border-gray-200">
        <h3 class="text-lg font-semibold text-gray-800 mb-6">{{ __('messages.settings_change_password') }}</h3>
        <form method="POST" action="{{ route('settings.password') }}" class="space-y-5">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.settings_current_password') }} *</label>
                <input type="password" name="current_password" required class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.settings_new_password') }} *</label>
                    <input type="password" name="password" required minlength="8" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.settings_confirm_password') }} *</label>
                    <input type="password" name="password_confirmation" required class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
            </div>
            <button type="submit" class="px-6 py-2.5 bg-green-600 text-white font-medium rounded-lg hover:bg-green-700 transition-colors text-sm">{{ __('messages.settings_update_password') }}</button>
        </form>
    </div>
</div>
@endsection
