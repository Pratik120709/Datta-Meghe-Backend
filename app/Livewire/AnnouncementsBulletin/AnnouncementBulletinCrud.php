<?php

namespace App\Livewire\AnnouncementsBulletin;

use App\Models\AnnouncementCategory;
use App\Models\AnnouncementsBulletin;
use App\Models\page;
use Livewire\Component;
use Livewire\WithFileUploads;

class AnnouncementBulletinCrud extends Component
{
    use WithFileUploads;

    public $page_type;

    public $category;

    public $pdf;

    public $title;

    public $page_id;

    public $date;

    public $bulletin_id;

    public $isEdit = false;

    public $tempType = '';

    public $tempCategory = '';

    public $filterType = '';

    public $filterCategory = '';

    public $rows = [];

    public $pages = [];

    public $records;

    protected function rules()
    {
        return [
            'page_type' => 'required|in:announcements,bulletins',
            'category' => 'required|exists:announcement_categories,id',
            'rows.*.title' => 'required|string',
            'rows.*.date' => 'required|date',
            'rows.*.page_id' => 'nullable|exists:pages,id',

            // 🔥 PDF rule conditional
            'rows.*.pdf' => $this->isEdit
                                    ? 'nullable|file|mimes:pdf|max:5120'
                                    : 'required|file|mimes:pdf|max:5120',
        ];
    }

    public function mount()
    {
        $this->records = AnnouncementsBulletin::orderBy('date', 'desc')->get();
        $this->pages = Page::where('page_type', 'institute')->get();

        $this->rows = [
            [
                'title' => '',
                'pdf' => null,
                'date' => '',
                'page_id' => '',
            ],
        ];
    }

    public function addRow()
    {
        $this->rows[] = [
            'title' => '',
            'pdf' => null,
            'date' => '',
            'page_id' => '',
        ];
    }

    public function removeRow($index)
    {
        unset($this->rows[$index]);
        $this->rows = array_values($this->rows);
    }

    // public function save()
    // {
    //     $this->validate();

    //     $pdfPath = null;
    //     if ($this->pdf) {
    //         $pdfPath = $this->pdf->store('announcements', 'public');
    //     }

    //     AnnouncementsBulletin::create([
    //         'page_type' => $this->page_type,
    //         'category'  => $this->category,
    //         'title'     => $this->title,
    //         'page_id'   => $this->page_id,
    //         'date'      => $this->date,
    //         'pdf'       => $pdfPath,
    //     ]);

    //     $this->resetForm();
    //     session()->flash('success', 'Record added successfully');
    // }

    public function save()
    {
        $this->validate();

        foreach ($this->rows as $row) {

            $pdfPath = null;
            if (! empty($row['pdf'])) {
                $pdfPath = $row['pdf']->store('announcements', 'public');
            }

            AnnouncementsBulletin::create([
                'page_type' => $this->page_type,
                'category_id' => $this->category,
                'title' => $row['title'],
                'pdf' => $pdfPath,
                'date' => $row['date'],
                'page_id' => ! empty($row['page_id']) ? $row['page_id'] : null,

            ]);
        }

        session()->flash('success', 'Records saved successfully');

        $this->reset();
        $this->mount();
        $this->showForm = false;
    }

    public function edit($id)
    {
        $data = AnnouncementsBulletin::findOrFail($id);

        $this->bulletin_id = $id;
        $this->page_type = $data->page_type;
        // $this->category = $data->category;
        $this->category = $data->category_id;

        $this->rows = [[
            'title' => $data->title,
            'pdf' => null,
            'existing_pdf' => $data->pdf,   //  add this
            'date' => optional($data->date)->format('Y-m-d'),
            'page_id' => $data->page_id,
        ]];

        $this->isEdit = true;
        $this->showForm = true;
    }

    public function update()
    {
        $this->validate();

        $data = AnnouncementsBulletin::findOrFail($this->bulletin_id);
        $row = $this->rows[0];

        // PDF handle
        $pdfPath = $data->pdf;
        if (! empty($row['pdf'])) {
            $pdfPath = $row['pdf']->store('announcements', 'public');
        }

        $data->update([
            'page_type' => $this->page_type,
            'category_id' => $this->category,
            'title' => $row['title'],
            'date' => $row['date'],

            // 🔥 THIS LINE SOLVES YOUR ERROR
            'page_id' => ($row['page_id'] === '' || $row['page_id'] === null)
                            ? null
                            : (int) $row['page_id'],

            'pdf' => $pdfPath,
        ]);

        session()->flash('success', 'Updated successfully');

        $this->reset();
        $this->mount();
        $this->showForm = false;
    }

    public function delete($id)
    {
        AnnouncementsBulletin::findOrFail($id)->delete();
        session()->flash('success', 'Record deleted');
    }

    public function resetForm()
    {
        $this->reset(['page_type', 'pdf', 'title', 'page_id', 'date', 'bulletin_id', 'isEdit']);
    }

    public $showForm = false;

    public function openForm()
    {
        $this->resetForm();
        $this->showForm = true;
    }

    public function closeForm()
    {
        $this->showForm = false;
    }

    public function applyFilter()
    {
        $this->filterType = $this->tempType;
        $this->filterCategory = $this->tempCategory;
    }

    public function resetFilter()
    {
        $this->reset(['tempType', 'tempCategory', 'filterType', 'filterCategory']);
    }

    // public function render()
    // {
    //     $query = AnnouncementsBulletin::query();

    //     if ($this->filterType) {
    //         $query->where('page_type', $this->filterType);
    //     }

    //     if ($this->filterCategory) {
    //         $query->where('category', $this->filterCategory);
    //     }

    //     return view('livewire.announcements-bulletin.announcement-bulletin-crud', [
    //         'pages' => Page::where('page_type', 'institute')->get(),
    //         'categories' => AnnouncementCategory::where('status', 1)
    //             ->orderBy('name')
    //             ->get(),
    //         'records' => $this->records,
    //     ])->layout('components.layouts.app');

    // }

    public function render()
    {
        $query = AnnouncementsBulletin::with('category')
            ->orderBy('date', 'desc');

        if ($this->filterType) {
            $query->where('page_type', $this->filterType);
        }

        if ($this->filterCategory) {
            $query->where('category_id', $this->filterCategory);
        }

        return view('livewire.announcements-bulletin.announcement-bulletin-crud', [
            'pages' => Page::where('page_type', 'institute')->get(),
            'categories' => AnnouncementCategory::where('status', 1)->orderBy('name')->get(),
            'records' => $query->get(),
        ])->layout('components.layouts.app');
    }
}