<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Notifications\Messages\BroadcastMessage;

class BookUploadedNotification extends Notification implements ShouldBroadcast
{
    use Queueable;

    protected $title;
    protected $author;

    public function __construct(string $title, string $author)
    {
        $this->title = $title;
        $this->author = $author;
    }

    public function via($notifiable)
    {
        return ['mail', 'broadcast'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
                    ->subject('Nuevo libro subido')
                    ->line("Se ha subido un nuevo libro: {$this->title} — {$this->author}.")
                    ->action('Ver panel de administración', url('/admin/books'))
                    ->line('Gracias por usar la plataforma.');
    }

    public function toBroadcast($notifiable)
    {
        return new BroadcastMessage([
            'title' => $this->title,
            'author' => $this->author,
            'message' => "Nuevo libro: {$this->title} por {$this->author}",
            'url' => url('/admin/books')
        ]);
    }

    public function broadcastOn()
    {
        return ['admin-channel'];
    }
}
