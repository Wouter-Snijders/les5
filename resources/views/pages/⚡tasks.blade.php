<?php

use Livewire\Component;

new class extends Component
{
    public string $task = '';
    public array $tasks = [];

    public function add()
    {
        $this->validate([
            'task' => 'required|min:3|max:100'
        ]);

        $this->tasks[] = [
            'id'=> uniqid(),
            'title'=> $this->pull('task'),
            'done' => false,
        ];
    }

    public function delete(string $id)
    {
        $this->tasks = array_filter($this->tasks, fn($task) => $task['id'] !== $id);
    }
};
?>

<div>
    <form wire:submit='add'>
        <input type="text" wire:model='task'placeholder="nieuwe taak" class="border px-2 py-1">
        <button type="submit" class="border px-3 py-1">Toevoegen</button>
    </form>
        @error('task')
            <span class="text-red-500">{{ $message }}</span>
        @enderror

        <ul>
            @foreach ($tasks as $task)
                <li wire:key='{{ $task['id'] }}'>{{ $task['title'] }}</li>
    <button type="button" wire:click="delete('{{ $task['id'] }}')" class="border px-3 py-1">
        Verwijderen
    </button>
</li>
            @endforeach
        </ul>
</div>