<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Article;

class SearchBarHome extends Component
{

    public $search = "";

    public function render()
    {
        $result = Article::query()
                        ->where('title', 'like', '%' . $this->search . '%')
                        ->orWhere('content', 'like', '%' . $this->search . '%')
                        ->orderBy('created_at', 'asc')
                        ->get();

        return view('livewire.search-bar-home', ['articles' => $result]);
    }
}
