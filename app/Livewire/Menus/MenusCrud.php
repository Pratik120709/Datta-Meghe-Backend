<?php

namespace App\Livewire\Menus;

use App\Models\Menu;
use App\Models\Page;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination; // Assuming you have a Page model

class MenusCrud extends Component
{
    use WithFileUploads;
    use WithPagination;

    public $showForm = false;

    public $menu_id;

    // Form fields
    public $bar_type = 'header';

    public $title = '';

    public $link_type = 'none';

    public $page_id = null;

    public $section_id = '';

    public $custom_url = '';

    public $position = 'main';

    public $parent_menu = null;

    public $campus_type = 'main';

    public $icon = null;

    public $image = null;

    public $description = '';

    // public $sort_order = 0;
    public $status = 'active';

    public $micro_page_id = null;

    public $subpages_id = null;

    public $column_position = null;

    public $sort_order = null;

    // For file uploads
    public $icon_file = null;

    public $image_file = null;

    // Data lists
    // public $menus = [];
    public $pages = [];

    // public $parentMenus = [];
    public $microPages = [];

    public $subPages = [];

    // filter
    public $barTypeTemp = '';

    public $positionTemp = '';

    public $parentMenuTemp = '';

    public $filterBarType = '';

    public $filterPosition = '';

    public $filterParentMenu = '';

    protected $listeners = ['deleteMenuConfirmed'];

    protected $paginationTheme = 'bootstrap';

    public $perPage = 15;

    protected $rules = [ 
        //     'bar_type' => 'required|in:header,footer',
        //     'title' => 'required|string|max:255',
        //     'link_type' => 'required|in:none,page,section,custom,micro_page',
        //     'page_id' => 'nullable|required_if:link_type,page|exists:pages,id',
        //     'section_id' => 'nullable|string|max:255',
        //     'custom_url' => 'nullable|required_if:link_type,custom|url|max:500',
        //     'position' => 'required|in:top,main,footer,bottom',
        //     'parent_id' => 'nullable|exists:menus,bar_id',
        //     'campus_type' => 'required|in:main,off,none',
        //     'icon_file' => 'nullable|image|max:2048',
        //     'image_file' => 'nullable|image|max:2048',
        //     'description' => 'nullable|string|max:500',
        //     'sort_order' => 'required|integer',
        //     'status' => 'required|in:active,inactive',
        //     'micro_page_id' => 'nullable|required_if:link_type,micro_page|exists:pages,id',
        //     'column_position' => 'nullable|in:column1,column2,column3,bottom',
    ];

    // filter
    public function getMenusProperty()
    {
        return Menu::query()
            ->when($this->filterBarType !== '', fn ($q) => $q->where('bar_type', $this->filterBarType)
            )
            ->when($this->filterPosition !== '', fn ($q) => $q->where('position', $this->filterPosition)
            )
            ->when($this->filterParentMenu !== '', function ($q) {
                if ($this->filterParentMenu === 'none') {
                    $q->whereNull('parent_menu');
                } else {
                    $q->where('parent_menu', $this->filterParentMenu);
                }
            })
            ->orderBy('sort_order')
            // ->get();
            ->paginate($this->perPage);

    }

    public function applyFilters()
    {
        $this->filterBarType = $this->barTypeTemp;
        $this->filterPosition = $this->positionTemp;
        $this->filterParentMenu = $this->parentMenuTemp;

        $this->resetPage(); // 🔥 important
    }

    public function resetFilters()
    {
        $this->barTypeTemp = '';
        $this->positionTemp = '';
        $this->parentMenuTemp = '';

        $this->filterBarType = '';
        $this->filterPosition = '';
        $this->filterParentMenu = '';

        $this->resetPage(); // 🔥 important
    }

    public function mount()
    {
        $this->loadData();
    }

    public function loadData()
    {
        $this->pages = Page::where('status', 1)->get();

        $this->microPages = Page::where('status', 1)
            ->where('page_type', 'independent_pages')
            ->get();

        $this->subPages = Page::where('status', 1)
            ->where('page_type', 'subpages')
            ->get();
    }

    public function updatedLinkType()
    {
        if ($this->link_type !== 'micro_page') {
            $this->micro_page_id = null;
        }

        if ($this->link_type !== 'subpages') {
            $this->subpages_id = null;
        }
    }

    public function openForm()
    {
        $this->resetForm();
        $this->showForm = true;
    }

    public function closeForm()
    {
        $this->showForm = false;
        $this->resetForm();
    }

