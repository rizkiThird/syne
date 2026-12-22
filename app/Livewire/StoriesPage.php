<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Region;

class StoriesPage extends Component
{
    public function render()
    {
        $savedId = session('active_region_id');
        $activeRegion = $savedId
            ? Region::with('destinations')->find($savedId)
            : Region::with('destinations')->first();

        return view('livewire.stories-page', [
            'activeRegion' => $activeRegion,
        ]);
    }
}