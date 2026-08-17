
<div>
    <h1 class="display-4" >{{ $count }}</h1>

    <button wire:click="increment" class="btn btn-primary">+</button>

    <button wire:click="decrement" class="btn btn-danger">-</button>

    <div class="mt-3">
        <button wire:click="increaseByNum(5)" class="btn btn-success">Increase by 5</button>
        <button wire:click="decreaseByNum(5)" class="btn btn-warning">Decrease by 5</button>
    </div>
</div>
