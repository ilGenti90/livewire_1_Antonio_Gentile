<?php

namespace App\Livewire;

use Livewire\Component;

class Counter extends Component
{
    public $count = 0;


    public function increment()
    {
        $this->count++;
    }

    public function decrement()
    {
        $this->count--;
    }

    public function increaseByNum($number)
    {
       $this->count += $number;
    }

    public function decreaseByNum($number)
    {
        $this->count -= $number;
    }

    public function render()
    {
        return view('livewire.counter');
    }
}