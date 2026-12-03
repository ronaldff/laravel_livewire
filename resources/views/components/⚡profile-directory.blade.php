<?php

use Livewire\Component;
use Livewire\Attributes\Computed;
use App\Models\Profile;
use Livewire\WithPagination;
use Livewire\Attributes\On;

new class extends Component {
    use WithPagination;

    public string $search = '';
    public string $sortBy = 'created_at';
    public string $sortDir = 'desc';
    public ?Profile $selectedProfile = null;
    public bool $showModal = false;

    #[On('profile-created')]
    public function refreshProfiles()
    {
        // Event triggers component re-render
    }

    #[Computed]
    public function profiles()
    {
        return Profile::query()
            ->when($this->search, function ($query) {
                $query
                    ->where('username', 'like', '%' . $this->search . '%')
                    ->orWhere('experience_level', 'like', '%' . $this->search . '%')
                    ->orWhere('country', 'like', '%' . $this->search . '%')
                    ->orWhere('state', 'like', '%' . $this->search . '%')
                    ->orWhere('city', 'like', '%' . $this->search . '%');
            })
            ->orderBy($this->sortBy, $this->sortDir)
            ->paginate(10);
    }

    // Set sort values
    public function setSortBy($column)
    {
        if ($this->sortBy === $column) {
            $this->sortDir = $this->sortDir === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $column;
            $this->sortDir = 'asc';
        }
    }

    // Reset the page after search
    public function updatedSearch()
    {
        $this->resetPage();
    }

    // Delete profile
    public function delete(Profile $profile)
    {
        if ($profile) {
            $profile->delete();
        }
    }

    // View profile
    public function viewProfile(Profile $profile)
    {
        $this->selectedProfile = $profile;
        $this->showModal = true;
    }

    // Close modal
    public function closeModal()
    {
        $this->showModal = false;
        $this->selectedProfile = null;
    }
};
?>

<div class="max-w-6xl mx-auto p-6 my-4">
    {{-- Search Input --}}
    <div class="mb-4 flex justify-between items-center">
        <input wire:model.live="search" type="text" placeholder="Search by username or country..."
            class="w-full px-4 py-2 border rounded-lg shadow-sm border-gray-300 focus:ring-indigo-500 focus:border-indigo-500" />
    </div>

    <div class="overflow-x-auto bg-white rounded-xl shadow-md border border-gray-100">
        <table class="w-full text-sm text-left">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th wire:click="setSortBy('username')"
                        class="cursor-pointer px-6 py-4 text-gray-500 font-semibold uppercase text-xs tracking-wider">
                        User

                        @if ($this->sortBy === 'username')
                            <span class="text-gray-400">{{ $this->sortDir === 'asc' ? '⬆️' : '⬇️' }}</span>
                        @endif
                    </th>
                    <th wire:click="setSortBy('country')"
                        class="cursor-pointer px-6 py-4 text-gray-500 font-semibold uppercase text-xs tracking-wider">
                        Location

                        @if ($this->sortBy === 'country')
                            <span class="text-gray-400">{{ $this->sortDir === 'asc' ? '⬆️' : '⬇️' }}</span>
                        @endif
                    </th>
                    <th wire:click="setSortBy('experience_level')"
                        class="cursor-pointer px-6 py-4 text-gray-500 font-semibold uppercase text-xs tracking-wider">
                        Experience
                        @if ($this->sortBy === 'experience_level')
                            <span class="text-gray-400">{{ $this->sortDir === 'asc' ? '⬆️' : '⬇️' }}</span>
                        @endif
                    </th>
                    <th class="px-6 py-4 text-gray-500 font-semibold uppercase text-xs tracking-wider">Action</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-100">
                @forelse ($this->profiles as $profile)
                    <tr class="hover:bg-gray-50 transition duration-150">
                        <td class="px-6 py-4 flex items-center gap-4">
                            @if ($profile->avatar)
                                <img src="{{ Storage::url($profile->avatar) }}"
                                    class="w-10 h-10 rounded-full object-cover border" />
                            @else
                                <div
                                    class="w-10 h-10 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center font-bold">
                                    {{ strtoupper(substr($profile->username, 0, 1)) }}</div>
                            @endif

                            <div class="font-medium text-gray-900">{{ $profile->username }}</div>
                        </td>
                        <td class="px-6 py-4">
                            {{ $profile->city }}, {{ $profile->state }}, {{ $profile->country }}
                        </td>
                        <td class="px-6 py-4 capitalize">
                            {{ $profile->experience_level }}
                        </td>
                        <td class="px-6 py-4 flex gap-2 items-center justify-center">
                            <a wire:click="viewProfile({{ $profile->id }})"
                                class="text-sky-600 hover:text-sky-900 font-medium cursor-pointer">View</a>
                            <a class="text-blue-600 hover:text-blue-900 font-medium cursor-pointer">Edit</a>
                            <a wire:click="delete({{ $profile->id }})"
                                wire:confirm="Are you sure you want to delete {{ $profile->username }}?"
                                class="text-red-600 hover:text-red-900 font-medium cursor-pointer">Delete</a>
                        </td>
                    </tr>
                @empty
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- pagination links --}}
    <div class="mt-6">
        {{ $this->profiles->links(data: ['scrollTo' => false]) }}
    </div>

    {{-- Modal --}}
    @if ($showModal && $selectedProfile)
        <div class="fixed inset-0 z-50 bg-black/50 flex items-center justify-center backdrop-blur-sm"
            wire:keydown.escape.window="closeModal">

            <div class="bg-white w-full max-w-md rounded-xl shadow-2xl p-6 relative">
                <button wire:click="closeModal"
                    class="absolute cursor-pointer top-4 right-4 text-gray-600 text-xl font-bold">x</button>

                <!-- Modal content -->
                <div class="text-center mt-4">
                    {{-- Avatar --}}
                    @if ($selectedProfile->avatar)
                        <img src="{{ Storage::url($selectedProfile->avatar) }}"
                            class="w-24 h-24 rounded-full mx-auto mb-4 border-4 border-indigo-50 object-cover">
                    @else
                        <div
                            class="w-24 h-24 rounded-full mx-auto bg-indigo-100 text-indigo-600 flex items-center justify-center font-bold">
                            {{ strtoupper(substr($selectedProfile->username, 0, 2)) }}</div>
                    @endif

                    <h3 class="text-2xl font-bold text-gray-900">{{ $selectedProfile->username }}</h3>
                    <p class="text-sm text-gray-500 mb-6">{{ $selectedProfile->city }}, {{ $selectedProfile->state }},
                        {{ $selectedProfile->country }}</p>

                    <div class="text-left bg-gray-50 p-4 rounded-lg text-sm text-gray-700">
                        <p class="mb-2"><strong>Experience:</strong> <span
                                class="capitalize">{{ $selectedProfile->experience_level }}</span></p>
                        <p class="mb-2"><strong>Skills:</strong>
                            {{ implode(', ', json_decode($selectedProfile->skills, true)) }}
                        </p>
                        <p class="mb-2"><strong>Bio:</strong> {{ $selectedProfile->bio }}</p>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
