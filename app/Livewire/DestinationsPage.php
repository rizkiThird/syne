<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Region;
use App\Models\Destination;

class DestinationsPage extends Component
{
    public $search = '';
    public $selectedCategory = 'Semua';
    public $activeRegion = null;

    public function mount()
    {
        $savedId = session('active_region_id');
        $this->activeRegion = $savedId
            ? Region::find($savedId)
            : Region::first();
    }

    public function setCategory($category)
    {
        $this->selectedCategory = $category;
    }

    public function render()
    {
        $query = Destination::with('region');

        // Kunci hanya ke wilayah yang sedang aktif
        if ($this->activeRegion) {
            $query->where('region_id', $this->activeRegion->id);
        }

        if ($this->selectedCategory === 'Unik') {
            $query->where('is_unique', true);
        } elseif ($this->selectedCategory !== 'Semua') {
            $query->where('category', $this->selectedCategory);
        }

        if (!empty($this->search)) {
            $query->where(function ($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('description', 'like', '%' . $this->search . '%');
            });
        }

        return view('livewire.destinations-page', [
            'destinations' => $query->get(),
        ]);
    }
}