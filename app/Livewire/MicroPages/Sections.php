<?php

namespace App\Livewire\MicroPages;

use App\Models\Page;
use Livewire\Component;
// use App\Models\MicroPage;
use App\Models\SectionMaster;
use App\Support\SectionMap;
use App\Models\PageSection;
use Illuminate\Support\Str;
use Intervention\Image\Facades\Image;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Storage;
use Livewire\WithFileUploads;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;


class Sections extends Component
{

    use WithFileUploads;
    public $section_key;      
    public $schema = [];      // form_schema
    public $content = [];     // final JSON
    
    public $pageSection;
    public $page;
    public $showForm = false;

    public $microPages = [];
    public $editId = null;
    public $editingPageId = null;
    public $pageSections;
    public $pages;
    public $sectionSource = 'mp';
    


    public function mount($page)
    {
        // Independent page only
        $this->page = Page::findOrFail($page);

        // Section master dropdown
        $this->sectionMasters = SectionMaster::where('status', 1)->get();

         $this->pages = page::where('status', 1)->get();

         
        // Load table data
        $this->loadPageSections();
    }

   
    public function loadPageSections()
    {
        $this->pageSections = PageSection::where('page_id', $this->page->id)
            ->orderBy('sort_order')
            ->get();
    }

     public function getSectionsProperty()
    {
        $keys = SectionMap::forSource($this->sectionSource);

        return SectionMaster::where('status', 1)
            ->whereIn('section_key', $keys)
            ->get();
    }

