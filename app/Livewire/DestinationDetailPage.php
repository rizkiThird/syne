<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Destination;

class DestinationDetailPage extends Component
{
    public Destination $destination;
    public $relatedDestinations;

    public function mount($slug)
    {
        $this->destination = Destination::with('region')
            ->where('slug', $slug)
            ->firstOrFail();

        // Ambil 3 rekomendasi wisata lain di wilayah yang sama
        $this->relatedDestinations = Destination::where('region_id', $this->destination->region_id)
            ->where('id', '!=', $this->destination->id)
            ->take(3)
            ->get();
    }

    public function render()
    {
        return view('livewire.destination-detail-page');
    }
}