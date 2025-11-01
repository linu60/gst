<?php
namespace App\Livewire;

use Livewire\Component;

class ContactUs extends Component
{
    public $name, $email, $phone, $message;

    protected $rules = [
        'name' => 'required|min:3',
        'email' => 'required|email',
        'phone' => 'required|min:10',
        'message' => 'required|min:5',
    ];

    public function submitForm()
    {
        $this->validate();

        // Store or send email logic here
        session()->flash('success', 'Thank you for contacting us! We will reach out soon.');

        $this->reset(['name', 'email', 'phone', 'message']);
    }

    public function render()
    {
        return view('livewire.CONTACTUS.contact-us')->layout('components.layouts.app');
    }
}
