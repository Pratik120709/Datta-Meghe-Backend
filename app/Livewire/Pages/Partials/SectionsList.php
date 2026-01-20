<?php

namespace App\Livewire\Pages\Partials;

use App\Models\Page;
use Livewire\Component;
use App\Models\PageSection;

class SectionsList extends Component
{
    public $sectionsList = [];
    public $page_id;
    public $page;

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

    public function moveUp($id)
    {
        $current = PageSection::find($id);

        $previous = PageSection::where('page_id', $current->page_id)
            ->where('sort_order', '<', $current->sort_order)
            ->orderBy('sort_order', 'desc')
            ->first();

        if ($previous) {
            [$current->sort_order, $previous->sort_order] =
            [$previous->sort_order, $current->sort_order];

            $current->save();
            $previous->save();
        }
    }

    public function moveDown($id)
    {
        $current = PageSection::find($id);

        $next = PageSection::where('page_id', $current->page_id)
            ->where('sort_order', '>', $current->sort_order)
            ->orderBy('sort_order')
            ->first();

        if ($next) {
            [$current->sort_order, $next->sort_order] =
            [$next->sort_order, $current->sort_order];

            $current->save();
            $next->save();
        }
    }

    protected $listeners = ['refreshSectionsList' => '$refresh'];


    public function render()
    {
        // return view('livewire.pages.partials.sections-list');
        $sections = PageSection::where('page_id', $this->page)
            ->orderBy('sort_order')   // ✅ YAHAN
            ->get();

        return view('livewire.pages.partials.sections-list', [
            'sections' => $sections
        ]);
    }
}