    public function store()
    {

        // $this->validate();

        // Handle file uploads
        $iconPath = $this->icon;
        $imagePath = $this->image;

        if ($this->icon_file) {
            $iconPath = $this->icon_file->store('menu-icons', 'public');
        }

        if ($this->image_file) {
            $imagePath = $this->image_file->store('menu-images', 'public');
        }
        // Auto sort order if empty
        // if ($this->sort_order === null || $this->sort_order === '') {
        //     $this->sort_order = Menu::where('position', $this->position)
        //         ->where('bar_type', $this->bar_type)
        //         ->max('sort_order') + 1;
        // }
        $sortOrder = $this->sort_order ?? 0;


        Menu::create([

            'bar_type' => $this->bar_type,
            'title' => $this->title,
            'link_type' => $this->link_type,
            'page_id' => in_array($this->link_type, ['page', 'subpages']) ? $this->page_id : null,
            'section_id' => $this->link_type === 'section' ? $this->section_id : null,
            'custom_url' => $this->link_type === 'custom' ? $this->custom_url : null,
            'position' => $this->position,
            'parent_menu' => $this->parent_menu === 'none' ? null : $this->parent_menu,
            'campus_type' => $this->campus_type,
            'icon' => $iconPath,
            'image' => $imagePath,
            'description' => $this->description,
            // 'sort_order' => $this->sort_order,
            'sort_order' => $sortOrder,
            'status' => $this->status,
            'micro_page_id' => $this->link_type === 'micro_page' ? $this->micro_page_id : null,
            'column_position' => $this->column_position,
        ]);

        $this->closeForm();
        $this->loadData();
        session()->flash('success', 'Menu added successfully.');
    }

    public function edit($id)
    {
        $menu = Menu::findOrFail($id);

        $this->menu_id = $menu->id;
        $this->bar_type = $menu->bar_type;
        $this->title = $menu->title;
        $this->link_type = $menu->link_type;
        $this->page_id = $menu->page_id;
        $this->section_id = $menu->section_id;
        $this->custom_url = $menu->custom_url;
        $this->position = $menu->position;
        $this->parent_menu = $menu->parent_menu;
        $this->campus_type = $menu->campus_type;
        $this->icon = $menu->icon;
        $this->image = $menu->image;
        $this->description = $menu->description;
        $this->sort_order = $menu->sort_order;
        $this->status = $menu->status;
        $this->micro_page_id = $menu->micro_page_id;
        $this->subpages_id = $menu->page_id;
        $this->column_position = $menu->column_position;

        // $this->loadParentMenus();
        $this->showForm = true;
    }

    public function update()
    {
        // $this->validate();

        $menu = Menu::findOrFail($this->menu_id);

        // if ($this->sort_order === null || $this->sort_order === '') {
        //     $this->sort_order = Menu::where('id', '!=', $this->menu_id)
        //         ->where('position', $this->position)
        //         ->max('sort_order') + 1;
        // }
        
 $sortOrder = $this->sort_order ?? 0;
        // Handle file uploads
        $iconPath = $menu->icon;
        $imagePath = $menu->image;

        if ($this->icon_file) {
            // Delete old icon if exists
            if ($menu->icon && Storage::disk('public')->exists($menu->icon)) {
                Storage::disk('public')->delete($menu->icon);
            }
            $iconPath = $this->icon_file->store('menu-icons', 'public');
        }

        if ($this->image_file) {
            // Delete old image if exists
            if ($menu->image && Storage::disk('public')->exists($menu->image)) {
                Storage::disk('public')->delete($menu->image);
            }
            $imagePath = $this->image_file->store('menu-images', 'public');
        }
        $menu->update([
            'bar_type' => $this->bar_type,
            'title' => $this->title,
            'link_type' => $this->link_type,
            'page_id' => $this->link_type === 'page' ? $this->page_id : null,
            'section_id' => $this->link_type === 'section' ? $this->section_id : null,
            'custom_url' => $this->link_type === 'custom' ? $this->custom_url : null,
            'position' => $this->position,
            'parent_menu' => $this->parent_menu,
            'campus_type' => $this->campus_type,
            'icon' => $iconPath,
            'image' => $imagePath,
            'description' => $this->description,
            // 'sort_order' => $this->sort_order,
            'sort_order' => $sortOrder,
            'status' => $this->status,
            'micro_page_id' => $this->link_type === 'micro_page' ? $this->micro_page_id : null,
            'column_position' => $this->column_position,
        ]);

        $this->closeForm();
        $this->loadData();
        session()->flash('success', 'Menu updated successfully.');
    }

    public function confirmDelete($id)
    {
        $this->dispatch('swal:confirm', [
            'id' => $id,
            'title' => 'Delete Menu?',
            'text' => 'This menu will be permanently deleted.',
            'icon' => 'warning',
            'event' => 'deleteMenuConfirmed',
        ]);
    }

    public function delete($id)
    {
        $menu = Menu::findOrFail($id);

        if ($menu->icon && Storage::disk('public')->exists($menu->icon)) {
            Storage::disk('public')->delete($menu->icon);
        }

        if ($menu->image && Storage::disk('public')->exists($menu->image)) {
            Storage::disk('public')->delete($menu->image);
        }

        $menu->delete();

        session()->flash('success', 'Menu deleted successfully.');
    }

    private function resetForm()
    {
        $this->reset([
            'menu_id',
            'bar_type',
            'title',
            'link_type',
            'page_id',
            'section_id',
            'custom_url',
            'position',
            'parent_menu',
            'campus_type',
            'icon_file',
            'image_file',
            'description',
            'sort_order',
            'status',
            'micro_page_id',
            'subpages_id',
            'column_position',
        ]);

        // Reset file inputs
        $this->icon = null;
        $this->image = null;
        $this->bar_type = 'header';
        $this->link_type = 'none';
        $this->position = 'main';
        $this->campus_type = 'main';
        $this->status = 'active';
        $this->sort_order = 0;
    }

    public function render()
    {
        return view('livewire.menus.menus-crud', [
            'menus' => $this->menus,
        ]);
    }
}