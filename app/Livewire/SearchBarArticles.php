<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Article;

class SearchBarArticles extends Component
{

    public $search = "";

    public function render()
    {
        $results = Article::query()->where('user_id', auth()->id())
            ->where(function($q) {
                $q->where('title', 'like', '%' . $this->search . '%')
                ->orWhere('content', 'like', '%' . $this->search . '%')
                ->orWhere('slug', 'like', '%' . $this->search . '%');
            })
            ->orderBy('created_at', 'asc')
            ->paginate(8);

        return view('livewire.search-bar-articles', ['articles'=>$results]);
    }
}
