<?php

namespace App\Livewire\Pages\Partials;

use App\Models\Page;
use Livewire\Component;
use App\Models\PageSection;

class SectionsList extends Component
{
    public $sectionsList = [];
    public $page_id;

    public function mount($page)
    {
        $this->page_id = $page;
        $this->loadPageSections();
    }

    public function loadPageSections()
    {
        $this->sectionsList = PageSection::where('page_id', $this->page_id)
            ->orderBy('sort_order')
            ->get();
    }

    public function editSection($sectionId)
    {
       
        $this->dispatch('editSectionRequested', sectionId: $sectionId);
        //  $this->showForm = true;
    }

    public function deleteSection($id)
    {
        PageSection::where('ps_id', $id)->delete();
        $this->loadPageSections();

        session()->flash('success', 'Section deleted');
    }

    public function render()
    {
        return view('livewire.pages.partials.sections-list');
    }
}