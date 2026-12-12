<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use App\Models\User;
use Dedoc\Scramble\Scramble;
use Dedoc\Scramble\Support\Generator\OpenApi;
use Dedoc\Scramble\Support\Generator\SecurityScheme;
use Illuminate\Support\Facades\Gate;
use Dedoc\Scramble\Http\Middleware\RestrictedDocsAccess;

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
    ResetPassword::toMailUsing(function (object $notifiable, string $token) {
        $url = route('password.reset', [
            'token' => $token,
            'email' => $notifiable->getEmailForPasswordReset(),
        ]);

        $minutos = config('auth.passwords.' . config('auth.defaults.passwords') . '.expire');

        return (new MailMessage)
            ->subject('Recupera tu contraseña - Destinos Soñados S.A.')
            ->greeting('¡Hola!')
            ->line('Recibiste este correo porque solicitamos restablecer la contraseña de tu cuenta.')
            ->action('Restablecer contraseña', $url)
            ->line("Este enlace expirará en {$minutos} minutos.")
            ->line('Si no solicitaste el cambio, no necesitas hacer nada más.')
            ->salutation('Saludos, Destinos Soñados S.A.');
    });
        // General: 60 peticiones por minuto
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });

        // Login estricto: 5 intentos por minuto por email + IP
        RateLimiter::for('login', function (Request $request) {
            return Limit::perMinute(5)->by(Str::lower((string) $request->input('email')).'|'.$request->ip());
        });
        // Quién puede ver la documentación fuera del entorno local
        Gate::define('viewApiDocs', function (?User $user) {
            return $user?->role === 'admin';
        });

        // Documentar la autenticación por token
        Scramble::configure()
            ->withDocumentTransformers(function (OpenApi $openApi) {
                $openApi->secure(SecurityScheme::http('bearer'));
            });

        Scramble::registerApi('v2', [
            'api_path' => 'api/v2',
            'info' => [
                'version' => '2.0.0',
                'description' => 'API REST v2 de TourSystem: reservas con respuesta reestructurada y reporte PDF.',
            ],
            'middleware' => ['web', RestrictedDocsAccess::class],
        ]);
    }
}
