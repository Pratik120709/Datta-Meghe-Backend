<?php

namespace App\Livewire\Post;

use Livewire\Component;
use App\Models\pagesection;
use Illuminate\Support\Str; // ✅ IMPORT REQUIRED

class AllCards extends Component
{
    public $page_id;
    public $section_key;

    public $cards = [];
    public $heading = '';

    public function mount($page, $section)
    {
        $this->page_id = $page;
        $this->section_key = $section;

        $this->loadCards();
    }

    public function loadCards()
    {
        $section = pagesection::where('page_id', $this->page_id)
            ->where('section_key', $this->section_key)
            ->first();

        if (!$section) {
            return;
        }

        $content = $section->section_content;

        // Heading
        $this->heading = $content['header']['heading'] ?? '';

        // Cards key
        $key = $this->section_key === 'departments'
            ? 'departments'
            : 'programs';

        // ✅ AUTO-GENERATE SLUG SAFELY
        $this->cards = collect($content[$key] ?? [])
            ->map(function ($card) {
                if (!isset($card['slug']) && isset($card['title'])) {
                    $card['slug'] = Str::slug($card['title']);
                }
                return $card;
            })
            ->toArray();
    }

    public function render()
    {
        return view('livewire.post.all-cards')
            ->layout('components.layouts.app');
    }
}