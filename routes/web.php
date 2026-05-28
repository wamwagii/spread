<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/check-config', function () {
    $panel = app(\Filament\FilamentManager::class)->getPanel('admin');
    return [
        'database_notifications_enabled' => method_exists($panel, 'hasDatabaseNotifications') ? 'Check config' : 'Method not found',
        'panel_path' => $panel->getPath(),
        'auth_guard' => $panel->getAuthGuard(),
    ];
});