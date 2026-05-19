<?php

namespace App\Notifications;

use App\Models\ProjectCharter;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CharterSubmittedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public readonly ProjectCharter $charter
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $studentName = $this->charter->user->name;
        $projectName = $this->charter->project_name;
        $reviewUrl   = config('app.frontend_url', env('FRONTEND_URL', 'http://localhost:5173'))
            . "/professor/charters/{$this->charter->id}";

        return (new MailMessage)
            ->subject("📋 Nueva entrega: {$projectName} — {$studentName}")
            ->greeting("Hola, {$notifiable->name}")
            ->line("El estudiante **{$studentName}** ha enviado su **Project Charter** para revisión.")
            ->line("**Proyecto:** {$projectName} ({$this->charter->project_acronym})")
            ->line("**Enviado el:** {$this->charter->submitted_at->format('d/m/Y H:i')}")
            ->action('Revisar y calificar', $reviewUrl)
            ->line('Por favor revísalo y proporciona retroalimentación a la brevedad.')
            ->salutation("Sistema de Gestión Académica");
    }
}
