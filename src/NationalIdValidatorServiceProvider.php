<?php

namespace Ouredu\NationalIdValidator;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Validator;
use Ouredu\NationalIdValidator\Validators\EgyptValidator;
use Ouredu\NationalIdValidator\Validators\SaudiValidator;
use Ouredu\NationalIdValidator\Validators\UAEValidator;

class NationalIdValidatorServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(NationalIdValidatorManager::class, function ($app) {
            $manager = new NationalIdValidatorManager();
            
            // Auto-register default validators
            $manager->add(new EgyptValidator());
            $manager->add(new SaudiValidator());
            $manager->add(new UAEValidator());
            
            return $manager;
        });

        $this->mergeConfigFrom(__DIR__.'/../config/national-id.php', 'national-id');
    }

    public function boot(): void
    {
        $this->publishes([
            __DIR__.'/../config/national-id.php' => config_path('national-id.php'),
        ], 'config');

        $this->registerValidationRules();
    }

    protected function registerValidationRules(): void
    {
        $manager = app(NationalIdValidatorManager::class);

        // Register a rule for each country
        foreach ($manager->countries() as $country) {
            Validator::extend("national_id_{$country}", function ($attribute, $value) use ($country, $manager) {
                return $manager->validate($value, $country);
            }, $manager->errorMessage($country));
        }
    }
}
