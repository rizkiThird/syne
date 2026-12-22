<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Region;
use Illuminate\Support\Facades\Storage;

class ExplorePage extends Component
{
    public $regions;
    public $activeRegion = null;
    public $selectedCategory = 'Semua';
    public $userLat = null;
    public $userLng = null;
    public $statusMessage = 'Mendeteksi lokasimu...';
    public $autoDetected = false;

    public function mount()
    {
        $this->regions = Region::with('destinations')->get();

        // Cek apakah sebelumnya sudah ada wilayah tersimpan di session
        $savedId = session('active_region_id');
        $this->activeRegion = $savedId
            ? $this->regions->firstWhere('id', $savedId)
            : $this->regions->first();

        if ($this->activeRegion) {
            session(['active_region_id' => $this->activeRegion->id]);
        }
    }

    // Method ini dipanggil otomatis oleh JavaScript Geolocation API
    public function detectRegion($lat, $lng)
    {
        $this->userLat = $lat;
        $this->userLng = $lng;

        $closestRegion = null;
        $shortestDistance = null;

        foreach ($this->regions as $region) {
            $distance = $this->calculateDistance($lat, $lng, $region->latitude, $region->longitude);

            if ($distance <= $region->radius_km) {
                if (is_null($shortestDistance) || $distance < $shortestDistance) {
                    $shortestDistance = $distance;
                    $closestRegion = $region;
                }
            }
        }

        if ($closestRegion) {
            $this->activeRegion = $closestRegion;
            session(['active_region_id' => $closestRegion->id]);
            $this->autoDetected = true;
            $this->statusMessage = "Terdeteksi di {$closestRegion->name} (" . round($shortestDistance, 1) . " km dari pusat)";
        } else {
            $this->autoDetected = false;
            $this->statusMessage = "Kamu di luar radius wilayah (menampilkan {$this->activeRegion->name})";
        }

        $this->selectedCategory = 'Semua';
        $this->dispatchMapUpdate();
    }

    // Switcher manual jika pengguna ingin melihat wilayah lain
    public function selectRegion($regionId)
    {
        $region = $this->regions->firstWhere('id', $regionId);
        if ($region) {
            $this->activeRegion = $region;
            session(['active_region_id' => $region->id]);
            $this->selectedCategory = 'Semua';
            $this->autoDetected = false;
            $this->statusMessage = "Menampilkan wilayah: {$region->name} (manual)";
            $this->dispatchMapUpdate();
        }
    }

    public function setCategory($category)
    {
        $this->selectedCategory = $category;
        $this->dispatchMapUpdate();
    }

    // Kirim data terbaru ke peta Leaflet & animasi GSAP
    private function dispatchMapUpdate()
    {
        $this->dispatch('region-updated', [
            'lat' => (float) $this->activeRegion->latitude,
            'lng' => (float) $this->activeRegion->longitude,
            'name' => $this->activeRegion->name,
            'destinations' => $this->getFilteredDestinations()->values()->toArray(),
            'userLat' => $this->userLat,
            'userLng' => $this->userLng,
        ]);
    }

    private function getFilteredDestinations()
    {
        if (!$this->activeRegion) {
            return collect();
        }

        return $this->activeRegion->destinations->filter(function ($dest) {
            if ($this->selectedCategory === 'Semua') return true;
            if ($this->selectedCategory === 'Unik') return $dest->is_unique;
            return $dest->category === $this->selectedCategory;
        });
    }

    // Rumus Haversine untuk menghitung jarak (KM) antara 2 koordinat
    private function calculateDistance($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371; // km
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat / 2) * sin($dLat / 2) +
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
             sin($dLon / 2) * sin($dLon / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        return $earthRadius * $c;
    }

    public function render()
    {
        return view('livewire.explore-page', [
            'destinations' => $this->getFilteredDestinations(),
        ]);
    }
}