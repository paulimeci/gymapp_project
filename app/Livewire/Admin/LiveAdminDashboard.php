<?php

namespace App\Livewire\Admin;

use Illuminate\Support\Facades\DB;
use Livewire\Component;
use App\Models\Actions\UserProgrami;
use App\Models\Actions\ProgramVariant;
use App\Models\Actions\Stervitja; // Modeli yt për regjistrimin e seancave (act_stervitja)
use Illuminate\Support\Facades\Auth;

class LiveAdminDashboard extends Component
{
    public $selectedProgramId;
    public $daysPerWeek = 4;
    public $dayOrder = 'Legs, Push, Pull';

    protected $rules = [
        'selectedProgramId' => 'required',
        'daysPerWeek' => 'required|integer|min:1|max:7',
        'dayOrder' => 'required|string|max:255',
    ];

    public function mount()
    {
        $active = UserProgrami::with('programVariant')
            ->where('user_id', Auth::id())
            ->where('is_active', true)
            ->first();

        if ($active) {
            $this->selectedProgramId = $active->program_id;
            $this->daysPerWeek = $active->programVariant?->days_per_week ?? 4;
            $this->dayOrder = $active->programVariant?->name ?? 'Legs, Push, Pull';
        }
    }

    public function saveUserProgram()
    {
        $this->validate();

        $daysArray = array_values(array_filter(array_map('trim', explode(',', $this->dayOrder))));
        $cycleLength = max(count($daysArray), 1);

        $variant = ProgramVariant::create([
            'program_id' => $this->selectedProgramId,
            'name' => implode(' -> ', $daysArray),
            'days_per_week' => $this->daysPerWeek,
            'cycle_length' => $cycleLength,
            'is_active' => true,
        ]);

        UserProgrami::where('user_id', Auth::id())
            ->where('is_active', true)
            ->update(['is_active' => false]);

        UserProgrami::create([
            'user_id' => Auth::id(),
            'program_id' => $this->selectedProgramId,
            'program_variant_id' => $variant->id,
            'started_at' => now()->toDateString(),
            'current_day_number' => 1,
            'is_active' => true,
        ]);

        session()->flash('message', 'Konfigurimi i programit u ruajt me sukses!');
    }

    public function render()
    {
        // Përdorim tabelën tuaj ekzistuese
        $programs = DB::table('excs_programet_e_stervitjes')
            ->orderBy('emri_programit')
            ->get();

        $activeProgram = UserProgrami::with(['programVariant'])
            ->where('user_id', Auth::id())
            ->where('is_active', true)
            ->first();

        $recentWorkouts = Stervitja::where('user_id', Auth::id())
            ->latest('data_stervitjes')
            ->take(5)
            ->get();

        $sessionsThisMonth = Stervitja::where('user_id', Auth::id())
            ->where('data_stervitjes', '>=', now()->subDays(30))
            ->count();

        return view('livewire.admin.live-admin-dashboard', [
            'programs' => $programs,
            'activeProgram' => $activeProgram,
            'recentWorkouts' => $recentWorkouts,
            'sessionsThisMonth' => $sessionsThisMonth,
        ])->layout('layouts.dashboard.app');
    }
}
