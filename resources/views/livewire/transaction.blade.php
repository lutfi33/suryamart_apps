<div>
    <form wire:submit.prevent="submit">
        <input wire:model="task" type="text" placeholder="Nama Task">
        <button type="submit">Kirim</button>
    </form>
    
    <div>
        <ul>
            @foreach ($data as $v)
            <li>{{ $v }}</li>
            @endforeach
        </ul>
    </div>
    {{-- A good traveler has no fixed plans and is not intent upon arriving. --}}
</div>
