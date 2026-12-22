<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Region;

class AboutPage extends Component
{
    public function render()
    {
        return view('livewire.about-page', [
            'regionsCount' => Region::count(),
        ]);
    }
}