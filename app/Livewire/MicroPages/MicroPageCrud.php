<?php

namespace App\Livewire\MicroPages;

use Livewire\Component;
use App\Models\MicroPage;
use Illuminate\Support\Str;

class MicroPageCrud extends Component
{
    public $page_section_id;
    public $title;
    public $slug;
    public $content = [];

    public function mount($pageSectionId)
    {
        $this->page_section_id = $pageSectionId;
    }

    public function save()
    {
        MicroPage::create([
            'page_section_id' => $this->page_section_id,
            'title' => $this->title,
            'slug' => Str::slug($this->title),
            'content' => $this->content,
            'status' => 1,
        ]);

        session()->flash('success','Micro Page Created');
    }

    public function render()
    {
        return view('livewire.micro-pages.micro-page-crud')
            ->layout('components.layouts.app');
    }
}