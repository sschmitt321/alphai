<?php

namespace App\Providers;

use Dedoc\Scramble\Scramble;
use Dedoc\Scramble\Support\Generator\OpenApi;
use Dedoc\Scramble\Support\Generator\SecurityRequirement;
use Dedoc\Scramble\Support\Generator\SecurityScheme;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Configure Scramble for JWT authentication
        Scramble::configure()
            ->withDocumentTransformers(function (OpenApi $openApi) {
                // Add JWT Bearer Token authentication
                $openApi->components->securitySchemes['bearer'] = SecurityScheme::http('bearer', 'JWT');
                
                // Set default security requirement for all endpoints
                // Individual routes can override this if needed
                $openApi->security[] = new SecurityRequirement([
                    'bearer' => [],
                ]);
            });
    }
}

