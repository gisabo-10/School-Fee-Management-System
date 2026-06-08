@extends('layouts.admin')

@section('title', 'Database Backup - SMARTFEE PRO')
@section('page_title', 'Database Backup')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <!-- Create Backup -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg border border-gray-200 dark:border-gray-700 overflow-hidden">
        <div class="p-6 border-b border-gray-200 dark:border-gray-700">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white flex items-center gap-2">
                <i class="fas fa-database text-amber-500"></i>
                Database Backup
            </h3>
        </div>
        <div class="p-6">
            <p class="text-sm text-gray-600 dark:text-gray-400 mb-6">
                Create a backup of the entire database. Backups are stored on the server and can be downloaded.
            </p>
            <form action="{{ route('settings.backup.run') }}" method="POST">
                @csrf
                <button type="submit" class="px-6 py-3 bg-gradient-to-r from-amber-600 to-amber-500 text-white rounded-xl font-semibold hover:from-amber-700 hover:to-amber-600 transition-all duration-200 shadow-lg shadow-amber-200 dark:shadow-amber-900/30">
                    <i class="fas fa-download mr-2"></i>Create Database Backup
                </button>
            </form>
        </div>
    </div>

    <!-- Info Card -->
    <div class="bg-gradient-to-r from-indigo-50 to-purple-50 dark:from-indigo-900/10 dark:to-purple-900/10 rounded-2xl p-6 border border-indigo-100 dark:border-indigo-800/30">
        <div class="flex items-start gap-4">
            <div class="w-10 h-10 rounded-xl bg-indigo-100 dark:bg-indigo-900/30 flex items-center justify-center shrink-0">
                <i class="fas fa-shield-alt text-indigo-600 dark:text-indigo-400"></i>
            </div>
            <div>
                <h4 class="font-medium text-gray-900 dark:text-white mb-1">Backup Information</h4>
                <ul class="text-sm text-gray-600 dark:text-gray-400 space-y-1">
                    <li><i class="fas fa-check-circle text-emerald-500 mr-2"></i>Automatic backups protect your data</li>
                    <li><i class="fas fa-check-circle text-emerald-500 mr-2"></i>Backups include all student, payment, and fee records</li>
                    <li><i class="fas fa-check-circle text-emerald-500 mr-2"></i>Regular backups are recommended (weekly)</li>
                    <li><i class="fas fa-info-circle text-indigo-500 mr-2"></i>Backup location: <code class="text-xs bg-gray-100 dark:bg-gray-700 px-2 py-0.5 rounded">storage/app/backups/</code></li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Restore Card -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg border border-gray-200 dark:border-gray-700 overflow-hidden">
        <div class="p-6 border-b border-gray-200 dark:border-gray-700">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white flex items-center gap-2">
                <i class="fas fa-upload text-emerald-500"></i>
                Restore from Backup
            </h3>
        </div>
        <div class="p-6">
            <p class="text-sm text-amber-600 dark:text-amber-400 mb-4">
                <i class="fas fa-exclamation-triangle mr-1"></i>
                Restoring will overwrite all current data. This action cannot be undone.
            </p>
            <form action="{{ route('settings.restore') }}" method="POST" enctype="multipart/form-data" class="flex items-end gap-3">
                @csrf
                <div class="flex-1">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Select Backup File (.sql or .zip)</label>
                    <input type="file" name="backup_file" accept=".sql,.zip" required class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 dark:file:bg-indigo-900/30 dark:file:text-indigo-400">
                </div>
                <button type="submit" class="px-6 py-3 bg-gradient-to-r from-red-600 to-red-500 text-white rounded-xl font-semibold hover:from-red-700 hover:to-red-600 transition-all duration-200 shadow-lg shadow-red-200 dark:shadow-red-900/30">
                    <i class="fas fa-upload mr-2"></i>Restore
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
