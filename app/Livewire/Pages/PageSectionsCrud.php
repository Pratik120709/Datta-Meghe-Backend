<?php

namespace App\Livewire\Pages;

use App\Models\Page;
use App\Models\PageSection;
use App\Models\SectionMaster;
use App\Support\SectionMap;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

class PageSectionsCrud extends Component
{
    use WithFileUploads;

    public $sectionSource = 'page';

    public $page;

    public $page_id;

    public $page_name;

    public $section_key;

    public $schema = [];

    public $content = [];

    public $sectionsList = [];

    public $editingSectionId = null;

    public $showForm = false;

    public $header_image;          // new upload

    public $existing_header_image; // db image path

    public $imageInputKey = 0; 


    public function mount($page)
    {
        $this->page = Page::findOrFail($page);

        $this->page_id = $this->page->id;
        $this->page_name = $this->page->page_title;
        $this->page_type = $this->page->page_type;
    }

    // tab waise section showing
    public function getSectionsProperty()
    {
        $keys = SectionMap::forSource($this->sectionSource);

        return SectionMaster::where('status', 1)
            ->whereIn('section_key', $keys)
            ->get();
    }

    // JSON filds load function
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

    
    // repeat box nad filds function
    public function addRepeatableItem($group)
    {
        $items = data_get($this->content, $group);

        if (!is_array($items)) {
            data_set($this->content, $group, [[]]);
            return;
        }

        $items[] = [];
        data_set($this->content, $group, $items);
    }

    public function removeRepeatableItem($group, $index)
    {
        $items = data_get($this->content, $group);

        if (!is_array($items)) {
            return;
        }

        unset($items[$index]);
        data_set($this->content, $group, array_values($items));
    }

    // pdf handal institute annousment and MD
    public function addPopupPdf($cardIndex)
    {
        $this->content['cards'][$cardIndex]['popup_pdfs'][] = [
            'label' => '',
            'pdf' => null,
        ];
    }

    public function removePopupPdf($cardIndex, $pdfIndex)
    {
        unset($this->content['cards'][$cardIndex]['popup_pdfs'][$pdfIndex]);
        $this->content['cards'][$cardIndex]['popup_pdfs'] =
            array_values($this->content['cards'][$cardIndex]['popup_pdfs']);
    }

