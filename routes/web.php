// Master data — izin granular per menu
        Route::prefix('master')->group(function () {
            Route::get('/religions', Religion::class)->middleware('permission:manage-religions')->name('religions');
            Route::get('/marital-status', MaritalStatus::class)->middleware('permission:manage-marital-status')->name('maritalstatus');
            Route::get('/department', Department::class)->middleware('permission:manage-departments')->name('department');
            Route::get('/position', Position::class)->middleware('permission:manage-positions')->name('position');
            Route::get('/rank-menu', \App\Livewire\MasterRankMenu::class)->middleware('permission:manage-positions')->name('rank-menu');
            Route::get('/users', Users::class)->middleware('permission:manage-users')->name('users');
            Route::get('/roles-permissions', RolePermissionManager::class)->middleware('permission:manage-role-permission')->name('roles-permissions');
            // New Role Menu management page
            Route::get('/role-menu', \App\Livewire\RoleMenuManager::class)->middleware('permission:manage-role-menu')->name('role-menu');
        });