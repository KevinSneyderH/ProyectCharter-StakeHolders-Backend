<?php

namespace App\Notifications;

use App\Models\Grade;
use App\Models\ProjectCharter;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CharterGradedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public readonly ProjectCharter $charter,
        public readonly Grade $grade
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $score       = number_format($this->grade->score, 1);
        $projectName = $this->charter->project_name;
        $professor   = $this->grade->professor->name;
        $viewUrl     = config('app.frontend_url', env('FRONTEND_URL', 'http://localhost:5173'))
            . "/student/charters/{$this->charter->id}";

        $scoreEmoji = match(true) {
            $this->grade->score >= 4.5 => '🏆',
            $this->grade->score >= 3.5 => '✅',
            $this->grade->score >= 3.0 => '📝',
            default                    => '⚠️',
        };

        return (new MailMessage)
            ->subject("{$scoreEmoji} Tu Project Charter ha sido calificado — Nota: {$score}/5.0")
            ->greeting("Hola, {$notifiable->name}")
            ->line("Tu **Project Charter** del proyecto **{$projectName}** ha sido revisado y calificado.")
            ->line("**Nota obtenida:** {$score} / 5.0  {$scoreEmoji}")
            ->line("**Calificado por:** {$professor}")
            ->line("**Comentario general:**")
            ->line($this->grade->general_feedback)
            ->action('Ver retroalimentación completa', $viewUrl)
            ->line('Revisa los comentarios de cada sección para mejorar tu documentación.')
            ->salutation("Sistema de Gestión Académica");
    }
}
