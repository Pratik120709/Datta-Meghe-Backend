<?php

namespace App\Livewire\MicroPages;

use Livewire\Component;
use App\Models\MicroPage;
use Illuminate\Support\Str;

use Livewire\WithFileUploads;
use App\Models\SectionMaster; 

class MicroPageCrud extends Component
    {
        public $page_section_id;

        public $section_key;      // dropdown value
        public $schema = [];      // form_schema
        public $content = [];     // final JSON

        public $title;
        public $slug;
        public $cta_key;

        public $microPages = [];
        public $editId = null;
        use WithFileUploads;

        public function loadMicroPages()
        {
            $this->microPages = MicroPage::where('page_section_id', $this->page_section_id)
                ->latest()
                ->get();
        }

        public function mount($pageSectionId)
        {
            $this->page_section_id = $pageSectionId;
            $this->loadMicroPages();
        }


        public function loadSection()
        {
            $section = SectionMaster::where('section_key', $this->section_key)
                ->where('view_file', 'like', 'micro-pages.%')
                ->first();

            if ($section) {
                $this->schema = json_decode($section->form_schema, true);
                $this->content = []; // reset when section changes
            }
        }
        public function addRepeatableItem($group)
        {
            if (!isset($this->content[$group])) {
                $this->content[$group] = [];
            }

            $this->content[$group][] = [];
        }

        // public function save()
        // {
        //     MicroPage::create([
        //         'page_section_id' => $this->page_section_id,
        //         'micro_title'     => $this->title,
        //         'slug'            => Str::slug($this->title),
        //         'content'         => $this->content,   // 👈 FULL JSON
        //         'status'          => 1,
        //     ]);

        //     session()->flash('success', 'Micro Page Created');
        // }

        public function save()
        {
            if (isset($this->content['main']['img']) && is_object($this->content['main']['img'])) {
                $path = $this->content['main']['img']->store('sections', 'public');
                $this->content['main']['img'] = $path;
            }

            //  SAVE / UPDATE MICRO PAGE
            MicroPage::updateOrCreate(
                ['mp_id' => $this->editId],
                [
                    'page_section_id' => $this->page_section_id,
                    'cta_key'           => $this->cta_key,
                    'title'           => $this->title,
                    'slug'            => Str::slug($this->title),
                    'content'         => $this->content,
                    'status'          => 1,
                ]
            );

            $this->loadMicroPages();
            $this->resetForm();

            session()->flash('success', 'Micro Page Saved Successfully');
        }


        public function edit($id)
        {
            $page = MicroPage::findOrFail($id); // mp_id auto use hoga

            $this->editId = $page->mp_id;
            $this->title = $page->title;
            $this->content = $page->content;

            // section reload (optional but good)
            $section = SectionMaster::where('view_file', 'like', 'micro-pages.%')->first();
            $this->schema = json_decode($section->form_schema, true);
        }



        public function resetForm()
        {
            $this->section_key = null;
            $this->schema = [];
            $this->content = [];
            $this->editId  = null;
        }

        public function render()
        {
            return view('livewire.micro-pages.micro-page-crud', [
                'microSections' => SectionMaster::where('view_file', 'like', 'micro-pages.%')
                    ->where('status', 1)
                    ->get(),
            ])->layout('components.layouts.app');
        }
    }


    