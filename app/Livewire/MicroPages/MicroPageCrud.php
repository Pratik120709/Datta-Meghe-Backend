<?php

namespace App\Livewire\MicroPages;

use Livewire\Component;
use App\Models\MicroPage;
use App\Models\PageSection;

use Illuminate\Support\Str;
use Livewire\WithFileUploads;
use App\Models\SectionMaster; 

class MicroPageCrud extends Component
    {
        public $page_section_id;

        public $section_key;      
        public $schema = [];      // form_schema
        public $content = [];     // final JSON

        public $title;
        public $slug;
        public $cta_key;
        public $pageSection;

        public $microPages = [];
        public $editId = null;
        public $ctaButtons = [];
        public $editingPageId = null;
      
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
            $this->pageSection = PageSection::findOrFail($pageSectionId);

            $content = $this->pageSection->section_content;
            if (!empty($content['cta'])) {
                $this->ctaButtons = $this->extractCtaButtons($content['cta']);
            }

            if (count($this->ctaButtons) === 1) {
                $this->cta_key = $this->ctaButtons[0]['cta_key']; // null allowed
            }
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
            $this->content[$group][] = [];
        }

        public function removeRepeatableItem($group, $index)
        {
            unset($this->content[$group][$index]);
            $this->content[$group] = array_values($this->content[$group]);
        }


        public function save()
        {
            if (isset($this->content['main']['img']) && is_object($this->content['main']['img'])) {
                $path = $this->content['main']['img']->store('sections', 'public');
                $this->content['main']['img'] = $path;
            }

           MicroPage::updateOrCreate(
                    // ✅ WHERE CONDITION
                    ['mp_id' => $this->editingPageId],

                    // ✅ DATA
                    [
                        'page_section_id' => $this->page_section_id,
                        'cta_key'         => $this->cta_key,   // single / multi button handle
                        'title'           => $this->title,
                        // 'slug'            => Str::slug($this->title),
                        'slug' => $this->slug
                        ? Str::slug($this->slug)
                        : Str::slug($this->title),
                        'content'         => $this->content,   // already array
                        'status'          => 1
                    ]
                );
                    // reset only AFTER save
                $this->reset(['cta_key', 'title', 'content', 'editingPageId']);

                session()->flash('success', 'Micro Page Saved Successfully');
                $this->loadMicroPages();
        }

       public function updatedContent($value, $key)
        {
            if (!str_contains($key, 'excel_file')) {
                return;
            }

            // content.content_blocks.0.excel_file
            [, $group, $index, ] = explode('.', $key);

            $file = $this->content[$group][$index]['excel_file'] ?? null;

            if (!$file instanceof TemporaryUploadedFile) {
                return;
            }

            $excel = Excel::toArray([], $file);
            $rows = [];

            foreach ($excel[0] as $i => $row) {
                if ($i === 0) continue;

                $rows[] = [
                    'sn' => $row[0] ?? '',
                    'name' => $row[1] ?? '',
                    'designation' => $row[2] ?? '',
                    'post_held' => $row[3] ?? '',
                ];
            }

            $this->content[$group][$index]['table'] = [
                'columns' => ['sn', 'name', 'designation', 'post_held'],
                'rows' => $rows,
            ];

            // REMOVE excel file
            unset($this->content[$group][$index]['excel_file']);
        }




        // excel upload
        // public function excelToReactTable($filePath)
        // {
        //     $collection = Excel::toCollection(null, storage_path('app/' . $filePath))[0];

        //     if ($collection->isEmpty()) {
        //         return null;
        //     }

        //     // First row = table header
        //     $columns = $collection->first()->values()->toArray();

        //     // Remaining rows = table data
        //     $rows = $collection->skip(1)->map(function ($row) {
        //         return array_values($row->toArray());
        //     })->values()->toArray();

        //     return [
        //         'type' => 'table',
        //         'columns' => $columns,
        //         'rows' => $rows
        //     ];
        // }

        // multi button and single button manage 
        private function extractCtaButtons($cta)
        {
            $buttons = [];

            // CASE 1: Multi CTA (array)
            if (is_array($cta) && isset($cta[0])) {
                foreach ($cta as $item) {
                    if (
                        isset($item['has_micro_page']) &&
                        $item['has_micro_page'] === true &&
                        isset($item['cta_key'])
                    ) {
                        $buttons[] = $item;
                    }
                }
            }

            // CASE 2: Single CTA (object)
            if (is_array($cta) && isset($cta['has_micro_page']) && $cta['has_micro_page'] === true) {
                $buttons[] = [
                    'label'   => $cta['cta_label'] ?? 'View More',
                    'cta_key' => null, 
                ];
            }

            return $buttons;
        }

        public function editPage($id)
        {
            $page = MicroPage::where('mp_id', $id)->firstOrFail();

            // 🔥 MOST IMPORTANT (EDIT MODE ON)
            $this->editingPageId   = $page->mp_id;

            // form fields fill
            $this->page_section_id = $page->page_section_id;
            $this->cta_key         = $page->cta_key;
            $this->title           = $page->title;

            // schema reload (very important)
            $this->loadSection();

            // content (NO json_decode)
            $this->content = $page->content ?? [];

            // optional: UX helper
            // $this->dispatch('scrollToTop');
        }

        public function deletePage($id)
        {
            MicroPage::where('mp_id', $id)->delete();
            $this->loadMicroPages();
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


    