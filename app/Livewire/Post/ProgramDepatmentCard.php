<?php

namespace App\Livewire\Post;

use App\Models\Page;
use Livewire\Component;
use App\Models\MicroPage;
use App\Models\pagesection;
use App\Models\SectionMaster;
use Livewire\WithFileUploads;

class ProgramDepatmentCard extends Component
{
    

    public $page_id;
    public $section_key;
    use WithFileUploads;
    public $page;
    public $category;
    public $page_name;
    public $schema = [];
    public $content = [];
    public $sectionsList = [];
    public $editingSectionId = null;

        public function getSectionsProperty()
    {
        return SectionMaster::where('status',1)->get();
    }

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

        public function addRepeatableItem($group)
        {
            if (!isset($this->content[$group])) {
                $this->content[$group] = [];
            }

            $this->content[$group][] = [];
        }

        public function saveSection()
        {
            
            if (isset($this->content['main']['img']) && is_object($this->content['main']['img'])) {
                $path = $this->content['main']['img']->store('sections', 'public');
                $this->content['main']['img'] = $path;
            }

            if ($this->editingSectionId) {
                //  update
                // pagesection::where('ps_id', $this->editingSectionId)->update([
                //     'section_content' => $this->content,
                // ]);

                // session()->flash('success', 'Section updated successfully');
            } else {
                // create
                pagesection::create([
                    'page_id' => $this->page_id,
                    'section_key' => $this->section_key,
                    'section_content' => $this->content,
                    'sort_order' => 1,
                    'status' => 1,
                ]);

                session()->flash('success', 'Section added successfully');
            }

            // Reset form after save
            $this->resetForm();

            // Refresh list (event based)
            $this->dispatch('refreshSectionsList');
        }

        public function resetForm()
        {
            $this->section_key = null;
            $this->schema = [];
            $this->content = [];
            $this->editingSectionId = null;
        }
        public function updatedSectionKey($value)
{
    $this->loadSection();
}

    
    public function render()
    {
        // return view('livewire.post.program-depatment-card',)->layout('components.layouts.app');
        return view('livewire.post.program-depatment-card', ['pages' => Page::where('status',1)->get(),'categories' => SectionMaster::whereIn('section_key',['institute_programs_section','departments'])->get(),])->layout('components.layouts.app');
    }
}