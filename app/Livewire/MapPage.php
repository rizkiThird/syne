<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Region;
use App\Models\Destination;

class MapPage extends Component
{
    public $regions;
    public $selectedRegion = 'all';

    public function mount()
    {
        $this->regions = Region::all();
    }

    public function filterRegion($regionId)
    {
        $this->selectedRegion = $regionId;
        $this->dispatch('map-filter-updated', [
            'destinations' => $this->getDestinations()->values()->toArray(),
        ]);
    }

    private function getDestinations()
    {
        $query = Destination::with('region');
        if ($this->selectedRegion !== 'all') {
            $query->where('region_id', $this->selectedRegion);
        }
        return $query->get();
    }

    public function render()
    {
        return view('livewire.map-page', [
            'destinations' => $this->getDestinations(),
        ]);
    }
}