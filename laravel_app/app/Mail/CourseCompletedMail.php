<?php

namespace App\Mail;

use App\Models\Certificate;
use App\Models\Course;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CourseCompletedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public User $user,
        public Course $course,
        public Certificate $certificate,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: '¡Felicidades por completar tu curso!');
    }

    public function content(): Content
    {
        return new Content(view: 'emails.course-completed');
    }
}
