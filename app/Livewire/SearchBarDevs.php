<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Dev;

class SearchBarDevs extends Component
{
    public $search = "";

    public function render()
    {
        $results = Dev::query()->where('user_id', auth()->id())->where(function($q) {
            $q->where('name', 'like', '%' . $this->search . '%')
            ->orWhere('email', 'like', '%' . $this->search . '%')
            ->orWhere('seniority', 'like', '%' . $this->search . '%')
            ->orWhere('skills', 'like', '%' . $this->search . '%');
        })
            ->orderBy('name', 'asc')
            ->paginate(8);


        return view('livewire.search-bar-devs', ['devs' => $results]);
    }
}
