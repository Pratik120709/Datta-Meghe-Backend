<?php

namespace App\Livewire\AnnouncementsBulletin;

use App\Models\page;
use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\AnnouncementsBulletin;

class AnnouncementBulletinCrud extends Component
{

   use WithFileUploads;

    public $page_type, $category, $pdf, $title, $page_id, $date;
    public $bulletin_id;
    public $isEdit = false;
    public $tempType = '';
    public $tempCategory = '';

    public $filterType = '';
    public $filterCategory = '';

    public $rows = [];



    protected $rules = [
        'page_type' => 'required|in:announcements,bulletins',
        'category'  => 'required',
        'title'     => 'required|string',
        // 'page_id'   => 'required|exists:pages,id',
        'date'      => 'required|date',
        'pdf'       => 'nullable|file|mimes:pdf|max:5120',
    ];

    public function mount()
    {
        $this->rows = [
            [
                'title'   => '',
                'pdf'     => null,
                'date'    => '',
                'page_id' => '',
            ]
        ];
    }

    public function addRow()
    {
        $this->rows[] = [
            'title'   => '',
            'pdf'     => null,
            'date'    => '',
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

            $pdfPath = $row['pdf']->store('announcements', 'public');

            AnnouncementsBulletin::create([
                'page_type' => $this->page_type,
                'category'  => $this->category,
                'title'     => $row['title'],
                'pdf'       => $pdfPath,
                'date'      => $row['date'],
                'page_id'   => $row['page_id'],
            ]);
        }

        session()->flash('success', 'All PDFs uploaded successfully');

        $this->reset();
        $this->mount();
    }


    public function edit($id)
    {
        $data = AnnouncementsBulletin::findOrFail($id);

        $this->bulletin_id = $id;
        $this->page_type = $data->page_type;
        $this->category = $data->category;
        $this->title = $data->title;
        $this->page_id = $data->page_id;
        $this->date = $data->date;

        $this->isEdit = true;
        $this->showForm = true;
    }

    public function update()
    {
        $this->validate();

        $data = AnnouncementsBulletin::findOrFail($this->bulletin_id);

        $pdfPath = $data->pdf;
        if ($this->pdf) {
            $pdfPath = $this->pdf->store('announcements', 'public');
        }

        $data->update([
            'page_type' => $this->page_type,
            'category'  => $this->category,
            'title'     => $this->title,
            'page_id'   => $this->page_id,
            'date'      => $this->date,
            'pdf'       => $pdfPath,
        ]);

        $this->resetForm();
        $this->showForm = true;
        session()->flash('success', 'Record updated successfully');
    }

    public function delete($id)
    {
        AnnouncementsBulletin::findOrFail($id)->delete();
        session()->flash('success', 'Record deleted');
    }

    public function resetForm()
    {
        $this->reset(['page_type','pdf','title','page_id','date','bulletin_id','isEdit']);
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
        $this->reset(['tempType','tempCategory','filterType','filterCategory']);
    }


 
    
    public function render()
    {
        $query = AnnouncementsBulletin::query();

        if ($this->filterType) {
            $query->where('page_type', $this->filterType);
        }

        if ($this->filterCategory) {
            $query->where('category', $this->filterCategory);
        }

        return view('livewire.announcements-bulletin.announcement-bulletin-crud', [
        'records' => $query->orderBy('date', 'desc')->get(),
        'pages'   => Page::all(),
        'categories' => AnnouncementsBulletin::select('category')
                            ->distinct()
                            ->pluck('category'),
    ])->layout('components.layouts.app');
    }
}