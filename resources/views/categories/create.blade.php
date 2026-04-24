@extends('layouts.app')

@section('title', __('messages.cat_create_title') . ' - Pharma Control')
@section('page-title', __('messages.cat_create_title'))
@section('page-subtitle', __('messages.cat_create_subtitle'))

@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded-xl p-8 border border-gray-200">
        <form method="POST" action="{{ route('categories.store') }}" class="space-y-5">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.cat_name') }} *</label>
                <input type="text" name="name" value="{{ old('name') }}" required class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('name') border-red-500 @enderror">
                @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.cat_description') }}</label>
                <textarea name="description" rows="2" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">{{ old('description') }}</textarea>
            </div>
            <div class="flex gap-3 pt-4">
                <button type="submit" class="px-6 py-2.5 bg-green-600 text-white font-medium rounded-lg hover:bg-green-700 transition-colors text-sm">{{ __('messages.cat_create_btn') }}</button>
                <a href="{{ route('categories.index') }}" class="px-6 py-2.5 bg-gray-100 text-gray-700 font-medium rounded-lg hover:bg-gray-200 transition-colors text-sm">{{ __('messages.cat_cancel') }}</a>
            </div>
        </form>
    </div>
</div>
@endsection
