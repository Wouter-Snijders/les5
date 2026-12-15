<?php

use Livewire\Component;

new class extends Component
{
    public string $task = '';
    public array $tasks = [];

    public function mount(): void
    {
        $this->tasks = session()->get('tasks', []);
    }

    public function add(): void
    {
        $this->validate([
            'task' => 'required|min:3|max:100'
        ]);

        $this->tasks[] = [
            'id' => uniqid(),
            'title' => $this->pull('task'),
            'done' => false,
        ];

        $this->saveTasks();
    }

    public function delete(string $id): void
    {
        $this->tasks = array_filter($this->tasks, fn($task) => $task['id'] !== $id);
        $this->saveTasks();
    }

    public function clear(): void
    {
        $this->tasks = [];
        session()->forget('tasks');
    }

    public function toggle(string $id): void
    {
        foreach ($this->tasks as &$task) {
            if ($task['id'] === $id) {
                $task['done'] = ! $task['done'];
                break;
            }
        }

        $this->saveTasks();
    }

    private function saveTasks(): void
    {
        session()->put('tasks', $this->tasks);
    }
};
?>

<div>
    <form wire:submit='add'>
        <input type="text" wire:model.live='task' placeholder="nieuwe taak" class="border px-2 py-1">
        <button type="submit" class="border px-3 py-1">Toevoegen</button>
    </form>
    <p>{{ mb_strlen($task) }} / 100</p>
    @error('task')
        <span class="text-red-500">{{ $message }}</span>
    @enderror

    <ul>
        @foreach ($tasks as $task)
            <li wire:key='{{ $task['id'] }}'>
                <input type="checkbox" wire:click="toggle('{{ $task['id'] }}')" @checked($task['done'])>
                
                <span @class(['line-through' => $task['done']])>
                    {{ $task['title'] }}
                </span>

                <button type="button" wire:click="delete('{{ $task['id'] }}')" class="border px-3 py-1">
                    Verwijderen
                </button>
            </li>
        @endforeach
    </ul>

    <button type="button" wire:click="clear" wire:confirm="Weet je zeker dat je alle taken wilt wissen?" class="border px-3 py-1">
        Lijst leegmaken
    </button>
</div>
