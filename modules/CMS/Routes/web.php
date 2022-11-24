<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

use Illuminate\Support\Facades\Route;

Route::prefix('cms')->group(function () {
    Route::prefix('post')->group(function () {
        Route::get('list', function () {
            return app_view('module.cms.post.list');
        })->name('cms-post-list');
        Route::get('list/add', function () {
            return app_view('module.cms.post.form-add');
        })->name('cms-post-add');
        Route::get('list/{id}/edit', function () {
            return app_view('module.cms.post.form-edit');
        })->name('cms-post-edit');
    });
    Route::get('comments', function () {
        return app_view('module.cms.comment.list');
    })->name('cms-comment');
    Route::get('reports', function () {
        return app_view('module.cms.reports');
    })->name('cms-reports');
    Route::get('setting', function () {
        return app_view('module.cms.setting');
    })->name('cms-setting');
});


Route::prefix('core')->group(function () {
    Route::get('users', function () {
        return app_view('module.core.users.list');
    })->name('core-users-list');
    Route::prefix('roles')->group(function () {
        Route::get('/', function () {
            return app_view('module.core.roles.list');
        })->name('core-roles-list');
        Route::get('{id}/edit', function () {
            return app_view('module.core.roles.form-edit');
        })->name('core-roles-edit');
    });
    Route::get('term', function () {
        return app_view('module.core.term.base');
    })->name('core-term');
    Route::get('file-manager', function () {
        return app_view('module.core.file-manager.list');
    })->name('core-file-manager');
    Route::get('events', function () {
        return app_view('module.core.events.list');
    })->name('core-events-list');
    Route::prefix('persona')->group(function () {
        Route::get('list', function () {
            return app_view('module.core.persona.list');
        })->name('core-persona-list');
        Route::get('add', function () {
            return app_view('module.core.persona.form-add');
        })->name('core-persona-add');
        Route::get('{id}/edit', function () {
            return app_view('module.core.persona.form-edit');
        })->name('core-persona-edit');
    });
    Route::get('reports', function () {
        return app_view('module.core.reports');
    })->name('core-reports');
    Route::get('action-log', function () {
        return app_view('module.core.action-log');
    })->name('core-action-log');
    Route::get('link-shorter', function () {
        return app_view('module.core.link-shorter');
    })->name('core-link-shorter');
    Route::get('work-calendar', function () {
        return app_view('module.core.work-calendar');
    })->name('core-work-calendar');
    Route::get('reports', function () {
        return app_view('module.core.reports');
    })->name('core-reports');
    Route::get('setting', function () {
        return app_view('module.core.setting');
    })->name('core-setting');
});

Route::prefix('okb')->group(function () {
    Route::get('/', function () {
        return app_view('module.okb.list');
    })->name('okb');
    Route::get('reports', function () {
        return app_view('module.okb.reports');
    })->name('okb-reports');
    Route::get('setting', function () {
        return app_view('module.okb.setting');
    })->name('okb-setting');
});
Route::prefix('me')->group(function () {
    Route::get('profile', function () {
        return app_view('module.me.profile.index');
    })->name('me-profile');
    Route::get('enrollments', function () {
        return app_view('module.me.enrollments.list');
    })->name('me-enrollments');
    Route::prefix('enrollments')->group(function () {
        Route::get('/', function () {
            return app_view('module.me.enrollments.list');
        })->name('me-enrollments-list');
        Route::get('/{id}/screen', function () {
            return app_view('module.me.enrollments.screen');
        })->name('me-enrollments-screen');
    });
    Route::get('income', function () {
        return app_view('module.me.income.list');
    })->name('me-income');
});
