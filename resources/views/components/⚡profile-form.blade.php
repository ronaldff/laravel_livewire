<?php

use Livewire\Component;
use Livewire\Attributes\Validate;
use App\Livewire\Forms\ProfileDetailsForm;
use Livewire\WithFileUploads;

new class extends Component { // NOSONAR
    use WithFileUploads;

    public ProfileDetailsForm $form;
    public array $states = [];
    public array $cities = [];

    public array $countries = ['India', 'United States'];

    public function save()
    {
        // save the data via the form object
        $this->form->store();

        // Dispatch event from Livewire component
        $this->dispatch('profile-created');

        // Flash message to the session
        session()->flash('success', 'Profile Created Successfully');
    }

    // life cycle hook updated
    public function updatedFormCountry($value)
    {
        $this->state = '';
        $this->city = '';

        if ($value === 'United States') {
            $this->states = ['New York', 'California', 'Texas'];
        } elseif ($value === 'India') {
            $this->states = ['Delhi', 'Karnataka', 'Maharashtra'];
        } else {
            $this->states = [];
        }
    }

    // life cycle hook updated
    public function updatedFormState($value)
    {
        $this->city = '';

        switch ($value) {
            case 'New York':
                $this->cities = ['Buffalo', 'Rochester'];
                break;
            case 'California':
                $this->cities = ['Los Angeles', 'San Francisco', 'San Diego'];
                break;
            case 'Texas':
                $this->cities = ['Houston', 'Dallas', 'Austin'];
                break;
            case 'Delhi':
                $this->cities = ['New Delhi', 'Dwarka'];
                break;
            case 'Karnataka':
                $this->cities = ['Bangalore', 'Mysore', 'Hubli'];
                break;
            case 'Maharashtra':
                $this->cities = ['Nagpur', 'Mumbai', 'PUNE'];
                break;

            default:
                $this->cities = [];
                break;
        }
    }
};
?>

