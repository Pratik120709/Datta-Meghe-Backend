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
        if (! isset($this->content[$group])) {
            $this->content[$group] = [];
        }

        $this->content[$group][] = [];
    }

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

    private function handleImagesRecursively(&$data, string $baseFolder)
    {
        if (!is_array($data)) {
            return;
        }

        foreach ($data as $key => &$value) {

            if ($value instanceof TemporaryUploadedFile) {

                if (
                    isset($this->oldContent[$key]) &&
                    is_string($this->oldContent[$key]) &&
                    Storage::disk('public')->exists($this->oldContent[$key])
                ) {
                    Storage::disk('public')->delete($this->oldContent[$key]);
                }

                $uploadFolder = $this->wpFolder($baseFolder);
                $fileName     = $this->wpFileName($value);

                $value = $value->storeAs($uploadFolder, $fileName, 'public');
            }

            elseif (is_array($value)) {
                $old = $this->oldContent[$key] ?? [];
                $this->handleImagesRecursivelyNested(
                    $value,
                    $old,
                    $baseFolder.'/'.$key
                );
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

    // public function saveSection()
    // {
    //     foreach ($this->content as $key => $value) {

    //         // REPEATER (slides)
    //         if ($key === 'slides' && is_array($value)) {

    //             foreach ($value as $index => $slide) {
    //                 if (
    //                     isset($slide['img']) &&
    //                     $slide['img'] instanceof TemporaryUploadedFile
    //                 ) {
    //                     $this->content['slides'][$index]['img'] =
    //                         $slide['img']->store('home/slides', 'public');
    //                 }
    //             }
    //         }

    //         // NORMAL IMAGE FIELD
    //         if ($value instanceof TemporaryUploadedFile) {
    //             $this->content[$key] =
    //                 $value->store('sections/images', 'public');
    //         }
    //     }

    //     if ($this->editingSectionId) {
    //         //  update
    //         $this->oldContent = $this->content;
    //         // $this->handleImagesRecursively($this->content);
    //         $this->handleImagesRecursively($this->content, $this->section_key);
    //         PageSection::where('ps_id', $this->editingSectionId)->update([
    //             'section_content' => $this->content,
    //         ]);

    //         session()->flash('success', 'Section updated successfully');
    //     } else {
    //         // create
    //         $maxOrder = PageSection::where('page_id', $this->page_id)->max('sort_order');
    //         $sortOrder = $maxOrder ? $maxOrder + 1 : 1;
    //         $folder = $this->section_key;

    //         $this->handleImagesRecursively($this->content, $folder);
    //         PageSection::create([
    //             'page_id' => $this->page_id,
    //             'section_key' => $this->section_key,
    //             'section_content' => $this->content,
    //             'sort_order' => $sortOrder,
    //             'status' => 1,
    //         ]);

    //         session()->flash('success', 'Section added successfully');
    //     }

    //     // Reset form after save
    //     $this->resetForm();

    //     // Refresh list (event based)
    //     $this->dispatch('refreshSectionsList');
    // }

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

    // #[On('refreshSectionsList')]
    // public function reload()
    // {
    //     $this->loadPageSections();
    // }

    public function getSelectOptions($source)
    {
        if ($source === 'subpages') {
            return Page::where('page_type', 'subpages')
                ->where('status', 1)
                ->pluck('page_title', 'slug')
                ->toArray();
        }

        return [];
    }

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

    public function removeRepeatableItem($group, $index)
    {
        if (isset($this->content[$group][$index])) {
            unset($this->content[$group][$index]);

            // Re-index array
            $this->content[$group] = array_values($this->content[$group]);
        }
    }

    

    public function render()
    {
        return view('livewire.pages.page-sections-crud')->layout('components.layouts.app');
    }
}