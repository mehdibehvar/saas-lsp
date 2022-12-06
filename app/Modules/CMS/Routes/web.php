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
    Route::get('/', [\Modules\CMS\Http\Controllers\CMSController::class, 'index']);
    Route::resource('posts', \Modules\CMS\Http\Controllers\PostController::class)->except('show');
    Route::resource('posts.comments', \Modules\CMS\Http\Controllers\PostCommentController::class)->shallow()->except(['show', 'create']);
    Route::get('/posts/comments', [\Modules\CMS\Http\Controllers\PostCommentController::class, 'all'])->name('posts.comments.all');
});


Route::prefix('app/cms/post')->name('cms.post.')->group(function () {
    Route::get('list', function () {
        return app_view('module.cms.post.list');
    })->name('list');
    Route::get('add', function () {
        return app_view('module.cms.post.form-add');
    })->name('add');
    Route::get('{id}/edit', function () {
        return app_view('module.cms.post.form-edit');
    })->name('edit');
});

Route::prefix('app/cms/comment')->name('cms.comment.')->group(function () {
    Route::get('list', function () {
        return app_view('module.cms.comment.list');
    })->name('list');
});

Route::prefix('app/cms')->name('cms.')->group(function () {
    Route::get('reports', function () {
        return app_view('module.cms.reports');
    })->name('reports');
    Route::get('setting', function () {
        return app_view('module.cms.setting');
    })->name('setting');
});


Route::prefix('app/core/user')->name('core.user.')->group(function () {
    Route::get('list', function () {
        return app_view('module.core.user.list');
    })->name('list');
});

Route::prefix('app/core/role')->name('core.role.')->group(function () {
    Route::get('list', function () {
        return app_view('module.core.role.list');
    })->name('list');
    Route::get('{id}/edit', function () {
        return app_view('module.core.role.form-edit');
    })->name('edit');
});

Route::prefix('app/core/term')->name('core.term.')->group(function () {
    Route::get('list', function () {
        return app_view('module.core.term.list');
    })->name('list');
});

Route::prefix('app/core/file-manager')->name('core.file.manager.')->group(function () {
    Route::get('list', function () {
        return app_view('module.core.file-manager.list');
    })->name('list');
});

Route::prefix('app/core/event')->name('core.event.')->group(function () {
    Route::get('list', function () {
        return app_view('module.core.event.list');
    })->name('list');
});

Route::prefix('app/core/persona')->name('core.persona.')->group(function () {
    Route::get('list', function () {
        return app_view('module.core.persona.list');
    })->name('list');
    Route::get('add', function () {
        return app_view('module.core.persona.form-add');
    })->name('add');
    Route::get('{id}/edit', function () {
        return app_view('module.core.persona.form-edit');
    })->name('edit');
});

Route::prefix('app/core/action-log')->name('core.action.log.')->group(function () {
    Route::get('list', function () {
        return app_view('module.core.action-log.list');
    })->name('list');
});

Route::prefix('app/core/link-shorter')->name('core.link.shorter.')->group(function () {
    Route::get('list', function () {
        return app_view('module.core.link-shorter.list');
    })->name('list');
});

Route::prefix('app/core/work-calendar')->name('core.work.calendar.')->group(function () {
    Route::get('list', function () {
        return app_view('module.core.work-calendar.list');
    })->name('list');
});

Route::prefix('app/core')->name('core.')->group(function () {
    Route::get('reports', function () {
        return app_view('module.core.reports');
    })->name('reports');
    Route::get('setting', function () {
        return app_view('module.core.setting');
    })->name('setting');
});


Route::prefix('app/okb')->name('okb.')->group(function () {
    Route::get('/', function () {
        return app_view('module.okb.list');
    })->name('list');
});

Route::prefix('app/okb')->name('okb.')->group(function () {
    Route::get('reports', function () {
        return app_view('module.okb.reports');
    })->name('reports');
    Route::get('setting', function () {
        return app_view('module.okb.setting');
    })->name('setting');
});


Route::prefix('app/me')->name('me.')->group(function () {
    Route::get('profile', function () {
        return app_view('module.me.profile.base');
    })->name('profile');
});

Route::prefix('app/me/enrollment')->name('me.enrollment.')->group(function () {
    Route::get('list', function () {
        return app_view('module.me.enrollment.list');
    })->name('list');
    Route::get('/{id}/screen', function () {
        return app_view('module.me.enrollment.screen');
    })->name('screen');
});

Route::prefix('app/me/income')->name('me.income.')->group(function () {
    Route::get('list', function () {
        return app_view('module.me.income.list');
    })->name('list');
});
