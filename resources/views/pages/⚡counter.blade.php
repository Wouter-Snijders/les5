<?php

use Livewire\Component;

new class extends Component
{
    public int $count = 0;
    public int $step = 1;

    public function increment(): void
    {
        $this->count += $this->step;
    }

    public function decrement(): void
    {
        $this->count = max(0, $this->count - $this->step);
    }

    public function resetCount(): void
    {
        $this->reset('count');
    }
};
?>

<div>
    <h1>{{ $count }}</h1>
    <button type="button" wire:click="decrement">−1</button>
    <button type="button" wire:click="increment">+1</button>
    <button type="button" wire:click="resetCount">Reset</button>

    <label for="step">Stapgrootte</label>
    <select id="step" wire:model="step">
        <option value="1">1</option>
        <option value="5">5</option>
        <option value="10">10</option>
    </select>
</div>