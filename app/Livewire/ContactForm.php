<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Mail;

class ContactForm extends Component
{
    public $name, $email, $phone, $message;

    protected $rules = [
        'name' => 'required|min:3',
        'email' => 'required|email',
        'phone' => 'required|min:10',
        'message' => 'required|min:5',
    ];

    public function submit()
    {
        $this->validate();

        Mail::raw("
Name: {$this->name}
Email: {$this->email}
Phone: {$this->phone}
Message: {$this->message}
", function ($mail) {
            $mail->to('uprasi2004@gmail.com')
                 ->subject('New Contact Form Submission');
        });

        session()->flash('success', 'Thank you for contacting us! We will reach out soon.');

        $this->reset(['name', 'email', 'phone', 'message']);
    }

    public function render()
    {
        return view('livewire.contact-form');
    }
}
