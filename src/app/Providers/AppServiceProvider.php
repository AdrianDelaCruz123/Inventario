<?php
// app/Providers/AppServiceProvider.php
namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Usuario;

class AppServiceProvider extends ServiceProvider
{
    //Hago que el usuario se vea en todas las paginas
    public function boot(): void
    {
        // Esto pasa todos los usuarios a todas las vistas
        View::composer('*', function ($view) {
            $usuarios = Usuario::all();
            $view->with(' ', $usuarios);
        });
    }
}

