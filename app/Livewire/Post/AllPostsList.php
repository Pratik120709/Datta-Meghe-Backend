<?php

namespace App\Livewire\Post;

use Livewire\Component;
use App\Models\pagesection;

class AllPostsList extends Component
{
    public $page;
    public $section;

    public function mount($page = null, $section = null)
    {
        $this->page = $page;
        $this->section = $section;
    }

    public function render()
    {
        $query = pagesection::with('page')

            // ✅ ONLY Departments & Programs
            ->whereIn('section_key', [
                'departments',
                'institute_programs_section'
            ]);

        // page filter
        if ($this->page) {
            $query->where('page_id', $this->page);
        }

        // category filter (optional)
        if ($this->section) {
            $query->where('section_key', $this->section);
        }

        return view('livewire.post.all-posts-list', [
            'list' => $query->get()
        ]);
    }
}