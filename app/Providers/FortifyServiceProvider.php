<?php

namespace App\Providers;

use App\Actions\Fortify\CreateNewUser;
use Illuminate\Support\ServiceProvider;
use Laravel\Fortify\Contracts\CreatesNewUsers;
use Laravel\Fortify\Fortify;

// sistema avanzato rateLimiter :use Illuminate\Support\Str;
// use Illuminate\Cache\RateLimiter;
// use Illuminate\Cache\RateLimiting\Limit;
// use Illuminate\Http\Request;



class FortifyServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //registro:
        $this->app->singleton(CreatesNewUsers::class, CreateNewUser::class);
        }
        
        /**
         * Bootstrap any application services.
        */
        public function boot(): void
        {

        // RATELIMITER PER IL LOGIN
        //     RateLimiter::for('login', function (Request $request) {
        //     return Limit::perMinute(5)->by($request->email);
        // });



            Fortify::loginView(function () {
            return view('auth.login');
        });

        Fortify::registerView(function () {
            return view('auth.register');
        });
        }
   }
        
    //     Fortify::createUsersUsing(CreateNewUser::class);
    //     Fortify::updateUserProfileInformationUsing(UpdateUserProfileInformation::class);
    //     Fortify::updateUserPasswordsUsing(UpdateUserPassword::class);
    //     Fortify::resetUserPasswordsUsing(ResetUserPassword::class);
    //     Fortify::redirectUserForTwoFactorAuthenticationUsing(RedirectIfTwoFactorAuthenticatable::class);

    //     RateLimiter::for('login', function (Request $request) {
    //         $throttleKey = Str::transliterate(Str::lower($request->input(Fortify::username())).'|'.$request->ip());

    //         return Limit::perMinute(5)->by($throttleKey);
    //     });

    //     RateLimiter::for('two-factor', function (Request $request) {
    //         return Limit::perMinute(5)->by($request->session()->get('login.id'));
    //     });
