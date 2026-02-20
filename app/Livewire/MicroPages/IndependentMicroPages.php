<?php

namespace App\Livewire\MicroPages;

use Livewire\Component;
use App\Models\Page;

use Illuminate\Support\Str;

class IndependentMicroPages extends Component
{
    public $pages, $page_id;
    public $page_title, $page_type;
    public $meta_title, $meta_description, $meta_keywords;
    public $status = 1;

    protected $rules = [
        'page_title' => 'required|string|max:255',
        'page_type'  => 'required',
    ];

    public function mount()
    {
        $this->loadPages();
    }

    public function loadPages()
    {
        $this->pages = Page::whereIn('page_type', [
            // 'subpages',
            'independent_pages'
        ])->latest()->get();
    }


    public function resetForm()
    {
        $this->reset([
            'page_id','page_title','page_type',
            'meta_title','meta_description','meta_keywords',
            'status'
        ]);
        $this->status = 1;
    }

    public function store()
    {
        $this->validate();

        Page::create([
            'page_title'       => $this->page_title,
            'slug'             => Str::slug($this->page_title),
            'page_type'        => $this->page_type,
            'meta_title'       => $this->meta_title,
            'meta_description' => $this->meta_description,
            'meta_keywords'    => $this->meta_keywords,
            'status'           => $this->status,
        ]);

        session()->flash('success','Page Created Successfully');
        $this->resetForm();
        $this->loadPages();
    }

    public function edit($id)
    {
        $page = Page::findOrFail($id);

        $this->page_id = $page->id;
        $this->page_title = $page->page_title;
        $this->page_type = $page->page_type;
        $this->meta_title = $page->meta_title;
        $this->meta_description = $page->meta_description;
        $this->meta_keywords = $page->meta_keywords;
        $this->status = $page->status;
        $this->showForm = true;
    }

    public function update()
    {
        $this->validate();

        $page = Page::findOrFail($this->page_id);

        $page->update([
            'page_title'       => $this->page_title,
            'slug'             => Str::slug($this->page_title),
            'page_type'        => $this->page_type,
            'meta_title'       => $this->meta_title,
            'meta_description' => $this->meta_description,
            'meta_keywords'    => $this->meta_keywords,
            'status'           => $this->status,
        ]);

        session()->flash('success','Page Updated Successfully');
        $this->resetForm();
        $this->loadPages();
    }
    public $showForm = false;

    public function openForm()
    {
        $this->resetForm();
        $this->showForm = true;
    }

    public function closeForm()
    {
        $this->showForm = false;
    }


    public function delete($id)
    {
        Page::find($id)->delete();
        session()->flash('success','Page Deleted');
        $this->loadPages();
    }


    public function render()
    {
        return view('livewire.micro-pages.independent-micro-pages')->layout('components.layouts.app');
    }
}