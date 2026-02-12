<?php

namespace App\Livewire\AnnouncementsBulletin;

use App\Models\AnnouncementCategory;
use Illuminate\Support\Str;
use Livewire\Component;

class Category extends Component
{
    public $name;

    public $status = 1;

    public $category_id;

    public $isEdit = false;

    protected $rules = [
        'name' => 'required|string|unique:announcement_categories,name',

    ];

    public function save()
    {
        $this->validate([
            'name' => 'required|string|unique:announcement_categories,name,'.$this->category_id,
        ]);

        AnnouncementCategory::create([
            'name' => $this->name,
            'slug' => Str::slug($this->name),
            'status' => $this->status,
        ]);

        session()->flash('success', 'Category added successfully');

        $this->reset();
        $this->showForm = false;
    }

    public function edit($id)
    {
        $cat = AnnouncementCategory::findOrFail($id);

        $this->category_id = $cat->id;
        $this->name = $cat->name;
        $this->status = $cat->status;
        $this->isEdit = true;

        $this->showForm = true;
    }

    public function update()
{
    $this->validate([
        'name' => 'required|string|unique:announcement_categories,name,' . $this->category_id,
    ]);

    $cat = AnnouncementCategory::findOrFail($this->category_id);

    $cat->update([
        'name'   => $this->name,
        'slug'   => Str::slug($this->name),
        'status' => $this->status,
    ]);

    session()->flash('success', 'Category updated successfully');

    $this->reset();
    $this->isEdit = false;
    $this->showForm = false;
}


    public function delete($id)
    {
        AnnouncementCategory::findOrFail($id)->delete();
        session()->flash('success', 'Category deleted');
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

    public function resetForm()
    {
        $this->reset([
            'name',
            'status',
            'category_id',
            'isEdit',
        ]);

        $this->resetErrorBag();
        $this->resetValidation();
    }

    public function render()
    {
        return view('livewire.announcements-bulletin.category', [
            'categories' => AnnouncementCategory::orderBy('name')->get(),
        ])->layout('components.layouts.app');
    }
}