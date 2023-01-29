<?php

use Illuminate\Support\Facades\Route;
use Modules\LMS\Http\Controllers\Review\ReviewController;
use Modules\LMS\Http\Controllers\Note\NoteController;
use Modules\LMS\Http\Controllers\Product\ProductController;

Route::prefix('lms/product')->group(function () {
    Route::get('list', [ProductController::class, 'list'])->name('lms.product.list');
    Route::get('add', [ProductController::class, 'add'])->name('lms.product.add');
    Route::post('save', [ProductController::class, 'save'])->name('lms.product.save');
    Route::get('{id}/edit', [ProductController::class, 'edit'])->name('lms.product.edit');
    Route::get('{slug}/editor', [ProductController::class, 'productItemsEditor'])->name('lms.product.editor');
    Route::get('{id}/payment_plans', function () {
        return app_view('module.lms.product.product-payment-plans');
    })->name('lms.product.payment.plans');
    Route::put('orders', [ProductController::class, 'updateOrders'])->name('lms.product.orders.update');
    Route::post('chapter', [ProductController::class, 'addChapter'])->name('lms.product.chapter.add');
});

Route::prefix('lms/enrollment')->group(function () {
    Route::get('list', function () {
        return app_view('module.lms.enrollment.list');
    })->name('lms-enrollment-list');
});

Route::prefix('lms/kata')->group(function () {
    Route::get('list', function () {
        return app_view('module.lms.kata.list');
    })->name('lms-kata-list');
});

Route::prefix('lms/quiz')->group(function () {
    Route::get('list', function () {
        return app_view('module.lms.quiz.list');
    })->name('lms-quiz-list');
});

Route::prefix('lms/teacher')->group(function () {
    Route::get('list', function () {
        return app_view('module.lms.teacher.list');
    })->name('lms-teacher-list');
});

Route::prefix('lms/mentor')->group(function () {
    Route::get('list', function () {
        return app_view('module.lms.mentor.list');
    })->name('lms-mentor-list');
});

Route::prefix('lms/qc')->group(function () {
    Route::get('list', function () {
        return app_view('module.lms.qc.list');
    })->name('lms-qc-list');
});

Route::prefix('lms/review')->group(function () {
    Route::get('list', [ReviewController::class, 'list'])->name('lms.review.list');
    Route::post('add', [ReviewController::class, 'add'])->name('lms.review.add');
    Route::put('{review:id}/update', [ReviewController::class, 'update'])->name('lms.review.update');
});

Route::prefix('lms/note')->group(function () {
    Route::post('add', [NoteController::class, 'add']);
    Route::delete('{note:id}/remove', [NoteController::class, 'remove']);
});

Route::prefix('lms/document')->group(function () {
    Route::get('list', function () {
        return app_view('module.lms.document.list');
    })->name('lms-document-list');
});

Route::prefix('lms')->group(function () {
    Route::get('reports', function () {
        return app_view('module.lms.reports');
    })->name('lms-reports');
    Route::get('setting', function () {
        return app_view('module.lms.setting');
    })->name('lms-setting');
});

Route::prefix('lms/career-path')->group(function () {
    Route::get('list', function () {
        return app_view('module.lms.career-path.list');
    })->name('lms.career.path.list');
    Route::get('add', function () {
        return app_view('module.lms.career-path.add-form');
    })->name('lms.career.path.add');
    Route::get('{id}/edit', function () {
        return app_view('module.lms.career-path.add-form');
    })->name('lms.career.path.edit');
});


/*Router::post('app/item/visited', [UserItemController::class, 'logVisit']);
Router::post('app/item/started', [UserItemController::class,'logStart']);
Router::post('app/item/completed', [UserItemController::class,'logComplete']);


# manage products
Router::get('app/all-products', [PanelController::class, 'list']);
Router::get('app/product/add', [PanelController::class, 'add']);
Router::get('app/product/{id}/edit', [PanelController::class, 'edit']);
Router::post('app/product/save', [PanelController::class, 'save']);
Router::get('app/product-editor/{slug}', [PanelController::class, 'productItemsEditor']);
Router::post('app/product/{slug}/chapters', [PanelController::class, 'addChapter']);
Router::post('app/product/items', [PanelController::class, 'addItem']);
Router::post('app/product/items/orders', [PanelController::class, 'updateOrders']);
Router::post('app/product/{id}/import-chapters', [PanelController::class, 'importChapters']);

# product payment plans
Router::get('app/product/{id}/plans', [PaymentPlanController::class, 'list']);
Router::post('app/payment-plan/add', [PaymentPlanController::class, 'add']);
Router::post('app/payment-plan/{id}/edit', [PaymentPlanController::class, 'edit']);


#front chapter screen
Router::get('app/chapter/{chapter_id}',[ChapterController::class,'screen']);
Router::get('app/chapter/{chapter_id}/item/{item_id}',[ChapterController::class,'screen']);


#front course screen
Router::get('app/product/{slug}',[FrontController::class,'showProduct']);//->addMiddleware(new \App\Middlewares\SyncSpotPlayer());
Router::get('app/product/{slug}/item/{item_id}',[FrontController::class,'showProduct']);//->addMiddleware(new \App\Middlewares\SyncSpotPlayer());
Router::post('app/product/{slug}/item/{item_id}/notes',[NotesController::class,'store']);
Router::post('app/product/notes/remove',[NotesController::class,'remove']);


# product-editor
Router::post('app/product/items/delete', [ProductItemsController::class, 'remove']);
Router::post('app/product/items/toggle', [ProductItemsController::class, 'toggle']);
Router::get('app/product/items/{id}/edit-form', [ProductItemsController::class, 'editProductItem']);
Router::get('app/product/items/{id}/attachments-form', [ProductItemsController::class, 'attachmentForm']);
Router::post('app/product/items/attachments', [ProductItemsController::class, 'addAttachment']);
Router::post('app/product/items/schedule', [ProductItemsController::class, 'schedule']);
Router::post('app/product/items/attachments/remove', [ProductItemsController::class, 'removeAttachment']);
Router::post('app/product/items/update', [ProductItemsController::class, 'updateProductItem']);


#reviews
Router::post('app/review/add',[ReviewController::class, 'add']);
Router::post('app/review/{id}/edit',[ReviewController::class, 'edit']);


#api routes
Router::get('app/api/categories',[CategoriesController::class,'list']);
Router::get('app/api/tags',[TagsController::class,'list']);

Router::get('app/api/products',[ProductsController::class,'list']);
Router::get('app/api/chapters',[ProductsController::class,'chapters']);
Router::get('app/api/majazi',[ProductsController::class,'majazi']);
Router::get('app/api/plans',[ProductsController::class,'plans']);

Router::get('app/api/teachers',[UsersController::class,'teachersList']);
Router::get('app/api/users',[UsersController::class,'usersList']);


Router::get('app/api/leads',[LeadController::class,'list']);*/
