<?php

namespace App\Livewire\MicroPages;

use App\Models\Page;
use Livewire\Component;
use App\Models\MicroPage;

use App\Models\PageSection;
use Illuminate\Support\Str;
use Livewire\WithFileUploads;
use App\Models\SectionMaster;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class MicroPageCrud extends Component
    {
        public $page_section_id;
        public $page_slug;
        public $section_key;
        public $schema = [];      // form_schema
        public $content = [];     // final JSON

        public $title;
        public $slug;
        public $cta_key;
        public $pageSection;
        public $pages;
        public $showForm = false;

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
            // tab menu
            $this->pages = Page::where('status', 1)->get();

            // Load PageSection with Page relation
            $this->pageSection = PageSection::with('page')
                ->findOrFail($pageSectionId);

            // Basic identifiers
            $this->page_section_id = $this->pageSection->ps_id;
            $this->page_slug       = $this->pageSection->page->slug;

            // Handle CTA buttons from section content
            $content = $this->pageSection->section_content ?? [];

            if (!empty($content['cta'])) {
                $this->ctaButtons = $this->extractCtaButtons($content['cta']);
            }

            // If only one CTA exists, auto-select it
            if (!empty($this->ctaButtons) && count($this->ctaButtons) === 1) {
                $this->cta_key = $this->ctaButtons[0]['cta_key']; // null allowed
            }

            // Load existing micro pages
            $this->loadMicroPages();
        }

        public function loadSection()
        {
            if (!$this->section_key) {
                $this->schema = [];
                return;
            }

            $schemaModel = SectionMaster::where('section_key', $this->section_key)
                ->where('view_file', 'like', 'micro-pages.%')
                ->first();

            if (!$schemaModel) {
                $this->schema = [];
                return;
            }

            $this->schema = is_array($schemaModel->form_schema)
                ? $schemaModel->form_schema
                : json_decode($schemaModel->form_schema, true);

            $this->showForm = true;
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
// {
//     $manager = new ImageManager(new Driver());

//     foreach ($data as $key => &$value) {

//         if ($value instanceof TemporaryUploadedFile) {

//             // 🔹 EXCEL FILE
//             if ($key === 'excel-file') {

//                 $excelData = Excel::toArray([], $value);

//                 $value = [
//                     'file_name' => $value->getClientOriginalName(),
//                     'rows'      => $excelData[0] ?? []
//                 ];

//             } else {

//                 // 🔹 IMAGE COMPRESS
//                 $extension = $value->getClientOriginalExtension();
//                 $fileName  = Str::uuid() . '.' . $extension;
//                 $path      = $folder . '/' . $fileName;

//                 $image = $manager->read($value->getRealPath());

//                 // resize (optional)
//                 $image->resize(1200, null, function ($constraint) {
//                     $constraint->aspectRatio();
//                     $constraint->upsize();
//                 });

//                 // compress & save
//                 Storage::disk('public')->put(
//                     $path,
//                     (string) $image->encodeByExtension($extension, 70)
//                 );

//                 $value = $path;
//             }

//         } elseif (is_array($value)) {
//             $this->handleImagesRecursively($value, $folder);
//         }
//     }
// }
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
            MicroPage::updateOrCreate(
                    ['mp_id' => $this->editingPageId],
                    [
                        'page_section_id' => $this->page_section_id,
                        'page_slug'       => $this->page_slug,
                        'cta_key'         => $this->cta_key,
                        'title'           => $this->title,
                        'slug'            => $this->slug,
                            //  Str::slug($this->slug),
                            // : Str::slug($this->title),
                        'content'         => $this->content,
                        'status'          => 1
                    ]
                );

                    // reset only AFTER save
                $this->reset(['cta_key', 'title', 'slug', 'content', 'editingPageId']);

                session()->flash('success', 'Micro Page Saved Successfully');
                $this->loadMicroPages();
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

            $this->editingPageId = $page->mp_id;

            $this->page_section_id = $page->page_section_id;
            $this->cta_key = $page->cta_key;
            $this->title = $page->title;
            $this->slug  = $page->slug;

            // 🔥 MOST IMPORTANT FIX
            $pageSection = PageSection::find($page->page_section_id);
            $this->section_key = $pageSection?->section_key;

            // load schema AFTER section_key
            $this->loadSection();

            // decode content properly
            $this->content = is_array($page->content)
                ? $page->content
                : json_decode($page->content, true);

            $this->showForm = true;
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

        public function openForm()
        {
            $this->resetForm();
            $this->showForm = true;
        }

        public function closeForm()
        {
            $this->showForm = false;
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