<?php

namespace App\Livewire\Post;

use Livewire\Component;
use App\Models\Page;
use App\Models\pagesection;
use App\Models\MicroPage;

class SubPageForm extends Component
{
    public $page;
    public $section;
    public $slug;

    public $pageName;
    public $sectionName;
    public $cardTitle;

    public $content = [];

    public function mount($page, $section, $slug)
    {
        $this->page = Page::findOrFail($page);
        $this->section = $section;
        $this->slug = $slug;

        $this->pageName = $this->page->page_title;
        $this->sectionName = ucwords(str_replace('_',' ', $section));
        $this->cardTitle = ucwords(str_replace('-',' ', $slug));

        // // check if subpage already exists
        // $micro = MicroPage::where('slug', $slug)
        //     ->where('page_id', $page)
        //     ->first();

        // if ($micro) {
        //     $this->content = $micro->content;
        // }
    }

    // public function save()
    // {
    //     MicroPage::updateOrCreate(
    //         [
    //             'slug' => $this->slug,
    //             'page_id' => $this->page->id,
    //         ],
    //         [
    //             'page_section_id' => pagesection::where('page_id',$this->page->id)
    //                 ->where('section_key',$this->section)
    //                 ->value('ps_id'),

    //             'title' => $this->cardTitle,
    //             'content' => $this->content,
    //             'status' => 1
    //         ]
    //     );

    //     session()->flash('success','Sub page saved successfully');
    // }

    public function render()
    {
        return view('livewire.post.sub-page-form')
            ->layout('components.layouts.app');
    }
}