<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Enums\TaskStatus;
use App\Models\Task;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TaskStatusChangedNotification extends Notification
{
    use Queueable;

    public function __construct(
        public readonly Task $task,
        public readonly TaskStatus $from,
        public readonly TaskStatus $to,
    ) {}

    /** @return list<string> */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(User $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("Tarea actualizada: {$this->task->title}")
            ->greeting("Hola, {$notifiable->name}")
            ->line("La tarea \"{$this->task->title}\" cambió de {$this->from->label()} a {$this->to->label()}.")
            ->line("Proyecto: {$this->task->project->name}")
            ->salutation('Equipo Kameleon');
    }
}