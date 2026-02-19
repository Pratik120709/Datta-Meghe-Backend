<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Str;

use App\Models\PageSection;
use App\Models\SectionMaster;

class IndependentMicroPage extends Component
{
    use WithFileUploads;

    public $parentSection;      // parent PageSection
    public $parent_section_id;  // ps_id of parent
    public $page_slug;

    public $section_key;
    public $schema = [];
    public $content = [];

    public $title;
    public $slug;
    public $cta_key;

    public $ctaButtons = [];
    public $pageSections = [];  // list of micro pages (PageSection)

    public $editingSectionId = null;

    /* -------------------- MOUNT -------------------- */
    public function mount($pageSection)
    {
        $this->parentSection = PageSection::with('page')
            ->where('page_id', $pageSection)
            ->firstOrFail();

        $this->parent_section_id = $this->parentSection->ps_id;
        $this->page_slug         = $this->parentSection->page->slug ?? '';

        $parentContent = $this->parentSection->section_content ?? [];

        if (!empty($parentContent['cta'])) {
            $this->ctaButtons = $this->extractCtaButtons($parentContent['cta']);
        }

        if (count($this->ctaButtons) === 1) {
            $this->cta_key = $this->ctaButtons[0]['cta_key'];
        }

        $this->loadPageSections();
    }

    /* -------------------- LIST MICRO PAGES -------------------- */
    public function loadPageSections()
    {
        $this->pageSections = PageSection::where('page_id', $this->parentSection->page_id)
            ->where('section_key', 'micro_page')
            ->where('page_id', $this->parent_section_id)
            ->orderBy('ps_id', 'desc')
            ->get();
    }

    /* -------------------- LOAD SCHEMA -------------------- */
    public function loadSection()
    {
        $section = SectionMaster::where('section_key', $this->section_key)
            ->where('view_file', 'like', 'micro-pages.%')
            ->first();

        if ($section) {
            $this->schema  = json_decode($section->form_schema, true);
            $this->content = [];
        }
    }

    /* -------------------- REPEATABLE -------------------- */
    public function addRepeatableItem($group)
    {
        $this->content[$group][] = [];
    }

    public function removeRepeatableItem($group, $index)
    {
        unset($this->content[$group][$index]);
        $this->content[$group] = array_values($this->content[$group]);
    }

    /* -------------------- SAVE (CREATE / UPDATE) -------------------- */
    public function save()
    {
        $this->validate([
            'title'       => 'required|string',
            'section_key' => 'required|string',
            'content'     => 'required|array',
        ]);

        PageSection::updateOrCreate(
            ['ps_id' => $this->editingSectionId],
            [
                'page_id'           => $this->parentSection->page_id,
                'parent_section_id' => $this->parent_section_id,
                'section_key'       => 'micro_page',
                'sort_order'        => 1,
                'status'            => 1,

                // 👇 JSON content
                'section_content'   => [
                    'cta_key'     => $this->cta_key,
                    'title'       => $this->title,
                    'slug'        => $this->slug
                        ? Str::slug($this->slug)
                        : Str::slug($this->title),
                    'schema_key'  => $this->section_key,
                    'data'        => $this->content,
                ],
            ]
        );

        $this->reset([
            'title',
            'slug',
            'content',
            'section_key',
            'schema',
            'editingSectionId'
        ]);

        session()->flash('success', 'Micro Page saved successfully');

        $this->loadPageSections();
    }

    /* -------------------- EDIT -------------------- */
    public function editPageSection($id)
    {
        $section = PageSection::where('ps_id', $id)->firstOrFail();

        $this->editingSectionId = $section->ps_id;

        $content = $section->section_content ?? [];

        $this->cta_key     = $content['cta_key'] ?? null;
        $this->title       = $content['title'] ?? null;
        $this->slug        = $content['slug'] ?? null;
        $this->section_key = $content['schema_key'] ?? null;

        $this->loadSection();

        $this->content = $content['data'] ?? [];
    }

    /* -------------------- DELETE -------------------- */
    public function deletePageSection($id)
    {
        PageSection::where('ps_id', $id)->delete();
        $this->loadPageSections();
    }

    /* -------------------- CTA HELPER -------------------- */
    private function extractCtaButtons($cta)
    {
        $buttons = [];

        if (is_array($cta) && isset($cta[0])) {
            foreach ($cta as $item) {
                if (!empty($item['has_micro_page'])) {
                    $buttons[] = $item;
                }
            }
        }

        if (isset($cta['has_micro_page']) && $cta['has_micro_page']) {
            $buttons[] = [
                'label'   => $cta['cta_label'] ?? 'View More',
                'cta_key' => null,
            ];
        }

        return $buttons;
    }

    /* -------------------- RENDER -------------------- */
    public function render()
    {
        return view('livewire.independent-micro-page', [
            'microSections' => SectionMaster::where('view_file', 'like', 'micro-pages.%')
                ->where('status', 1)
                ->get(),
        ]);
    }
}
