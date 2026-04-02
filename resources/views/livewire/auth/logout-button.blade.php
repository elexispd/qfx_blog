<button
    type="button"
    wire:click="logout"
    wire:loading.attr="disabled"
    wire:target="logout"
    {{ $attributes }}
>
    <span wire:loading.remove wire:target="logout">{{ $label }}</span>
    <span wire:loading wire:target="logout" class="whitespace-nowrap">Logging out...</span>
</button>

