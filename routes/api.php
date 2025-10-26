<?php

use App\Enums\UserRoleEnum;
use App\Helpers\TransactionHelper;
use App\Http\Controllers\HealthCheckAnswerController;
use App\Http\Controllers\HealthCheckController;
use App\Http\Controllers\HealthScreeningController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\TrainingController;
use App\Http\Controllers\News\NewsController;
use App\Http\Controllers\AdminProfileController;
use App\Http\Controllers\CustomerProfileController;
use App\Http\Controllers\HomeBannerController;
use App\Http\Controllers\Service\ServiceController;
use App\Http\Controllers\TrainingRegisterController;
use App\Http\Controllers\TrainingCertificateController;
use App\Http\Controllers\ProfileWebsite\ProfileWebsiteController;
use App\Http\Controllers\TransactionController;

Route::middleware(['enable.cors', 'throttle:api'])->group(function () {
    Route::prefix('auth')->group(function () {
        Route::post('login', [UserController::class, 'login']);
        Route::post("registrasi", [UserController::class, 'store']);
        Route::get('google', [UserController::class, 'redirect']);
        Route::get('google/callback', [UserController::class, 'callback']);
        Route::post('google/v2/callback', [UserController::class, 'callbackV2']);
        Route::post('forgot-password', [UserController::class, 'forgotPassword']);
        Route::post('reset-password', [UserController::class, 'resetPassword']);

        Route::middleware('auth:sanctum')->group(function () {
            Route::post('logout', [UserController::class, 'logout']);
        });
    });

    Route::middleware(['auth:sanctum'])->group(function () {
        Route::get('users/list-data-paginate', [UserController::class, 'listPaginate']);
        Route::apiResources([
            'users' => UserController::class,
        ]);
        // admin role
        Route::middleware(['role:' . UserRoleEnum::getAuthorizedRoles()])->group(function () {
            // teams
            Route::prefix('teams')->group(function () {
                Route::get('trash', [TeamController::class, 'trash']);
                Route::get('cards', [TeamController::class, 'cards']);
                Route::patch('{id}/restore', [TeamController::class, 'restore']);
                Route::delete('{id}/force-delete', [TeamController::class, 'forceDelete']);
            });
            Route::apiResource('teams', TeamController::class)->except(['index']);

            //news
            Route::prefix('news')->group(function () {
                Route::get('trash', [NewsController::class, 'trash']);
                Route::get('cards', [NewsController::class, 'stats']);
                Route::patch('{id}/publish', [NewsController::class, 'publish']);
                Route::patch('{id}/unpublish', [NewsController::class, 'unpublish']);
                Route::patch('{id}/restore', [NewsController::class, 'restore']);
                Route::delete('{id}/force-delete', [NewsController::class, 'forceDelete']);
            });
            Route::apiResource('news', NewsController::class)->except(['index']);

            // products
            Route::prefix('products')->group(function () {
                Route::get('trash', [ProductController::class, 'trash']);
                Route::get('cards', [ProductController::class, 'cards']);
                Route::patch('{id}/publish', [ProductController::class, 'publish']);
                Route::patch('{id}/unpublish', [ProductController::class, 'unpublish']);
                Route::patch('{id}/restore', [ProductController::class, 'restore']);
                Route::delete('{id}/force-delete', [ProductController::class, 'forceDelete']);
            });
            Route::apiResource('products', ProductController::class)->except(['index']);

            //articles
            Route::prefix('articles')->group(function () {
                Route::get('drafts', [ArticleController::class, 'drafts']);
                Route::get('trash', [ArticleController::class, 'trash']);
                Route::put('{id}/publish', [ArticleController::class, 'publish']);
                Route::put('{id}/unpublish', [ArticleController::class, 'unpublish']);
                Route::put('{id}/restore', [ArticleController::class, 'restore']);
                Route::delete('{id}/force-delete', [ArticleController::class, 'forceDelete']);
            });
            Route::apiResource('articles', ArticleController::class)->except(['index']);

            //get profile admin
            Route::get('/admin/profile', [AdminProfileController::class, 'show']);

            // Health Screening
            Route::prefix('admin/health-screenings')->group(function () {
                Route::get('/trash', [HealthScreeningController::class, 'trash']);
                Route::post('/{id}/restore', [HealthScreeningController::class, 'restore']);
                Route::delete('/{id}/force', [HealthScreeningController::class, 'forceDelete']);
                Route::get('/{id}/questionnaires', [HealthScreeningController::class, 'questionnaireIndex']);
                Route::get('/slug/{slug}', [HealthScreeningController::class, 'showBySlug']);

            });
             Route::apiResource('admin/health-screenings', HealthScreeningController::class);
            //health check
            Route::prefix('health-checks')->group(function () {
                Route::get('/by-screening/{screeningId}', [HealthCheckController::class, 'index']);
                Route::get('/{id}', [HealthCheckController::class, 'show']);
                Route::put('/{id}', [HealthCheckController::class, 'update']);
                Route::delete('/{id}', [HealthCheckController::class, 'destroy']);
            });

            //categories
            Route::prefix('categories')->group(function () {
                Route::get('trash', [CategoryController::class, 'trash']);
                Route::delete('{id}/force', [CategoryController::class, 'forceDestroy']);
                Route::post('{id}/restore', [CategoryController::class, 'restore']);
            });
            Route::apiResource('categories', CategoryController::class)->except(['index', 'show']);

            // Trainings
            Route::prefix('trainings')->group(function () {
                Route::get('details/{id}', [TrainingController::class, 'details']);
                Route::get('upcoming', [TrainingController::class, 'upcoming']);
                Route::get('trash', [TrainingController::class, 'trash']);
                Route::patch('{id}/restore', [TrainingController::class, 'restore']);
                Route::delete('{id}/force-delete', [TrainingController::class, 'forceDelete']);
            });
            Route::apiResource('trainings', TrainingController::class)->except(['index']);

            // Training Register
            Route::prefix('training-register')->group(function () {
                Route::get('cards', [TrainingRegisterController::class, 'cards']);
                Route::get('trash', [TrainingRegisterController::class, 'trash']);
                Route::patch('{id}/restore', [TrainingRegisterController::class, 'restore']);
                Route::delete('{id}/force-delete', [TrainingRegisterController::class, 'forceDelete']);
            });
            Route::apiResource('admin/training-register', TrainingRegisterController::class);

            //service
            Route::prefix('service')->group(function () {
                Route::get('cards', [ServiceController::class, 'cards']);
                Route::get('trash', [ServiceController::class, 'trash']);
                Route::post('{id}/restore', [ServiceController::class, 'restore']);
                Route::delete('{id}/force', [ServiceController::class, 'forceDelete']);
            });
            Route::apiResource('service', ServiceController::class)->except('index');

            //get profile admin
            Route::get('admin/profile', [AdminProfileController::class, 'show']);
            Route::put('admin/profile', [AdminProfileController::class, 'update']);

            // Contact
            Route::apiResource('contacts', ContactController::class)->except(['update', 'store']);

            // Profile Website
            Route::prefix('profile-website')->group(function () {
                Route::put('', [ProfileWebsiteController::class, 'update']);
                Route::post('', [ProfileWebsiteController::class, 'store']);
                Route::delete('', [ProfileWebsiteController::class, 'destroy']);
            });

            Route::apiResource('profile-website', ProfileWebsiteController::class)->except('index', 'show');

            //Home Banner
            Route::put('/home-banners/{homeBanner}', [HomeBannerController::class, 'update']);
            Route::get('/home-banners/list-data-paginate', [HomeBannerController::class, 'listPaginate']);
            Route::apiResource('home-banners', HomeBannerController::class)->except(['update', 'index']);
            //Transaction
            Route::get('/tripay/channels', function () {
                return response()->json(TransactionHelper::getPaymentChannels());
            });
            Route::get('/transactions/list-data-paginate', [TransactionController::class, 'listPaginate']);
            Route::apiResource('transactions', TransactionController::class)->except('store');

            // Management user
            Route::post('admin/user-management', [UserController::class, 'createUser']);
            Route::get('admin/user-management/{id}', [UserController::class, 'getUser']);
            Route::put('admin/user-management/{id}', [UserController::class, 'updateUser']);
            Route::delete('admin/user-management/{id}', [UserController::class, 'deleteUser']);
        });

        // customer role
        Route::middleware(['role:' . UserRoleEnum::MEMBER->value])->group(function () {
            // Training Register
            Route::post('training-register', [TrainingRegisterController::class, 'store']);
            // Profile
            Route::get('/profile', [CustomerProfileController::class, 'show']);
            Route::put('/profile', [CustomerProfileController::class, 'update']);
            // Generate Certificate
            Route::get('/training-register/{id}/certificate', [TrainingCertificateController::class, 'generateCertificate']);
            // Training History
            Route::get('/training-history', [TrainingRegisterController::class, 'history']);
            // Training Attendance
            Route::post('/training-register/{id}/attendance', [TrainingRegisterController::class, 'attendance']);
            //cek kesehatan customer
            //informasi umum
            // user route
            Route::post('user/health-checks', [HealthCheckController::class, 'storeMember']);
            //ambil cek kesehatan
            Route::prefix('health-checks/{healthCheckId}')->group(function () {
                Route::get('questionnaires', [HealthCheckAnswerController::class, 'getQuestionnaires']);
                Route::post('answers', [HealthCheckAnswerController::class, 'submitAnswers']);
                Route::get('answers', [HealthCheckAnswerController::class, 'getAnswers']);
                Route::get('result', [HealthCheckAnswerController::class, 'getResult']);
            });
            //Transaction
            Route::post('/transaction/create', [TransactionController::class, 'store']);
            Route::get('/transaction/detail/{slug}', [TransactionController::class, 'showBySlug']);
            Route::delete('/transaction/delete/{slug}', [TransactionController::class, 'deleteBySlug']);
        });
    });



    Route::get('user/health-screening', [HealthScreeningController::class, 'UserIndex']);

    //category
    Route::apiResource('categories', CategoryController::class)->only(['index', 'show']);

    // News
    Route::get('news', [NewsController::class, 'index']);
    Route::get('news/detail/{slug}', [NewsController::class, 'showBySlug']);
    // Teams
    Route::get('teams', [TeamController::class, 'index']);
    Route::get('teams/detail/{slug}', [TeamController::class, 'showBySlug']);
    // Products
    Route::get('products', [ProductController::class, 'index']);
    Route::get('products/detail/{slug}', [ProductController::class, 'showBySlug']);
    // Articles
    Route::get('articles', [ArticleController::class, 'index']);
    Route::get('articles/detail/{slug}', [ArticleController::class, 'showBySlug']);
    // Service
    Route::get('service', [ServiceController::class, 'index']);
    Route::get('service/detail/{slug}', [ServiceController::class, 'showBySlug']);
    // Trainings
    Route::get('trainings', [TrainingController::class, 'index']);
    Route::get('trainings/detail/{slug}', [TrainingController::class, 'showBySlug']);
    // Contact
    Route::post('contacts', [ContactController::class, 'store']);
    // Profile Website
    Route::get('profile-website', [ProfileWebsiteController::class, 'index']);
    Route::get('profile-website/{id}', [ProfileWebsiteController::class, 'show']);
    //Transaction
    Route::post('/callback/tripay', [TransactionController::class, 'callback']);
    //Home Banner
    Route::get('home-banners', [HomeBannerController::class, 'index']);
});
