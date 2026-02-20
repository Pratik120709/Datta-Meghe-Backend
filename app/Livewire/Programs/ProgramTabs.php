<?php

namespace App\Livewire\Programs;

use App\Models\MicroPage;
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

    // UI state (accordion)
    public $openTabIndex = null;

    public $openProgramIndex = null;

    // public function mount($page, $section, $slug)
    // {
    //     $this->page = Page::findOrFail($page);
    //     $this->section = $section;
    //     $this->slug = $slug;

    //     $this->pageName = $this->page->page_title;
    //     $this->sectionName = ucwords(str_replace('_', ' ', $section));
    //     $this->cardTitle = ucwords(str_replace('-', ' ', $slug));

    //     // Load section schema
    //     $sectionMaster = SectionMaster::where(
    //         'section_key',
    //         'programs_subpage'
    //     )->first();

    //     $this->schema = json_decode($sectionMaster->form_schema, true);

    //     // Load existing data if exists
    //     $this->loadExistingData();
    // }

   public function mount($page)
{
    $this->page = Page::findOrFail($page);

    $this->section = 'programs_section';
    $this->slug = 'medicine';

    $this->pageName = $this->page->page_title;
    $this->sectionName = 'Programs Section';
    $this->cardTitle = 'Medicine';

    $sectionMaster = SectionMaster::where('section_key', 'programs_subpage')->first();
    $this->schema = json_decode($sectionMaster->form_schema, true);

    $this->content = [
        'tabs' => [['tab_id' => '', 'tab_label' => '', 'icon' => '']],
        'programs' => [[
            'tab_id' => '',
            'category' => '',
            'title' => '',
            'college_name' => '',
            'eligibility' => '',
            'duration' => '',
            'description' => '',
        ]],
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

        if (! $pageSection) {
            return;
        }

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

    public function saveSubPage()
    {
        $pageSection = PageSection::where('page_id', $this->page->id)
            ->where('section_key', $this->section)
            ->firstOrFail();

        MicroPage::updateOrCreate(
            [
                'page_section_id' => $pageSection->ps_id,
                'slug' => $this->slug,
            ],
            [
                'page_slug' => $this->page->slug, 
                'title' => $this->cardTitle,
                'content' => $this->content,
                'status' => 1,
            ]
        );

        session()->flash('success', 'Sub Page Saved Successfully');
    }

    public function render()
    {
        return view('livewire.programs.program-tabs')->layout('components.layouts.app');
    }
}