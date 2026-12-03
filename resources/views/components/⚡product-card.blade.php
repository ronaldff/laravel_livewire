<?php

use Livewire\Component;

new class extends Component {
    public $name;
    public $price;
    public $description;
    public $toggleDesc = true;
    public $productSKU = 'SKU-0912';

    public function toggleDetails()
    {
        $this->toggleDesc = !$this->toggleDesc;
    }
};
?>

<div class="max-w-sm bg-white rounded-xl border border-gray-200 p-5 hover:shadow-md transition-shadow">

    {{-- header --}}
    <div class="flex items-center justify-between mb-3">
        <h3 class="text-lg font-semibold text-gray-900">
            {{ $name }}
        </h3>

        <span class="inline-flex items-center gap-1 text-indigo-600 font-bold">INR: {{ $price }}</span>
    </div>

    {{-- Toggle Button --}}
    <button wire:click="toggleDetails" type="button"
        class="inline-flex items-center gap-1.5 text-sm text-gray-500 hover:text-gray-700 font-medium cursor-pointer">
        {{ $toggleDesc ? 'Show' : 'Hide' }} Details
    </button>

    {{-- Expandable Layout --}}
    <div
        class="mt-4 pt-4 border-t border-gray-100 text-sm text-gray-600 leading-relaxed {{ $toggleDesc ? 'hidden' : '' }}">
        {{ $description ??
            "Lorem Ipsum has been the industry's standard dummy text ever since 1966, when designers at Letraset and James
                                                                                                                                                                                                Mosley, the librarian at St Bride Printing Library in London, took a 1914 Cicero translation and scrambled it to
                                                                                                                                                                                                make dummy text for Letraset's Body Type sheets." }}

        {{ $productSKU }}
    </div>
</div>
