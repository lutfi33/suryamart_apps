<?php

namespace App\Livewire;

use App\Models\Categories as ModelsCategories;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Title;

#[Title('Categories Setting')]
class Categories extends Component
{
    use WithPagination;

    // Properti untuk Form
    public $name_categories, $nominal, $categoryId;

    // Properti untuk Modal
    public $showModal = false;
    public $isEditMode = false;

    // Rules Validasi
    protected $rules = [
        'name_categories' => 'required|min:3',
        'nominal' => 'required|numeric|min:0',
    ];


    // Buka Modal untuk Create
    public function create()
    {
        $this->reset(['name_categories', 'nominal', 'categoryId']); // Kosongkan form
        $this->isEditMode = false;
        $this->showModal = true;
    }

    // Buka Modal untuk Edit
    public function edit($id)
    {
        $category = ModelsCategories::findOrFail($id);

        $this->categoryId = $category->id;
        $this->name_categories = $category->name_categories;
        $this->nominal = $category->nominal;

        $this->isEditMode = true;
        $this->showModal = true;
    }

    // Simpan Data (Bisa Create atau Update)
    public function save()
    {
        $this->validate();

        ModelsCategories::updateOrCreate(
            ['id' => $this->categoryId], // Kunci pencarian (jika ada ID, maka update)
            [
                'name_categories' => $this->name_categories,
                'nominal' => $this->nominal,
            ]
        );

        $this->showModal = false;
        $this->reset(['name_categories', 'nominal', 'categoryId']);

        session()->flash('success', $this->isEditMode ? 'Kategori berhasil diperbarui.' : 'Kategori berhasil ditambahkan.');
    }

    // Hapus Data
    public function delete($id)
    {
        ModelsCategories::find($id)->delete();
        session()->flash('success', 'Kategori berhasil dihapus.');
    }
    
    public function render()
    {
         return view('livewire.categories', [
            'categories' => ModelsCategories::orderBy('nominal', 'desc')->paginate(10)
        ]);
    }
}
