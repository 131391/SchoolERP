<?php

namespace App\Livewire\Admin\Communication;

use App\Models\User;
use Illuminate\Support\Facades\Mail;
use App\Mail\NewsletterEmail;
use Livewire\Component;

class NewsletterManager extends Component
{
    public string $audience = '';
    public string $subject = '';
    public string $messageContent = '';

    public function sendNewsletter()
    {
        $this->validate([
            'audience' => 'required|in:all,teachers,parents,students',
            'subject' => 'required|string|max:255',
            'messageContent' => 'required|string',
        ]);

        $query = clone User::where('school_id', auth()->user()->school_id)
                      ->whereNotNull('email');
                      
        if ($this->audience !== 'all') {
            $query->role($this->audience);
        }

        $users = $query->get();
        $count = 0;

        foreach ($users as $user) {
            Mail::to($user->email)->queue(new NewsletterEmail($this->messageContent, $this->subject));
            $count++;
        }

        session()->flash('success', "Newsletter queued safely for {$count} recipients.");
        $this->reset(['audience', 'subject', 'messageContent']);
    }

    public function render()
    {
        return view('livewire.admin.communication.newsletter-manager');
    }
}
