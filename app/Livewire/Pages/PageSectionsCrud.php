<?php

namespace App\Livewire\Pages;

use App\Models\Page;
use Livewire\Component;
use App\Models\PageSection;
use App\Models\SectionMaster;
use Livewire\WithFileUploads;

class PageSectionsCrud extends Component
{
    use WithFileUploads;
    public $page;
    public $page_id;
    public $page_name;
    public $section_key;
    public $schema = [];
    public $content = [];



    public function mount($page)
    {
        $this->page = Page::findOrFail($page);
        $this->page_id = $this->page->id;
        $this->page_name = $this->page->page_title;
    }

    public function getSectionsProperty()
    {
        return SectionMaster::where('status',1)->get();
    }

    // public function updatedSectionKey($value)
    // {
    //     $section = SectionMaster::where('section_key',$value)->first();
    //     if ($section) {
    //     $this->schema = $section->form_schema;
    //     $this->content = []; // reset old data
    //     } else {
    //         $this->schema = [];
    //     }
    // }

    public function loadSection()
    {
        if (!$this->section_key) {
            $this->schema = [];
            return;
        }

        $section = SectionMaster::where('section_key', $this->section_key)->first();

        if ($section) {
            $this->schema = is_array($section->form_schema)
                ? $section->form_schema
                : json_decode($section->form_schema, true);

            $this->content = [];
        }
    }



    public function saveSection()
    {
        PageSection::create([
            'page_id' => $this->page_id,
            'section_key' => $this->section_key,
            'section_content' => $this->content,
            'sort_order' => 1,
            'status' => 1,
        ]);

        session()->flash('success','Section added successfully');
    }



    

   

  

    






    public function render()
    {
        return view('livewire.pages.page-sections-crud')->layout('components.layouts.app');
    }
}