    public function loadSection()
    {
        if (! $this->section_key) {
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
            $this->content[$group][] = [];
        }

    public function removeRepeatableItem($group, $index)
        {
            unset($this->content[$group][$index]);
            $this->content[$group] = array_values($this->content[$group]);
        }

        // Manage Univarsal filds
    public function addContentFlow($group, $index, $field)
        {
            if (!isset($this->content[$group][$index][$field])) {
                $this->content[$group][$index][$field] = [];
            }

            $this->content[$group][$index][$field][] = [
                'type'  => '',
                'value' => []
            ];
        }


    public function removeContentFlow($group, $index, $field, $cfIndex)
        {
            if (isset($this->content[$group][$index][$field][$cfIndex])) {
                unset($this->content[$group][$index][$field][$cfIndex]);
                $this->content[$group][$index][$field] =
                    array_values($this->content[$group][$index][$field]);
            }
        }


    public function addNested($path)
        {
            data_set($this->content, $path, array_merge(
                data_get($this->content, $path, []),
                [[]]
            ));
        }

    public function removeNested($path, $index)
        {
            $data = data_get($this->content, $path, []);
            unset($data[$index]);
            data_set($this->content, $path, array_values($data));
        }


        // manage img Uploding
    // private function handleImagesRecursively(array &$data, $folder = 'micropages')
    //     {
    //         foreach ($data as $key => &$value) {

    //             // IMAGE FILE
    //             if ($value instanceof TemporaryUploadedFile) {
    //                 $value = $value->store($folder, 'public');
    //             }

    //             // NESTED ARRAY (group / repeatable)
    //             elseif (is_array($value)) {
    //                 $this->handleImagesRecursively($value, $folder);
    //             }
    //         }
    //     }

     private function handleImagesRecursively(array &$data, $folder = 'micropages')
        {
            $manager = new ImageManager(new Driver());

            foreach ($data as $key => &$value) {

                if ($value instanceof TemporaryUploadedFile) {

                    $extension = strtolower($value->getClientOriginalExtension());
                    $fileName  = Str::uuid() . '.' . $extension;
                    $path      = $folder . '/' . $fileName;

                    /*
                    |--------------------------------------------------------------------------
                    | EXCEL FILE
                    |--------------------------------------------------------------------------
                    */
                    if (in_array($extension, ['xlsx', 'xls', 'csv'])) {

                        $excelData = Excel::toArray([], $value);

                        $value = [
                            'file_name' => $value->getClientOriginalName(),
                            'rows'      => $excelData[0] ?? []
                        ];
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | PDF FILE
                    |--------------------------------------------------------------------------
                    */
                    elseif ($extension === 'pdf') {

                        $value = $value->store($folder, 'public');
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | IMAGE FILE
                    |--------------------------------------------------------------------------
                    */
                    elseif (in_array($extension, ['jpg', 'jpeg', 'png', 'webp'])) {

                        $image = $manager->read($value->getRealPath());

                        $image->resize(1200, null, function ($constraint) {
                            $constraint->aspectRatio();
                            $constraint->upsize();
                        });

                        Storage::disk('public')->put(
                            $path,
                            (string) $image->encodeByExtension($extension, 70)
                        );

                        $value = $path;
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | OTHER FILE TYPES
                    |--------------------------------------------------------------------------
                    */
                    else {
                        $value = $value->store($folder, 'public');
                    }

                } elseif (is_array($value)) {
                    $this->handleImagesRecursively($value, $folder);
                }
            }
        }

    public function save()
        {
            // STEP 2: tab menu
            if (isset($this->content['tabs'])) {
                foreach ($this->content['tabs'] as &$tab) {

                    if (($tab['type'] ?? '') === 'page') {
                        unset($tab['pdf'], $tab['items']);
                    }

                    if (($tab['type'] ?? '') === 'pdf') {
                        unset($tab['page_id'], $tab['items']);

                        if (isset($tab['pdf']) && is_object($tab['pdf'])) {
                            $tab['pdf'] = $tab['pdf']->store('micro-pages', 'public');
                        }
                    }

                   if (($tab['type'] ?? '') === 'dropdown') {
                        unset($tab['page_id'], $tab['pdf']);
                        $tab['items'] = array_values($tab['items'] ?? []);
                    }
                }
            }
            $this->handleImagesRecursively($this->content);
                $sortOrder = PageSection::where('page_id', $this->page->id)
                    ->max('sort_order') + 1;

                PageSection::create([
                    'page_id'         => $this->page->id,
                    'section_key'     => $this->section_key,
                    'section_content' => $this->content,
                    'sort_order'      => $sortOrder,
                    'status'          => 1,
                ]);

                $this->resetForm();
                $this->showForm = false;
                $this->loadPageSections();
                $data = $this->content;


                session()->flash('success', 'Section added successfully');
        }

        // tab menu
    public function addTab()
        {
            $this->content['tabs'][] = [
                'title' => '',
                'type' => ''
            ];
        }

    public function addDropdownItem($index)
        {
            $this->content['tabs'][$index]['items'][] = [
                'title' => '',
                'page_id' => ''
            ];
        }

    /**
     * Edit section (open drawer with data)
     */
    public function edit($id)
    {
        $section = PageSection::findOrFail($id);

        $this->editId = $section->ps_id;   // VERY IMPORTANT
        $this->section_key = $section->section_key;
        $this->content = $section->section_content;
        $this->showForm = true;

        // Load schema again
        $sectionMaster = SectionMaster::where('section_key', $section->section_key)->first();

        if ($sectionMaster) {
            $this->schema = is_array($sectionMaster->form_schema)
                ? $sectionMaster->form_schema
                : json_decode($sectionMaster->form_schema, true);
        }

        // CKEditor re-init
        $this->dispatch('init-ckeditors');
    }

    public function delete($id)
    {
        PageSection::where('ps_id', $id)->delete();

        $this->loadPageSections(); // reload table

        session()->flash('success', 'Section deleted successfully');
    }

        /**
         * Update existing section
         */
    public function update()
    {
        PageSection::where('ps_id', $this->editId)->update([
            'section_key'     => $this->section_key,
            'section_content' => $this->content,
        ]);

        $this->resetForm();
        $this->showForm = false;
        $this->loadPageSections();

        session()->flash('success', 'Section updated successfully');
    }




    /** 
     * Delete section
     */
    // public function delete($id)
    // {
    //     PageSection::where('ps_id', $id)->delete();
    //     $this->loadPageSections();
    // }

    /**
     * Reset form fields
     */
    public function resetForm()
    {
        $this->reset(['section_key', 'content', 'editId']);
    }

    //  public function openForm()
    //     {
    //         $this->resetForm();
    //         $this->showForm = true;
    //     }

    public function openForm()
    {
        $this->showForm = true;

        // 🔥 Browser ko bolo CKEditor init karo
        $this->dispatch('init-ckeditors');
 
    }


        public function closeForm()
        {
            $this->showForm = false;
        }
        
    public function render()
    {
       return view('livewire.micro-pages.sections'
            )->layout('components.layouts.app');
    }
}