<?php

namespace App\Livewire\Pages;

use App\Models\Page;
use Livewire\Component;
use App\Models\PageSection;
use Livewire\Attributes\On;
use App\Models\SectionMaster;
use Livewire\WithFileUploads;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class PageSectionsCrud extends Component
{
    use WithFileUploads;
    public $page;
    public $page_id;
    public $page_name;
    public $section_key;
    public $schema = [];
    public $content = [];
    public $sectionsList = [];
    public $editingSectionId = null;
    public $showForm = false;


    public function mount($page)
    {
        $this->page = Page::findOrFail($page);
        $this->page_id = $this->page->id;
        $this->page_name = $this->page->page_title;
    }

    public function getSectionsProperty()
    {
        return SectionMaster::where('status',1)->get();
    }

    public function loadSection()
    {
        if (!$this->section_key) {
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
            if (!isset($this->content[$group])) {
                $this->content[$group] = [];
            }

            $this->content[$group][] = [];
    }

    public function addPopupPdf($cardIndex)
    {
        $this->content['cards'][$cardIndex]['popup_pdfs'][] = [
            'label' => '',
            'pdf' => null
        ];
    }

    public function removePopupPdf($cardIndex, $pdfIndex)
    {
        unset($this->content['cards'][$cardIndex]['popup_pdfs'][$pdfIndex]);
        $this->content['cards'][$cardIndex]['popup_pdfs'] =
            array_values($this->content['cards'][$cardIndex]['popup_pdfs']);
    }

    // CREATE A UNIVERSAL IMAGE HANDLER
    private function handleImagesRecursively(array &$data, $folder = 'sections')
    {
        foreach ($data as $key => &$value) {

            // CASE 1: Direct image
            if ($value instanceof TemporaryUploadedFile) {

                $value = $value->store($folder, 'public');
            }

            // CASE 2: Nested array (repeatable / group)
            elseif (is_array($value)) {

                $this->handleImagesRecursively($value, $folder);
            }
        }
    }



    public function saveSection()
    {

            // if (!empty($this->content['slides'])) {
            //     foreach ($this->content['slides'] as $slideIndex => $slide) {
            //         if (!empty($slide['img'])) {
            //             foreach ($slide['img'] as $imgIndex => $imgFile) {
            //                 if (is_object($imgFile)) { // Livewire upload object
            //                     $path = $imgFile->store('sections', 'public');
            //                     $this->content['slides'][$slideIndex]['img'][$imgIndex] = $path;
            //                 }
            //             }
            //         }
            //     }
            // }

            // if (!empty($this->content['gallery'])) {
            //     foreach ($this->content['gallery'] as $galleryIndex => $gallery) {

            //         if (!empty($gallery['image'])) {
            //             foreach ($gallery['image'] as $imgIndex => $imgFile) {

            //                 if ($imgFile instanceof \Livewire\Features\SupportFileUploads\TemporaryUploadedFile) {

            //                     $path = $imgFile->store('sections/gallery', 'public');

            //                     // replace object with stored path
            //                     $this->content['gallery'][$galleryIndex]['image'][$imgIndex] = $path;
            //                 } else {
            //                     // remove empty array values
            //                     unset($this->content['gallery'][$galleryIndex]['image'][$imgIndex]);
            //                 }
            //             }

            //             // reindex image array
            //             $this->content['gallery'][$galleryIndex]['image'] = array_values(
            //                 $this->content['gallery'][$galleryIndex]['image']
            //             );
            //         }
            //     }
            // }

            // foreach ($this->content['slides'] as $index => $slide) {

 

            // if (isset($this->content['slides'])) {

            //     foreach ($this->content['slides'] as $index => $slide) {

            //         // CASE 1: New image uploaded
            //         if (
            //             isset($slide['img']) &&
            //             $slide['img'] instanceof TemporaryUploadedFile
            //         ) {

            //             $path = $slide['img']->store(
            //                 'home/slides',
            //                 'public'
            //             );

            //             $this->content['slides'][$index]['img'] = $path;
            //         }

            //         // CASE 2: Image already exists (DO NOTHING)
            //         elseif (
            //             isset($slide['img']) &&
            //             is_string($slide['img'])
            //         ) {
            //             // keep existing image
            //             continue;
            //         }

            //         // CASE 3: No image ever uploaded (first time only)
            //         else {
            //             $this->content['slides'][$index]['img'] = null;
            //         }
            //     }
            // }


            foreach ($this->content as $key => $value) {

            // REPEATER (slides)
            if ($key === 'slides' && is_array($value)) {

                foreach ($value as $index => $slide) {
                    if (
                        isset($slide['img']) &&
                        $slide['img'] instanceof TemporaryUploadedFile
                    ) {
                        $this->content['slides'][$index]['img'] =
                            $slide['img']->store('home/slides', 'public');
                    }
                }
            }

            // NORMAL IMAGE FIELD
            if ($value instanceof TemporaryUploadedFile) {
                $this->content[$key] =
                    $value->store('sections/images', 'public');
            }
        }

            if ($this->editingSectionId) {
                //  update
                $this->handleImagesRecursively($this->content);
                PageSection::where('ps_id', $this->editingSectionId)->update([
                    'section_content' => $this->content,
                ]);

                session()->flash('success', 'Section updated successfully');
            } else {
                // create
                $this->handleImagesRecursively($this->content);
                PageSection::create([
                    'page_id' => $this->page_id,
                    'section_key' => $this->section_key,
                    'section_content' => $this->content,
                    'sort_order' => 1,
                    'status' => 1,
                ]);

                session()->flash('success', 'Section added successfully');
            }

            // Reset form after save
            $this->resetForm();

            // Refresh list (event based)
            $this->dispatch('refreshSectionsList');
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


        #[On('editSectionRequested')]
        public function loadSectionForEdit($sectionId)
        {
            $section = PageSection::findOrFail($sectionId);

            $this->editingSectionId = $section->ps_id;
            $this->section_key = $section->section_key;
            $this->content = $section->section_content;

            $schemaModel = SectionMaster::where('section_key', $section->section_key)->first();

            if ($schemaModel) {

                $this->schema = is_array($schemaModel->form_schema)
                    ? $schemaModel->form_schema
                    : json_decode($schemaModel->form_schema, true);
            } else {
                $this->schema = [];
            }
             $this->showForm = true;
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