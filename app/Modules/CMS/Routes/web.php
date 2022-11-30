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

Route::prefix('cms')->name('cms.')->group(function () {
    Route::get('/', [\Modules\CMS\Http\Controllers\Web\CMSController::class, 'index']);
    Route::resource('posts', \Modules\CMS\Http\Controllers\Web\PostController::class)->except('show');
    Route::resource('posts.comments', \Modules\CMS\Http\Controllers\Web\PostCommentController::class)->shallow()->except(['show', 'create']);
    Route::get('/posts/comments', [\Modules\CMS\Http\Controllers\Web\PostCommentController::class, 'all'])->name('posts.comments.all');
});


Route::prefix('cms/post')->group(function () {
    Route::get('list', function () {
        return app_view('module.cms.post.list');
    })->name('cms-post-list');
    Route::get('add', function () {
        return app_view('module.cms.post.form-add');
    })->name('cms-post-add');
    Route::get('{id}/edit', function () {
        return app_view('module.cms.post.form-edit');
    })->name('cms-post-edit');
});

Route::prefix('cms/comment')->group(function () {
    Route::get('list', function () {
        return app_view('module.cms.comment.list');
    })->name('cms-comment-list');
});

Route::prefix('cms')->group(function () {
    Route::get('reports', function () {
        return app_view('module.cms.reports');
    })->name('cms-reports');
    Route::get('setting', function () {
        return app_view('module.cms.setting');
    })->name('cms-setting');
});


Route::prefix('core/user')->group(function () {
    Route::get('list', function () {
        return app_view('module.core.user.list');
    })->name('core-user-list');
});

Route::prefix('core/role')->group(function () {
    Route::get('list', function () {
        return app_view('module.core.role.list');
    })->name('core-role-list');
    Route::get('{id}/edit', function () {
        return app_view('module.core.role.form-edit');
    })->name('core-role-edit');
});

Route::prefix('core/term')->group(function () {
    Route::get('list', function () {
        return app_view('module.core.term.list');
    })->name('core-term-list');
});

Route::prefix('core/file-manager')->group(function () {
    Route::get('list', function () {
        return app_view('module.core.file-manager.list');
    })->name('core-file-manager-list');
});

Route::prefix('core/event')->group(function () {
    Route::get('list', function () {
        return app_view('module.core.event.list');
    })->name('core-event-list');
});

Route::prefix('core/persona')->group(function () {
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

Route::prefix('core/action-log')->group(function () {
    Route::get('list', function () {
        return app_view('module.core.action-log.list');
    })->name('core-action-log-list');
});

Route::prefix('core/link-shorter')->group(function () {
    Route::get('list', function () {
        return app_view('module.core.link-shorter.list');
    })->name('core-link-shorter-list');
});

Route::prefix('core/work-calendar')->group(function () {
    Route::get('list', function () {
        return app_view('module.core.work-calendar.list');
    })->name('core-work-calendar-list');
});

Route::prefix('core')->group(function () {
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
    })->name('okb-list');
});

Route::prefix('okb')->group(function () {
    Route::get('reports', function () {
        return app_view('module.okb.reports');
    })->name('okb-reports');
    Route::get('setting', function () {
        return app_view('module.okb.setting');
    })->name('okb-setting');
});


Route::prefix('me')->group(function () {
    Route::get('profile', function () {
        return app_view('module.me.profile.base');
    })->name('me-profile');
});

Route::prefix('me/enrollment')->group(function () {
    Route::get('list', function () {
        return app_view('module.me.enrollment.list');
    })->name('me-enrollment-list');
    Route::get('/{id}/screen', function () {
        return app_view('module.me.enrollment.screen');
    })->name('me-enrollment-screen');
});

Route::prefix('me/income')->group(function () {
    Route::get('list', function () {
        return app_view('module.me.income.list');
    })->name('me-income-list');
});
