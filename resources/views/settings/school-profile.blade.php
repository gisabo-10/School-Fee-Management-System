@extends('layouts.admin')

@section('title', 'School Profile - SMARTFEE PRO')
@section('page_title', 'School Profile')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg border border-gray-200 dark:border-gray-700 overflow-hidden">
        <div class="p-6 border-b border-gray-200 dark:border-gray-700">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white flex items-center gap-2">
                <i class="fas fa-school text-indigo-500"></i>
                School Profile
            </h3>
        </div>
        <div class="p-6">
            <form action="{{ route('settings.school-profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="md:col-span-2">
                        <label for="school_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">School Name</label>
                        <input type="text" name="school_name" id="school_name" value="{{ setting('school_name', 'SMARTFEE PRO School') }}" class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div class="md:col-span-2">
                        <label for="school_motto" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">School Motto</label>
                        <input type="text" name="school_motto" id="school_motto" value="{{ setting('school_motto', 'Excellence in Education') }}" class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label for="school_phone" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Phone</label>
                        <input type="text" name="school_phone" id="school_phone" value="{{ setting('school_phone', '+250 788 000 000') }}" class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label for="school_email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Email</label>
                        <input type="email" name="school_email" id="school_email" value="{{ setting('school_email', 'info@smartfeepro.edu') }}" class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label for="school_website" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Website</label>
                        <input type="text" name="school_website" id="school_website" value="{{ setting('school_website', 'www.smartfeepro.rw') }}" class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label for="school_address" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Address</label>
                        <input type="text" name="school_address" id="school_address" value="{{ setting('school_address', 'Huye District, Rwanda') }}" class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div class="md:col-span-2">
                        <label for="school_logo" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">School Logo</label>
                        <input type="file" name="school_logo" id="school_logo" accept="image/*" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 dark:file:bg-indigo-900/30 dark:file:text-indigo-400">
                        @if(setting('school_logo'))
                            <p class="mt-2 text-xs text-gray-500">Current logo exists. Upload a new one to replace it.</p>
                        @endif
                    </div>
                </div>
                <div class="flex justify-end gap-3">
                    <a href="{{ route('settings.index') }}" class="px-6 py-3 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 rounded-xl font-medium hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">Cancel</a>
                    <button type="submit" class="px-6 py-3 bg-gradient-to-r from-indigo-600 to-indigo-500 text-white rounded-xl font-semibold hover:from-indigo-700 hover:to-indigo-600 transition-all duration-200 shadow-lg shadow-indigo-200 dark:shadow-indigo-900/30">
                        <i class="fas fa-save mr-2"></i>Save Profile
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
