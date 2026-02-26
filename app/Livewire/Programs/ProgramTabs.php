<?php

namespace App\Livewire\Programs;

use App\Models\Page;
use App\Models\PageSection;
use App\Models\SectionMaster;
use Livewire\Component;

class ProgramTabs extends Component
{
    public $page;
    public $section;
    public $slug;

    public $pageName;
    public $sectionName;
    public $cardTitle;

    public $schema = [];
    public $content = [];

    public $openTabIndex = null;
    public $openProgramIndex = null;

    public function mount($page)
    {
        $this->page = Page::findOrFail($page);

        $this->section = 'programs_subpage';
        $this->slug = 'medicine';

        $this->pageName = $this->page->page_title;
        $this->sectionName = 'Programs Section';
        $this->cardTitle = 'Medicine';

        // Load section schema (optional)
        $sectionMaster = SectionMaster::where('section_key', 'programs_subpage')->first();
        if ($sectionMaster) {
            $this->schema = json_decode($sectionMaster->form_schema, true);
        }

        // Default Structure
        $this->content = [
            'tabs' => [
                ['tab_id' => '', 'tab_label' => '', 'icon' => '']
            ],
            'programs' => [
                [
                    'tab_id' => '',
                    'category' => '',
                    'title' => '',
                    'college_name' => '',
                    'eligibility' => '',
                    'duration' => '',
                    'description' => '',
                ]
            ],
            'settings' => [
                'apply_label' => 'Apply Now',
                'popup_title' => '',
                'nopaperform_id' => '',
                'search_placeholder' => 'Search programs...',
            ],
        ];

        $this->loadExistingData();
    }

    private function loadExistingData()
    {
        $pageSection = PageSection::where('page_id', $this->page->id)
            ->where('section_key', $this->section)
            ->first();

        if ($pageSection && $pageSection->section_content) {
            $this->content = $pageSection->section_content;
        }
    }

    // =============================
    // Add Repeatable Items
    // =============================

    public function addRepeatableItem($group)
    {
        if ($group === 'tabs') {
            $this->content['tabs'][] = [
                'tab_id' => '',
                'tab_label' => '',
                'icon' => '',
            ];
        }

        if ($group === 'programs') {
            $this->content['programs'][] = [
                'tab_id' => '',
                'category' => '',
                'title' => '',
                'college_name' => '',
                'eligibility' => '',
                'duration' => '',
                'description' => '',
            ];
        }
    }

    // =============================
    // SAVE DATA TO PAGESECTIONS
    // =============================

    public function saveSubPage()
{
    PageSection::updateOrCreate(
        [
            'page_id' => $this->page->id,
            'section_key' => $this->section,
        ],
        [
            'section_content' => $this->content,
            'sort_order' => 1,
            'status' => 1,
        ]
    );

    session()->flash('success', 'Programs Section Saved Successfully');
}

public function removeRepeatableItem($group, $index)
{
    if (isset($this->content[$group][$index])) {
        unset($this->content[$group][$index]);
        $this->content[$group] = array_values($this->content[$group]);
    }
}

    public function render()
    {
        return view('livewire.programs.program-tabs')
            ->layout('components.layouts.app');
    }
}