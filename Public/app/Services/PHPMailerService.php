<?php

namespace App\Services;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use Illuminate\Support\Facades\Log;

class PHPMailerService
{
    protected $mailer;

    public function __construct()
    {
        $this->mailer = new PHPMailer(true);
        $this->configure();
    }

    protected function configure()
    {
        try {
            // Configuration SMTP
            $this->mailer->isSMTP();
            $this->mailer->Host = config('mail.mailers.smtp.host', env('MAIL_HOST', 'smtp.gmail.com'));
            $this->mailer->SMTPAuth = true;
            $this->mailer->Username = config('mail.mailers.smtp.username', env('MAIL_USERNAME'));
            $this->mailer->Password = config('mail.mailers.smtp.password', env('MAIL_PASSWORD'));
            $this->mailer->SMTPSecure = config('mail.mailers.smtp.encryption', env('MAIL_ENCRYPTION', 'tls'));
            $this->mailer->Port = config('mail.mailers.smtp.port', env('MAIL_PORT', 587));
            $this->mailer->CharSet = 'UTF-8';
            
            // Expéditeur
            $this->mailer->setFrom(
                config('mail.from.address', env('MAIL_FROM_ADDRESS', 'noreply@senrecolte.com')),
                config('mail.from.name', env('MAIL_FROM_NAME', 'Senrecolte'))
            );
        } catch (Exception $e) {
            Log::error('Erreur configuration PHPMailer: ' . $e->getMessage());
        }
    }

    public function send($to, $subject, $body, $isHTML = true)
    {
        try {
            $this->mailer->clearAddresses();
            $this->mailer->clearAttachments();
            
            $this->mailer->addAddress($to);
            $this->mailer->isHTML($isHTML);
            $this->mailer->Subject = $subject;
            $this->mailer->Body = $body;
            
            if (!$isHTML) {
                $this->mailer->AltBody = strip_tags($body);
            }
            
            $this->mailer->send();
            return true;
        } catch (Exception $e) {
            Log::error('Erreur envoi email PHPMailer: ' . $this->mailer->ErrorInfo);
            return false;
        }
    }
}







