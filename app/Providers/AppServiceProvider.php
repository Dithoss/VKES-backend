<?php

namespace App\Providers;

use App\Models\News;
use App\Models\Team;
use App\Models\Article;
use App\Models\Product;
use App\Models\Service;
use App\Models\Category;
use App\Models\Training;
use App\Observers\ArticlePublishObserver;
use Illuminate\Http\Request;
use App\Models\ProfileWebsite;
use App\Models\HealthScreening;
use App\Observers\NewsObserver;
use App\Observers\TeamObserver;
use App\Interfaces\BaseInterface;
use App\Interfaces\TeamInterface;
use App\Services\CategoryService;
use App\Observers\ArticleObserver;
use App\Observers\ProductObserver;
use App\Observers\ServiceObserver;
use App\Observers\CategoryObserver;
use App\Observers\TrainingObserver;
use App\Interfaces\TrainingInterface;
use App\Repositories\TeamRepository;;
use App\Http\Handlers\CategoryHandler;
use App\Interfaces\News\NewsInterface;
use App\Repositories\ArticleRepository;
use App\Repositories\ProductRepository;
use Illuminate\Support\ServiceProvider;
use App\Repositories\CategoryRepository;
use App\Repositories\TrainingRepository;
use Illuminate\Cache\RateLimiting\Limit;
use App\Interfaces\AdminProfileInterface;
use App\Observers\ProfileWebsiteObserver;
use App\Repositories\News\NewsRepository;
use App\Observers\HealthScreeningObserver;
use App\Repositories\HealthCheckRepository;
use Illuminate\Support\Facades\RateLimiter;
use App\Interfaces\Contact\ContactInterface;
use App\Interfaces\Service\ServiceInterface;
use App\Repositories\AdminProfileRepository;
use App\Interfaces\TrainingRegisterInterface;
use App\Repositories\QuestionnaireRepository;
use App\Interfaces\ProductRepositoryInterface;
use App\Repositories\Contact\ContactRepository;
use App\Repositories\HealthScreeningRepository;
use App\Repositories\Service\ServiceRepository;
use App\Repositories\TrainingRegisterRepository;
use App\Repositories\QuestionnaireAnswerRepository;
use App\Repositories\QuestionnaireResponseRepository;
use App\Services\Interfaces\CategoryServiceInterface;
use App\Interfaces\ProfileWebsite\ProfileWebsiteInterface;
use App\Repositories\Interfaces\CategoryRepositoryInterface;
use App\Repositories\ProfileWebsite\ProfileWebsiteRepository;
use App\Repositories\Interfaces\HealthCheckRepositoryInterface;
use App\Repositories\Interfaces\QuestionnaireRepositoryInterface;
use App\Repositories\Interfaces\HealthScreeningRepositoryInterface;
use App\Repositories\Interfaces\QuestionnaireAnswerRepositoryInterface;
use App\Repositories\Interfaces\QuestionnaireResponseRepositoryInterface;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */

    public function register(): void
    {

        $bindings = [
            TeamInterface::class => TeamRepository::class,
            ProductRepositoryInterface::class => ProductRepository::class,
            NewsInterface::class => NewsRepository::class,
            BaseInterface::class => ArticleRepository::class,
            CategoryRepositoryInterface::class => CategoryRepository::class,
            AdminProfileInterface::class => AdminProfileRepository::class,
            AdminProfileInterface::class => AdminProfileRepository::class,
            ServiceInterface::class => ServiceRepository::class,
            TrainingInterface::class => TrainingRepository::class,
            TrainingRegisterInterface::class => TrainingRegisterRepository::class,
            ProfileWebsiteInterface::class => ProfileWebsiteRepository::class,
            ContactInterface::class => ContactRepository::class,
            QuestionnaireRepositoryInterface::class=>QuestionnaireRepository::class,
            QuestionnaireResponseRepositoryInterface::class => QuestionnaireResponseRepository::class, 
            QuestionnaireAnswerRepositoryInterface::class=>QuestionnaireAnswerRepository::class,
            HealthScreeningRepositoryInterface::class => HealthScreeningRepository::class,
            HealthCheckRepositoryInterface::class => HealthCheckRepository::class,
        ];

        foreach ($bindings as $abstract => $concrete) {
            $this->app->bind($abstract, $concrete);
        }
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {

        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(config('app.maximal_request'))->by(optional($request->user())->id ?: $request->ip());
        });
        Article::observe(ArticleObserver::class);
        Category::observe(CategoryObserver::class);
        Training::observe(TrainingObserver::class);
        News::observe(NewsObserver::class);
        Team::observe(TeamObserver::class);
        Product::observe(ProductObserver::class);
        Service::observe(ServiceObserver::class);
        HealthScreening::observe(HealthScreeningObserver::class);
        Article::observe(ArticlePublishObserver::class);

    }
}


