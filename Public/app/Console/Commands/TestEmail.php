<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class TestEmail extends Command
{
    protected $signature = 'email:test {email}';
    protected $description = 'Tester l\'envoi d\'email';

    public function handle()
    {
        $email = $this->argument('email');
        
        $this->info('Configuration email actuelle:');
        $this->line('MAIL_MAILER: ' . config('mail.default'));
        $this->line('MAIL_HOST: ' . config('mail.mailers.smtp.host'));
        $this->line('MAIL_PORT: ' . config('mail.mailers.smtp.port'));
        $this->line('MAIL_USERNAME: ' . (config('mail.mailers.smtp.username') ? '***configuré***' : 'NON CONFIGURÉ'));
        $this->line('MAIL_PASSWORD: ' . (config('mail.mailers.smtp.password') ? '***configuré***' : 'NON CONFIGURÉ'));
        $this->line('MAIL_FROM_ADDRESS: ' . config('mail.from.address'));
        $this->line('MAIL_FROM_NAME: ' . config('mail.from.name'));
        $this->line('APP_URL: ' . config('app.url'));
        
        $this->newLine();
        
        if (config('mail.default') === 'log') {
            $this->warn('⚠️  MAIL_MAILER est sur "log" - les emails seront écrits dans storage/logs/laravel.log');
            $this->warn('   Changez MAIL_MAILER=smtp dans votre .env pour envoyer de vrais emails');
        }
        
        $this->info("Tentative d'envoi d'email à: $email");
        
        try {
            Mail::raw('Ceci est un email de test depuis Senrecolte. Si vous recevez ce message, la configuration email fonctionne correctement.', function ($message) use ($email) {
                $message->to($email)
                        ->subject('Test Email - Senrecolte');
            });
            
            if (config('mail.default') === 'log') {
                $this->info('✅ Email écrit dans storage/logs/laravel.log');
                $this->line('   Consultez le fichier de log pour voir le contenu de l\'email');
            } else {
                $this->info('✅ Email envoyé avec succès !');
            }
        } catch (\Exception $e) {
            $this->error('❌ Erreur lors de l\'envoi: ' . $e->getMessage());
            Log::error('Erreur test email: ' . $e->getMessage());
        }
    }
}







