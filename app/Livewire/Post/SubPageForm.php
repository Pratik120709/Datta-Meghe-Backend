<?php

namespace App\Livewire\Post;

use Livewire\Component;
use App\Models\Page;
use App\Models\pagesection;
use App\Models\MicroPage;
use App\Models\SectionMaster;

class SubPageForm extends Component
{
    public $page;
    public $section;
    public $slug;

    public $pageName;
    public $sectionName;
    public $cardTitle;

    public $schema = [];
    public $content = [];

    // UI state (accordion)
    public $openTabIndex = null;
    public $openProgramIndex = null;

    public function mount($page, $section, $slug)
    {
        $this->page = Page::findOrFail($page);
        $this->section = $section;
        $this->slug = $slug;

        $this->pageName = $this->page->page_title;
        $this->sectionName = ucwords(str_replace('_', ' ', $section));
        $this->cardTitle = ucwords(str_replace('-', ' ', $slug));

        // Load section schema
        $sectionMaster = SectionMaster::where(
            'section_key',
            'programs_subpage'
        )->first();

        $this->schema = json_decode($sectionMaster->form_schema, true);

        // Load existing data if exists
        $this->loadExistingData();
    }

    private function loadExistingData()
    {
        $pageSection = pagesection::where('page_id', $this->page->id)
            ->where('section_key', $this->section)
            ->first();

        if (!$pageSection) return;

        $micro = MicroPage::where('page_section_id', $pageSection->ps_id)
            ->where('slug', $this->slug)
            ->first();

        if ($micro) {
            $this->content = $micro->content;
        }
    }

    // Repeatable handlers
    public function addRepeatableItem($group)
    {
        $this->content[$group][] = [];
    }

    public function saveSubPage()
    {
        $pageSection = pagesection::where('page_id', $this->page->id)
            ->where('section_key', $this->section)
            ->first();

        MicroPage::updateOrCreate(
            [
                'page_section_id' => $pageSection->ps_id,
                'slug' => $this->slug,
            ],
            [
                'title' => $this->cardTitle,
                'content' => $this->content,
                'status' => 1,
            ]
        );

        session()->flash('success', 'Sub Page Saved Successfully');
    }

    public function render()
    {
        return view('livewire.post.sub-page-form')
            ->layout('components.layouts.app');
    }
}