    // CREATE A UNIVERSAL IMAGE HANDLER
    private function wpFileName(TemporaryUploadedFile $file)
    {
        return Str::slug(
            pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)
        ) . '.' . $file->getClientOriginalExtension();
    }
    private function wpFolder(string $baseFolder): string
    {
        return $baseFolder . '/' . date('Y') . '/' . date('m');
    }

    // private function handleImagesRecursively(&$data, string $baseFolder)
    // {
    //     if (!is_array($data)) {
    //         return;
    //     }

    //     foreach ($data as $key => &$value) {

    //         if ($value instanceof TemporaryUploadedFile) {

    //             if (
    //                 isset($this->oldContent[$key]) &&
    //                 is_string($this->oldContent[$key]) &&
    //                 Storage::disk('public')->exists($this->oldContent[$key])
    //             ) {
    //                 Storage::disk('public')->delete($this->oldContent[$key]);
    //             }

    //             $uploadFolder = $this->wpFolder($baseFolder);
    //             $fileName     = $this->wpFileName($value);

    //             $value = $value->storeAs($uploadFolder, $fileName, 'public');
    //         }

    //         elseif (is_array($value)) {
    //             $old = $this->oldContent[$key] ?? [];
    //             $this->handleImagesRecursivelyNested(
    //                 $value,
    //                 $old,
    //                 $baseFolder.'/'.$key
    //             );
    //         }
    //     }
    // }

    

    private function handleImagesRecursively(&$data, $sectionKey, $path = '')
    {
        foreach ($data as $key => &$value) {

            // 🔹 If uploaded file
            if ($value instanceof TemporaryUploadedFile) {

                // Unique folder per depth
                $folder = $sectionKey;

                if (!empty($path)) {
                    $folder .= '/' . $path;
                }

                $folder .= '/' . date('Y') . '/' . date('m');

                $folder = trim($folder, '/');

                // Store with unique filename
                $storedPath = $value->store($folder, 'public');

                $value = $storedPath;
            }

            // 🔹 If nested array → go deeper
            elseif (is_array($value)) {

                $newPath = $path ? $path . '/' . $key : $key;

                $this->handleImagesRecursively($value, $sectionKey, $newPath);
            }
        }
    }


    private function handleImagesRecursivelyNested(&$new, $old, string $folder)
    {
        if (!is_array($new)) {
            return;
        }

        foreach ($new as $index => &$item) {

            if (!is_array($item)) {
                continue;
            }

            foreach ($item as $field => &$value) {

                if ($value instanceof TemporaryUploadedFile) {

                    if (
                        isset($old[$index][$field]) &&
                        is_string($old[$index][$field]) &&
                        Storage::disk('public')->exists($old[$index][$field])
                    ) {
                        Storage::disk('public')->delete($old[$index][$field]);
                    }

                    $uploadFolder = $this->wpFolder($folder);
                    $fileName     = $this->wpFileName($value);

                    $value = $value->storeAs($uploadFolder, $fileName, 'public');
                }

                elseif (is_array($value)) {
                    $this->handleImagesRecursivelyNested(
                        $value,
                        $old[$index][$field] ?? [],
                        $folder.'/'.$field
                    );
                }
            }
        }
    }


    // Nested Item function
    public function addNestedItem($group, $index, $field)
    {
        $this->content[$group][$index][$field][] = [];
    }

    public function removeNestedItem($group, $index, $field, $nIndex)
    {
        unset($this->content[$group][$index][$field][$nIndex]);
        $this->content[$group][$index][$field] = array_values(
            $this->content[$group][$index][$field]
        );
    }

    

    public function saveSection()
    {
        if ($this->editingSectionId) {

            // LOAD OLD CONTENT FIRST
            $oldSection = PageSection::findOrFail($this->editingSectionId);
            $this->oldContent = $oldSection->section_content ?? [];

            $this->handleImagesRecursively($this->content, $this->section_key);

            PageSection::where('ps_id', $this->editingSectionId)->update([
                'section_content' => $this->content,
            ]);

            session()->flash('success', 'Section updated successfully');

        } else {

            $this->oldContent = [];

            $this->handleImagesRecursively($this->content, $this->section_key);

            PageSection::create([
                'page_id' => $this->page_id,
                'section_key' => $this->section_key,
                'section_content' => $this->content,
                'sort_order' => PageSection::where('page_id', $this->page_id)->max('sort_order') + 1,
                'status' => 1,
            ]);

            session()->flash('success', 'Section added successfully');
        }

        $this->resetForm();
        $this->dispatch('refreshSectionsList');
    }
    
    public function removeImage($group, $field)
    {
        if (!isset($this->content[$group][$field])) {
            return;
        }

        $img = $this->content[$group][$field];

        if (is_array($img)) {
            $img = $img[0] ?? null;
        }

        // delete old file
        if (is_string($img) && Storage::disk('public')->exists($img)) {
            Storage::disk('public')->delete($img);
        }

        // clear value
        $this->content[$group][$field] = null;

        // 🔥 FORCE FILE INPUT RESET
        $this->imageInputKey++;
    }

    // right side form open function
    public function resetForm()
    {
        $this->section_key = null;
        $this->schema = [];
        $this->content = [];
        $this->editingSectionId = null;
    }

    public function openForm()
    {
        $this->resetForm();
        $this->showForm = true;

        $this->dispatch('reinit-tinymce');
    }

    public function closeForm()
    {
        $this->showForm = false;
    }


    // home page Programs section select programs page id function
    // Dynamic select options
    public function getSelectOptions($source)
    {
        if ($source === 'programs') {

            return Page::where('page_type', 'programs')
                ->where('status', 1)
                ->pluck('page_title', 'slug')
                ->toArray();
        }
        if ($source === 'subpages') {

            return Page::where('page_type', 'subpage')
                ->where('status', 1)
                ->pluck('page_title', 'slug')
                ->toArray();
        }

        if ($source === 'independent_pages') {

            return Page::where('page_type', 'independent_page')
                ->where('status', 1)
                ->pluck('page_title', 'slug')
                ->toArray();
        }

        if ($source === 'all_pages') {

            return Page::whereIn('page_type', ['subpage', 'independent_page'])
                ->where('status', 1)
                ->pluck('page_title', 'slug')
                ->toArray();
        }

        return [];
    }

    // edit content 
    #[On('editSectionRequested')]
    public function loadSectionForEdit($sectionId)
    {
        $section = PageSection::findOrFail($sectionId);

        $this->editingSectionId = $section->ps_id;
        $this->section_key = $section->section_key;
        $this->content = $section->section_content;

        $schemaModel = SectionMaster::where('section_key', $section->section_key)->first();

        $this->schema = $schemaModel
            ? (is_array($schemaModel->form_schema)
                ? $schemaModel->form_schema
                : json_decode($schemaModel->form_schema, true))
            : [];

        $this->showForm = true;

        // 🔥 VERY IMPORTANT 
        $this->dispatch('reinit-tinymce');
    }

    

    

    public function render()
    {
        return view('livewire.pages.page-sections-crud')->layout('components.layouts.app');
    }
}