<?php

namespace App\Livewire\Forms;

use App\Models\Profile;
use Livewire\Attributes\Validate;
use Livewire\Form;

class ProfileDetailsForm extends Form
{
    #[Validate('required', message: 'Please enter username.')]
    #[Validate('min:3', message: "Username shouldn't be less than 3 chars.")]
    #[Validate('max:255', message: "Username shouldn't be more than 255 chars.")]
    public string $username = '';

    #[Validate('nullable|min:10|max:255')]
    public string $bio = '';

    #[Validate('nullable|image|mimes:jpg,jpeg,png,webp|max:2048', message: "Profile photo must be an image under 2MB.")]
    public $avatar;

    #[Validate('required', message: 'Please select your role')]
    public string $role = '';

    #[Validate('required')]
    public string $experienceLevel = '';

    // #[Validate('required', as: 'Technical Skills', message: 'Please select your technical skills')]

    #[Validate([
            'skills' => 'required|array|min:1',
            'skills.*' => 'string|in:Laravel,Livewire,Vue.js,Tailwind'
        ], message: [
            'skills.required' => 'Please select at least one technical skills.',
            'skills.*.in' => 'One of the selected skills is invalid.'
        ])
    ]
    public array $skills = [];

    #[Validate('required')]
    public bool $receiveNotifications = false;

    #[Validate('required', message: 'Please select your country')]
    public string $country = '';

    #[Validate('required', message: 'Plese select your state')]
    public string $state = '';

    #[Validate('required', message: 'Please select your city')]
    public string $city = '';

    public function store()
    {
        $this->validate();

        $avatarPath = null;

        if($this->avatar){
            $avatarPath = $this->avatar->store('avatar', 'public');
        }

        $profile = [
            'username' => $this->username,
            'bio' => $this->bio,
            'avatar' => $avatarPath,
            'role' => $this->role,
            'skills' => json_encode($this->skills),
            'experience_level' => $this->experienceLevel,
            'receive_notifications' => $this->receiveNotifications,
            'country' => $this->country,
            'state' => $this->state,
            'city' => $this->city,
        ];

        Profile::create($profile);

        // clear the form
        $this->reset();

    }
}