<div class="max-w-md mx-auto p-6 bg-white rounded-xl shadow-md space-y-4">
    <h2 class="text-xl font-bold text-gray-800">Edit Profile</h2>

    {{-- <ul>
        @foreach ($errors->all() as $error)
            <li class="text-red-500">{{ $error }}</li>
        @endforeach
    </ul> --}}

    {{-- Capture the flash message --}}
    @if (session('success'))
        <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded-md">
            {{ session('success') }}
        </div>
    @endif

    <form class="space-y-4" wire:submit="save">
        {{-- Username field --}}
        <div>
            <label class="block text-sm font-medium text-gray-700" for="username">Username</label>
            <input wire:model.live.blur="form.username" type="text" id="username"
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm p-2 border"
                placeholder="Enter Username" />
            @error('form.username')
                <p class="text-sm text-red-500">{{ $message }}</p>
            @enderror
        </div>

        {{-- Bio field --}}
        <div>
            <label class="block text-sm font-medium text-gray-700" for="bio">Bio</label>
            <textarea wire:model.live.blur="form.bio" id="bio" rows="3"
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm p-2 border" placeholder="Write a short bio..."></textarea>
            @error('form.bio')
                <p class="text-sm text-red-500">{{ $message }}</p>
            @enderror
        </div>

        {{-- Avatar upload --}}
        <div class="border-t pt-4">
            <label class="block text-sm font-medium text-gray-700">Profile Photo</label>

            {{-- preview --}}
            <div class="flex items-center gap-4">
                <div class="flex-1">
                    <input wire:model="form.avatar" accept="image/*" type="file"
                        class="cursor-pointer mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100" />

                    {{-- Loading indicator --}}
                    <div wire:loading wire:target="form.avatar" class="text-sm text-indigo-600 font-medium mt-1">
                        Uploading
                        preview...</div>
                </div>

                @if ($form->avatar)
                    <img src="{{ $form->avatar->temporaryUrl() }}"
                        class="w-16 h-16 rounded-full object-cover border-2 border-indigo-500 shadow-sm" />
                @else
                    <div
                        class="w-20 h-20 rounded-full bg-gray-100 border-2 border-dashed border-gray-300 flex items-center justify-center text-xs text-gray-400">
                        No Image</div>
                @endif
            </div>

            @error('form.avatar')
                <p class="text-sm text-red-500">{{ $message }}</p>
            @enderror
        </div>


        {{-- select roles --}}
        <div class="border-t pt-4">
            <label class="block text-sm font-medium text-gray-700" for="role">Select Role</label>
            <select wire:model.live="form.role" id="role"
                class="w-full rounded-md border-gray-300 p-2 border text-sm">
                <option value="">Select Role</option>
                <option value="All">All Roles</option>
                <option value="Admin">Admin</option>
                <option value="Editor">Editor</option>
            </select>
            @error('form.role')
                <p class="text-sm text-red-500">{{ $message }}</p>
            @enderror
        </div>

        {{-- Multiline checkbox - skills --}}
        <div class="border-t pt-4">
            <label class="block text-sm font-medium text-gray-700 mb-2" for="">Technical Skills</label>
            <div class="flex flex-wrap gap-4 text-sm text-gray-700">
                <label for="" class="flex items-center gap-1.5 cursor-pointer">
                    <input wire:model.live="form.skills" type="checkbox" value="Laravel"
                        class="rounded border-gray-300 text-indigo-600" /> Laravel
                </label>

                <label for="" class="flex items-center gap-1.5 cursor-pointer">
                    <input wire:model.live="form.skills" type="checkbox" value="Livewire"
                        class="rounded border-gray-300 text-indigo-600" /> Livewire
                </label>

                <label for="" class="flex items-center gap-1.5 cursor-pointer">
                    <input wire:model.live="form.skills" type="checkbox" value="Vue.js"
                        class="rounded border-gray-300 text-indigo-600" /> Vue.js
                </label>

                <label for="" class="flex items-center gap-1.5 cursor-pointer">
                    <input wire:model.live="form.skills" type="checkbox" value="Tailwind"
                        class="rounded border-gray-300 text-indigo-600" /> Tailwind
                </label>

            </div>
            @error('form.skills')
                <p class="text-sm text-red-500">{{ $message }}</p>
            @enderror
        </div>

        {{-- Multiline radio buttons - Experience level --}}
        <div class="border-t pt-4">
            <label class="block text-sm font-medium text-gray-700 mb-2" for="">Experience level</label>
            <div class="flex flex-wrap gap-4 text-sm text-gray-700">
                <label for="" class="flex items-center gap-1.5 cursor-pointer">
                    <input wire:model.live="form.experienceLevel" type="radio" value="begineer"
                        class="rounded border-gray-300 text-indigo-600" /> Begineer
                </label>

                <label for="" class="flex items-center gap-1.5 cursor-pointer">
                    <input wire:model.live="form.experienceLevel" type="radio" value="intermediate"
                        class="rounded border-gray-300 text-indigo-600" /> Intermediate
                </label>

                <label for="" class="flex items-center gap-1.5 cursor-pointer">
                    <input wire:model.live="form.experienceLevel" type="radio" value="expert"
                        class="rounded border-gray-300 text-indigo-600" /> Expert
                </label>
            </div>
            @error('form.experienceLevel')
                <p class="text-sm text-red-500">{{ $message }}</p>
            @enderror
        </div>

        {{-- Toogle switch --}}
        <div class="flex items-center justify-between">
            <span class="text-sm font-medium text-gray-700">Email Notifications</span>
            <label for="receiveNotification" class="relative inline-flex items-center cursor-pointer">
                <input type="checkbox" class="sr-only peer" id="receiveNotification"
                    wire:model.live="form.receiveNotifications" />
                <div
                    class="relative w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:left-0.5 after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600">
                </div>
            </label>
            @error('form.receiveNotification')
                <p class="text-sm text-red-500">{{ $message }}</p>
            @enderror
        </div>

        <div class="border-t pt-4 grid grid-cols gap-4">
            {{-- Country dropdown --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2" for="selectedCountry">Country</label>
                <select wire:model.live="form.country" id="selectedCountry"
                    class="w-full rounded-md border-gray-300 p-2 border text-sm">
                    <option value="">Select Country</option>
                    @foreach ($countries as $countryName)
                        <option value="{{ $countryName }}">{{ $countryName }}</option>
                    @endforeach
                </select>

                @error('form.country')
                    <p class="text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            {{-- States Dropdown --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2" for="selectedState">State</label>
                <select wire:model.live="form.state" id="selectedState"
                    class="w-full rounded-md border-gray-300 p-2 border text-sm">
                    <option value="">Select State</option>
                    @foreach ($states as $stateName)
                        <option value="{{ $stateName }}">{{ $stateName }}</option>
                    @endforeach
                </select>
                @error('form.state')
                    <p class="text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            {{-- Cities Dropdown --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2" for="selectedCity">City</label>
                <select wire:model.live="form.city" id="selectedCity"
                    class="w-full rounded-md border-gray-300 p-2 border text-sm">
                    <option value="">Select City</option>
                    @foreach ($cities as $cityName)
                        <option value="{{ $cityName }}">{{ $cityName }}</option>
                    @endforeach
                </select>
                @error('form.city')
                    <p class="text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

        </div>


        {{-- Save button --}}
        <button
            class="px-4 py-2 bg-indigo-600 text-white font-medium rounded-md hover:bg-indigo-700 cursor-pointer">Save
            Profile</button>
    </form>

    {{-- Preview --}}
    <div class="mt-6 p-4 bg-gray-50 rounded-lg border border-gray-200">
        <h3 class="text-xs uppercase tracking-wider font-semibold text-gray-500">Preview</h3>

        <p class="mt-2 text-sm text-gray-900"><strong>Username: </strong>{{ $form->username ?: 'NA' }}</p>
        <p class="mt-2 text-sm text-gray-900"><strong>Bio: </strong>{{ $form->bio ?: 'NA' }}</p>
        <p class="mt-2 text-sm text-gray-900"><strong>Role: </strong>{{ $form->role ?: 'NA' }}</p>
        <p class="mt-2 text-sm text-gray-900"><strong>Skills: </strong>
            @forelse ($form->skills as $skill)
                <span>{{ $skill }}{{ !$loop->last ? ',' : '' }}</span>
            @empty
                <span>NA</span>
            @endforelse
        </p>
        <p class="mt-2 text-sm text-gray-900"><strong>Experience Level:
            </strong>{{ ucfirst($form->experienceLevel) ?: 'NA' }}
        </p>
        <p class="mt-2 text-sm text-gray-900"><strong>Receive Notifications:
            </strong>{{ $form->receiveNotifications ? 'Yes' : 'No' }}
        </p>
        <p class="mt-2 text-sm text-gray-900"><strong>Country:
            </strong>{{ $form->country ?: 'NA' }}
        </p>
        <p class="mt-2 text-sm text-gray-900"><strong>State:
            </strong>{{ $form->state ?: 'NA' }}
        </p>
        <p class="mt-2 text-sm text-gray-900"><strong>City:
            </strong>{{ $form->city ?: 'NA' }}
        </p>
    </div>
</div>
