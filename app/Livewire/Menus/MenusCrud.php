<?php

namespace App\Livewire\Menus;

use Livewire\Component;
use App\Models\Menu;

class MenusCrud extends Component
{
    public $showForm = false;

    public $menu_id;
    public $bar_type;
    public $title;
    public $link_type;
    public $custom_url;
    public $position;
    public $parent_id;
    public $sort_order;
    public $status = 1;
    public $menus;

    protected $rules = [
        'bar_type'   => 'required',
        'title'      => 'required|string|max:255',
        'link_type'  => 'required',
        'custom_url' => 'nullable|string|max:255',
        'position'   => 'nullable',
        'sort_order' => 'nullable|integer',
    ];

       public function mount()
    {
        $this->loadMenus();
    }

    public function loadMenus()
    {
        $this->menus = Menu::latest()->get();
    }

    public function openForm()
    {
        $this->resetForm();
        $this->showForm = true;
    }

    public function closeForm()
    {
        $this->showForm = false;
    }

    public function store()
    {
        $this->validate();

        Menu::create([
            'bar_type'   => $this->bar_type,
            'title'      => $this->title,
            'link_type'  => $this->link_type,
            'custom_url' => $this->custom_url,
            'position'   => $this->position,
            'parent_id'  => $this->parent_id,
            'sort_order' => $this->sort_order,
        ]);

        $this->closeForm();
        session()->flash('success', 'Menu added successfully.');
    }

    public function edit($id)
    {
        $menu = Menu::findOrFail($id);

        $this->menu_id   = $menu->id;
        $this->bar_type  = $menu->bar_type;
        $this->title     = $menu->title;
        $this->link_type = $menu->link_type;
        $this->custom_url = $menu->custom_url;
        $this->position  = $menu->position;
        $this->parent_id = $menu->parent_id;
        $this->sort_order = $menu->sort_order;

        $this->showForm = true;
    }

    public function update()
    {
        $this->validate();

        Menu::where('id', $this->menu_id)->update([
            'bar_type'   => $this->bar_type,
            'title'      => $this->title,
            'link_type'  => $this->link_type,
            'custom_url' => $this->custom_url,
            'position'   => $this->position,
            'parent_id'  => $this->parent_id,
            'sort_order' => $this->sort_order,
        ]);

        $this->closeForm();
        session()->flash('success', 'Menu updated successfully.');
    }

    public function delete($id)
    {
        Menu::findOrFail($id)->delete();
        session()->flash('success', 'Menu deleted successfully.');
    }

    private function resetForm()
    {
        $this->reset([
            'menu_id',
            'bar_type',
            'title',
            'link_type',
            'custom_url',
            'position',
            'parent_id',
            'sort_order',
        ]);
    }

  public function render()
    {
        return view('livewire.menus.menus-crud')->layout('components.layouts.app');
    }
}
