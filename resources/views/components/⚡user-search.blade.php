<?php

use Livewire\Component;
use Livewire\Attributes\Computed;

new class extends Component {
    public string $search = '';
    public array $allUsers = ['Avi Shah', 'Ria Patel', 'Leo Mehta', 'Mia Jain', 'Kai Rao', 'Nia Singh', 'Sam Verma'];

    #[Computed]
    public function users()
    {
        return collect($this->allUsers)->filter(fn($user) => str_contains(strtolower($user), strtolower($this->search)));
    }
};
?>

<div class="max-w-md mx-auto my-6 p-6 bg-white rounded-xl shadow border space-y-4">
    <h2 class="text-xl font-bold text-gray-800">user Directory</h2>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Search Users</label>
        <input wire:model.live="search" type="text" class="w-full border rounded-md p-2 text-sm border-gray-300"
            placeholder="Type a name...">
    </div>

    {{-- <button wire:click="$refresh" class="bg-blue-600 text-white px-4 py-2 rounded-md cursor-pointer">Search</button> --}}

    @forelse ($this->users as $item)
        <li>{{ $item }}</li>
    @empty
        <li>No User Found</li>
    @endforelse

</div>
