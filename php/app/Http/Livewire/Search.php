<?php

namespace App\Http\Livewire;

use Livewire\Component;

class Search extends Component
{
    public $query = '';

    public array $results = [];

    public function render()
    {
        return view('livewire.search');
    }

    public function mount()
    {
        $this->search();
    }

    public function updatedQuery()
    {
        $this->search();
    }

    public function search()
    {
        if (! $this->query) {
            $this->results = [];

            return;
        }

        $this->results = app(\App\Support\Search\Search::class)->search($this->query);
    }

    public function clear()
    {
        $this->query = '';
        $this->search();
    }
}
