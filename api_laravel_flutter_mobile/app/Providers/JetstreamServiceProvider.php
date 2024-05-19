<?php

namespace App\Providers;

use App\Models\User; // Ajout de l'import pour la classe User
use Illuminate\Http\Request; // Ajout de l'import pour la classe Request
use Illuminate\Support\Facades\Hash; // Ajout de l'import pour la classe Hash
use Illuminate\Support\ServiceProvider;
use Laravel\Jetstream\Jetstream;
use Laravel\Fortify\Fortify;
class JetstreamServiceProvider extends ServiceProvider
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
        Fortify::authenticateUsing(function(Request $request){
            $user=User::where('email',$request->email)->first();
            if($user && Hash::check($request->password,$user->password) && $user->type== 'Admin'){
                return $user;
            }
        });
        $this->configurePermissions();

        Jetstream::deleteUsersUsing(DeleteUser::class);
    }

    /**
     * Configure the permissions that are available within the application.
     */
    protected function configurePermissions(): void
    {
        Jetstream::defaultApiTokenPermissions(['read']);

        Jetstream::permissions([
            'create',
            'read',
            'update',
            'delete',
        ]);
    }
}
