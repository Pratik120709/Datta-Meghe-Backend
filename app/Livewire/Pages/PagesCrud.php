<?php

namespace App\Livewire\Pages;

use App\Models\Page;
use Livewire\Component;
use Illuminate\Support\Str;
use Livewire\WithPagination;

class PagesCrud extends Component
{
    use WithPagination;
    public $pages, $page_id;
    public $page_title, $page_type;
    public $page_title_code;
    public $meta_title, $meta_description, $meta_keywords;
    public $status = 1;
    
    protected $paginationTheme = 'bootstrap';
    public $perPage = 15;

    protected $listeners = ['deletePageConfirmed'];

    protected $rules = [
        'page_title' => 'required|string|max:255',
        'page_type'  => 'required',
    ];

    public function mount()
    { 
        $this->loadPages();
    }

    // public function loadPages()
    // {
    //     $this->pages = page::latest()->get();
    // }

     public function loadPages()
    {
        $this->pages = Page::whereIn('page_type', [
            'institute',
            'non_institute'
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
            'page_title_code'  => $this->page_title_code,
            'slug'             => Str::slug($this->page_title_code ?: $this->page_title),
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
        $this->page_title_code = $page->page_title_code;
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

        $page = page::findOrFail($this->page_id);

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


    // public function delete($id)
    // {
    //     page::find($id)->delete();
    //     session()->flash('success','Page Deleted');
    //     $this->loadPages();
    // }

    public function confirmDelete($id)
    {
        $this->dispatch('swal:confirm', [
            'id' => $id,
            'title' => 'Delete Menu?',
            'text' => 'This menu will be permanently deleted.',
            'icon' => 'warning',
            'event' => 'deletePageConfirmed',
        ]);
    }

    public function delete($id)
    {
        $page = Page::findOrFail($id);

        if ($page->icon && Storage::disk('public')->exists($page->icon)) {
            Storage::disk('public')->delete($page->icon);
        }

        if ($page->image && Storage::disk('public')->exists($page->image)) {
            Storage::disk('public')->delete($page->image);
        }

        $page->delete();
         // 🔥 THIS IS THE KEY LINE
        $this->loadPages();

        session()->flash('success', 'page deleted successfully.');
    }



    public function render()
    {
        return view('livewire.pages.pages-crud')->layout('components.layouts.app');
    }
}