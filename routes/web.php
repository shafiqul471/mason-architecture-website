<?php

use App\Http\Controllers\backend\AdminController;
use App\Http\Controllers\backend\CategoryController;
use App\Http\Controllers\backend\ProjectController;
use App\Http\Controllers\backend\SiteSettingController;
use App\Http\Controllers\backend\SubcategoryController;
use App\Http\Controllers\backend\SocialLoginController;
use App\Http\Controllers\backend\TeamController;
use App\Http\Controllers\frontend\ContactController;
use App\Http\Controllers\frontend\FrontendController;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;



//Frontend controller route

Route::get('/', [FrontendController::class, 'home'])->name('home');

Route::get('/project/{slug}', [FrontendController::class, 'project'])->name('project');
Route::get('/team-membar', [FrontendController::class, 'team'])->name('team');
Route::get('/news', [FrontendController::class, 'news'])->name('news');
Route::get('/studio', [FrontendController::class, 'studio'])->name('studio');
Route::get('/contact', [FrontendController::class, 'contact'])->name('contact');
Route::get('/project/details/{slug}', [FrontendController::class, 'show'])->name('project.details');



//contact
Route::post('/contacts', [ContactController::class, 'store'])->name('contact.submit');


//backend controller route
Route::prefix('admin')->group(function () {

    Route::get('/', [AdminController::class, 'login'])->name('admin.login');
    Route::post('/authenticate', [AdminController::class, 'authenticate'])->name('admin.authenticate');


    //middleware group
    Route::middleware(['admin_login'])->group(function () {

        Route::get('/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
        Route::post('/logout', [AdminController::class, 'logout'])->name('admin.logout');

        Route::get('/profile/edit', [AdminController::class, 'edit'])->name('profile_edit');
        Route::put('/profile/update', [AdminController::class, 'update'])->name('profile_update');

        //Category
        Route::get('/categories', [CategoryController::class, 'index'])->name('category_index');
        Route::get('/categories/create', [CategoryController::class, 'create'])->name('category_create');
        Route::post('/categories/store', [CategoryController::class, 'store'])->name('category_store');
        Route::get('/category/status-toggle/{id}', [CategoryController::class, 'toggleStatus'])->name('category.status.toggle');
        Route::get('/categories/{id}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
        Route::put('/categories/{id}', [CategoryController::class, 'update'])->name('categories.update');
        Route::delete('/categories/{id}', [CategoryController::class, 'destroy'])->name('categories.destroy');


        //Sub-Category
        Route::get('/subcategories', [SubcategoryController::class, 'index'])->name('subcategory_index');
        Route::get('/subcategories/create', [SubcategoryController::class, 'create'])->name('subcategory_create');
        Route::post('/subcategories/store', [SubcategoryController::class, 'store'])->name('subcategory_store');
        Route::get('/subcategory/status-toggle/{id}', [SubcategoryController::class, 'toggleStatus'])->name('subcategory.status.toggle');
        Route::get('/subcategories/{id}/edit', [SubcategoryController::class, 'edit'])->name('subcategories.edit');
        Route::put('/subcategories/{id}', [SubcategoryController::class, 'update'])->name('subcategories.update');
        Route::delete('/subcategories/{id}', [SubcategoryController::class, 'destroy'])->name('subcategories.destroy');


        //Project
        Route::get('/project', [ProjectController::class, 'index'])->name('project_index');
        Route::get('/project/create', [ProjectController::class, 'create'])->name('project_create');
        Route::post('/project/store', [ProjectController::class, 'store'])->name('project_store');
        Route::get('/project/status-toggle/{id}', [ProjectController::class, 'toggleStatus'])->name('project.status.toggle');
        Route::get('/project/{id}/edit', [ProjectController::class, 'edit'])->name('project.edit');
        Route::put('/project/{id}', [ProjectController::class, 'update'])->name('project.update');
        Route::delete('/project/{id}', [ProjectController::class, 'destroy'])->name('projects_destroy');

        //team
        Route::get('/team', [TeamController::class, 'index'])->name('team_index');
        Route::get('/team/create', [TeamController::class, 'create'])->name('team_create');
        Route::post('/team/store', [teamController::class, 'store'])->name('team_store');
        Route::get('/team/status-toggle/{id}', [teamController::class, 'toggleStatus'])->name('team.status.toggle');
        Route::get('/team/{id}/edit', [teamController::class, 'edit'])->name('team.edit');
        Route::put('/team/{id}', [teamController::class, 'update'])->name('team.update');
        Route::delete('/team/{id}', [teamController::class, 'destroy'])->name('teams_destroy');


        //site setting
        Route::get('/website-setting/edit', [SiteSettingController::class, 'edit'])->name('site.setting.edit');
        Route::put('/site-setting/update', [SiteSettingController::class, 'update'])->name('site.setting.update');
        Route::put('/meta-tag/update', [SiteSettingController::class, 'metaTag'])->name('meta.tag.update');

        //social link
        Route::get('/sociallink', [SocialLoginController::class, 'index'])->name('sociallink_index');
        Route::get('/sociallink/create', [SocialLoginController::class, 'create'])->name('sociallink_create');
        Route::post('/sociallink/store', [SocialLoginController::class, 'store'])->name('sociallink_store');
        Route::get('/sociallink/status-toggle/{id}', [SocialLoginController::class, 'toggleStatus'])->name('sociallink.status.toggle');
        Route::get('/sociallink/{id}/edit', [SocialLoginController::class, 'edit'])->name('sociallink.edit');
        Route::put('/sociallink/{id}', [SocialLoginController::class, 'update'])->name('sociallink.update');
        Route::delete('/sociallink/{id}', [SocialLoginController::class, 'destroy'])->name('sociallinks_destroy');

        //contact
        Route::get('/contacts', [ContactController::class, 'index'])->name('contact.index');
        Route::delete('/contacts/{id}', [ContactController::class, 'destroy'])->name('contacts.destroy');
    });
});
Route::get('/check-password', function () {
    $admin = Admin::where('email', 'admin@gmail.com')->first();

    if ($admin && Hash::check('123456', $admin->password)) {
        dd('Password OK');
    } else {
        dd('Password Mismatch');
    }
});

Route::fallback(function () {
    return view('backend.pages.error404_custom');
});
