<?php

namespace App\Livewire\UserData;

use App\Models\Human\UserData;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class LiveTeDhenat extends Component
{
    public $modalMatjeHapur = false;
    public $pesha;
    public $gjatesia;
    public $data;
    public $njesiaPeshes = 'kg';
    public $njesiaGjatesise = 'cm';

    public $stervitjaPezull = null;

    public function hapModalMatje(): void
    {
        $this->pesha = '';
        $this->gjatesia = '';
        $this->data = now()->toDateString();
        $this->njesiaPeshes = 'kg';
        $this->njesiaGjatesise = 'cm';

        $this->modalMatjeHapur = true;
    }

    public function mbyllModalMatje(): void
    {
        $this->modalMatjeHapur = false;
    }

    public function ruajMatjet(): void
    {
        // NDRYSHIMI 1: Validimi pranon 'nullable'. Por kërkojmë që të paktën njëra të plotësohet.
        $this->validate([
            'data'             => 'required|date',
            'pesha'            => 'nullable|numeric|min:1',
            'gjatesia'         => 'nullable|numeric|min:1',
            'njesiaPeshes'     => 'required|in:kg,lbs',
            'njesiaGjatesise'  => 'required|in:cm,in',
        ]);

        // Ndalim nëse të dyja janë bosh
        if (empty($this->pesha) && empty($this->gjatesia)) {
            $this->addError('pesha', 'Duhet të plotësoni të paktën peshën ose gjatësinë.');
            $this->addError('gjatesia', 'Duhet të plotësoni të paktën peshën ose gjatësinë.');
            return;
        }

        try {
            UserData::create([
                'user_id'          => Auth::id(),
                'pesha'            => $this->pesha ?: null, // Nëse është bosh, ruhet null
                'gjatesia'         => $this->gjatesia ?: null, // Nëse është bosh, ruhet null
                'data'             => $this->data,
                'njesia_peshes'    => $this->njesiaPeshes,
                'njesia_gjatesise' => $this->njesiaGjatesise,
            ]);

            $this->mbyllModalMatje();

            $this->dispatch('showSweetAlert', [
                'type'    => 'success',
                'title'   => 'U shtua!',
                'message' => 'Matjet fizike u regjistruan me sukses.',
            ]);

        } catch (\Exception $e) {
            $this->dispatch('showSweetAlert', [
                'type'    => 'error',
                'title'   => 'Gabim!',
                'message' => 'Diçka shkoi gabim gjatë ruajtjes së matjeve.',
            ]);
        }
    }

    // Shto këtë funksion të ri për fshirjen
    public function fshiMatjen($id): void
    {
        try {
            $matja = UserData::where('user_id', Auth::id())->findOrFail($id);
            $matja->delete();

            $this->dispatch('showSweetAlert', [
                'type'    => 'success',
                'title'   => 'U fshi!',
                'message' => 'Regjistrimi u fshi me sukses.',
            ]);
        } catch (\Exception $e) {
            $this->dispatch('showSweetAlert', [
                'type'    => 'error',
                'title'   => 'Gabim!',
                'message' => 'Nuk u mundësua fshirja e regjistrimit.',
            ]);
        }
    }

    public function getHistorikuMatjeveProperty()
    {
        $matjet = UserData::where('user_id', auth()->id())
            ->latest('data')
            ->get();

        return $matjet->map(function ($matja) {
            $pesha = $matja->pesha;
            $gjatesia = $matja->gjatesia;

            $bmi = null;
            $statusi = 'Pa BMI';
            $klasaNgjyres = 'secondary';
            $bgKutise = '#F8F9FA'; // Rregulluar emri i variablës këtu

            if (!empty($pesha) && !empty($gjatesia)) {
                if ($matja->njesia_peshes === 'kg' && $matja->njesia_gjatesise === 'cm') {
                    $gjatesiaMetra = $gjatesia / 100;
                    $bmi = $pesha / ($gjatesiaMetra * $gjatesiaMetra);
                } else {
                    $peshaLbs = $matja->njesia_peshes === 'kg' ? $pesha * 2.20462 : $pesha;
                    $gjatesiaInches = $matja->njesia_gjatesise === 'cm' ? $gjatesia * 0.393701 : $gjatesia;
                    $bmi = ($peshaLbs / ($gjatesiaInches * $gjatesiaInches)) * 703;
                }

                if ($bmi < 18.5) {
                    $statusi = 'Nënpeshë';
                    $klasaNgjyres = 'warning';
                    $bgKutise = '#FFF9E6';
                } elseif ($bmi >= 18.5 && $bmi < 25) {
                    $statusi = 'Normal';
                    $klasaNgjyres = 'success';
                    $bgKutise = '#F4FBF7';
                } elseif ($bmi >= 25 && $bmi < 30) {
                    $statusi = 'Mbipeshë';
                    $klasaNgjyres = 'warning';
                    $bgKutise = '#FFF9E6';
                } else {
                    $statusi = 'Obezitet';
                    $klasaNgjyres = 'danger';
                    $bgKutise = '#FDF2F4';
                }

                $bmi = number_format($bmi, 1);
            }

            return [
                'id' => $matja->id,
                'data' => \Carbon\Carbon::parse($matja->data)->format('d M Y'),
                'pesha' => $pesha ? $pesha . ' ' . $matja->njesia_peshes : '—',
                'gjatesia' => $gjatesia ? $gjatesia . ' ' . $matja->njesia_gjatesise : '—',
                'bmi' => $bmi ?: '—',
                'statusi' => $statusi,
                'klasa_ngjyres' => $klasaNgjyres,
                'bg_kutise' => $bgKutise
            ];
        });
    }

    public function ShfaqDetajetMatjes($id)
    {
        // Logjika e mëvonshme
    }

    public function render()
    {
        return view('livewire.user-data.live-te-dhenat')->layout('layouts.dashboard.app');
    }
}
