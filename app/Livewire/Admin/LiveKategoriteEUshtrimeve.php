<?php

namespace App\Livewire\Admin;

use App\Models\Human\PjesetETrupit;
use App\Models\Structure\Kategorite;
use App\Models\Structure\NjesiaMatese;
use App\Models\Structure\ProgrametEStervitjes;
use App\Models\Structure\Ushtrimet;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class LiveKategoriteEUshtrimeve extends Component
{
    use WithPagination;

    // ── PROGRAMET ───────────────────────────────
    public string $prog_emri     = '';
    public bool   $showProgModal = false;
    public ?int   $editingProgId = null;
    public ?int   $filterProgId  = null;

    // ── KATEGORITË ──────────────────────────────
    public string $kat_emri            = '';
    public string $kat_pershkrimi      = '';
    public array  $programetEZgjedhura = [];
    public bool   $showKatModal        = false;
    public ?int   $editingKatId        = null;
    public ?int   $filterKatId         = null;

    // ── USHTRIMET ───────────────────────────────
    public string $ush_emri            = '';
    public string $ush_pershkrimi      = '';
    public array  $kategoritEZgjedhura = [];
    public bool   $showUshModal        = false;
    public ?int   $editingUshId        = null;
    public ?int   $id_njesia_matese    = null;
    public ?int   $id_pjesa_trupit     = null;

    protected function rules(): array
    {
        return [
            'prog_emri'             => 'required|string|max:100',

            'kat_emri'              => 'required|string|max:100',
            'kat_pershkrimi'        => 'nullable|string|max:255',
            'programetEZgjedhura'   => 'array',
            'programetEZgjedhura.*' => 'exists:excs_programet_e_stervitjes,id',

            'ush_emri'              => 'required|string|max:100',
            'ush_pershkrimi'        => 'nullable|string|max:255',
            'kategoritEZgjedhura'   => 'array',
            'kategoritEZgjedhura.*' => 'exists:excs_kategorite,id',
            'id_njesia_matese'      => 'required|exists:excs_njesia_matese,id',
            'id_pjesa_trupit'       => 'required|exists:human_pjeset_e_trupit,id',
        ];
    }

    // ── FILTRAT ─────────────────────────────────
    public function filtroProg(?int $id): void
    {
        $this->filterProgId = ($this->filterProgId === $id) ? null : $id;

        if ($this->filterKatId) {
            $katEProgramit = Kategorite::where('id', $this->filterKatId)
                ->when($this->filterProgId, fn ($q) =>
                $q->whereHas('programet', fn ($q2) =>
                $q2->where('excs_programet_e_stervitjes.id', $this->filterProgId)
                )
                )
                ->exists();

            if (! $katEProgramit) {
                $this->filterKatId = null;
            }
        }

        $this->resetPage();
    }

    public function filtroKat(?int $id): void
    {
        $this->filterKatId = ($this->filterKatId === $id) ? null : $id;
        $this->resetPage();
    }

    // ── PROGRAMET — metodat ─────────────────────
    public function openProgModal(): void
    {
        $this->reset(['prog_emri', 'editingProgId']);
        $this->resetErrorBag();
        $this->showProgModal = true;
    }

    public function editProg(ProgrametEStervitjes $programi): void
    {
        $this->editingProgId = $programi->id;
        $this->prog_emri     = $programi->emri_programit;
        $this->resetErrorBag();
        $this->showProgModal = true;
    }

    public function saveProg(): void
    {
        $this->validateOnly('prog_emri');

        ProgrametEStervitjes::updateOrCreate(
            ['id' => $this->editingProgId],
            [
                'user_id'        => Auth::id(),
                'emri_programit' => $this->prog_emri,
            ]
        );

        $this->reset(['prog_emri', 'showProgModal', 'editingProgId']);
    }

    public function deleteProg(ProgrametEStervitjes $programi): void
    {
        $programi->kategorite()->detach();
        $programi->delete();

        if ($this->filterProgId === $programi->id) {
            $this->filterProgId = null;
        }
    }

    // ── KATEGORITË — metodat ────────────────────
    public function openKatModal(): void
    {
        $this->reset(['kat_emri', 'kat_pershkrimi', 'programetEZgjedhura', 'editingKatId']);
        if ($this->filterProgId) {
            $this->programetEZgjedhura = [(string) $this->filterProgId];
        }
        $this->resetErrorBag();
        $this->showKatModal = true;
    }

    public function editKat(Kategorite $kategoria): void
    {
        $this->editingKatId        = $kategoria->id;
        $this->kat_emri            = $kategoria->emri;
        $this->kat_pershkrimi      = $kategoria->pershkrimi ?? '';
        $this->programetEZgjedhura = $kategoria->programet->pluck('id')->map(fn ($id) => (string) $id)->toArray();
        $this->resetErrorBag();
        $this->showKatModal        = true;
    }

    public function saveKat(): void
    {
        $this->validateOnly('kat_emri');
        $this->validateOnly('kat_pershkrimi');
        $this->validateOnly('programetEZgjedhura');

        $kategoria = Kategorite::updateOrCreate(
            ['id' => $this->editingKatId],
            [
                'user_id'    => Auth::id(),
                'emri'       => $this->kat_emri,
                'pershkrimi' => $this->kat_pershkrimi,
            ]
        );

        $programIds = collect($this->programetEZgjedhura)
            ->filter(fn ($id) => filled($id))
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values()
            ->all();

        $kategoria->programet()->sync($programIds);

        $this->reset(['kat_emri', 'kat_pershkrimi', 'programetEZgjedhura', 'showKatModal', 'editingKatId']);
    }

    public function deleteKat(Kategorite $kategoria): void
    {
        $kategoria->programet()->detach();
        $kategoria->ushtrimet()->detach();
        $kategoria->delete();

        if ($this->filterKatId === $kategoria->id) {
            $this->filterKatId = null;
        }
    }

    // ── USHTRIMET — metodat ─────────────────────
    public function openUshModal(): void
    {
        $this->reset(['ush_emri', 'ush_pershkrimi', 'kategoritEZgjedhura', 'editingUshId', 'id_njesia_matese', 'id_pjesa_trupit']);
        if ($this->filterKatId) {
            $this->kategoritEZgjedhura = [(string) $this->filterKatId];
        }
        $this->resetErrorBag();
        $this->showUshModal = true;
    }

    public function editUsh(Ushtrimet $ushtrimi): void
    {
        $this->editingUshId        = $ushtrimi->id;
        $this->ush_emri            = $ushtrimi->emri;
        $this->ush_pershkrimi      = $ushtrimi->pershkrimi ?? '';
        $this->kategoritEZgjedhura = $ushtrimi->kategorite->pluck('id')->map(fn ($id) => (string) $id)->toArray();
        $this->id_njesia_matese    = $ushtrimi->id_njesia_matese;
        $this->id_pjesa_trupit     = $ushtrimi->id_pjeses_trupit;
        $this->resetErrorBag();
        $this->showUshModal        = true;
    }

    public function saveUsh(): void
    {
        $this->validateOnly('ush_emri');
        $this->validateOnly('ush_pershkrimi');
        $this->validateOnly('kategoritEZgjedhura');
        $this->validateOnly('id_njesia_matese');
        $this->validateOnly('id_pjesa_trupit');

        $ushtrimi = Ushtrimet::updateOrCreate(
            ['id' => $this->editingUshId],
            [
                'user_id'          => Auth::id(),
                'emri'             => $this->ush_emri,
                'pershkrimi'       => $this->ush_pershkrimi,
                'id_njesia_matese' => $this->id_njesia_matese,
                'id_pjeses_trupit' => $this->id_pjesa_trupit,
            ]
        );

        $userId = Auth::id();
        $syncData = [];
        foreach ($this->kategoritEZgjedhura as $id) {
            if (filled($id)) {
                $syncData[(int) $id] = ['user_id' => $userId];
            }
        }

        $ushtrimi->kategorite()->sync($syncData);

        $this->reset(['ush_emri', 'ush_pershkrimi', 'kategoritEZgjedhura', 'showUshModal', 'editingUshId', 'id_njesia_matese', 'id_pjesa_trupit']);
    }

    public function deleteUsh(Ushtrimet $ushtrimi): void
    {
        $ushtrimi->kategorite()->detach();
        $ushtrimi->delete();
    }

    // ── RENDER ──────────────────────────────────
    public function render()
    {
        $userId = Auth::id();

        $programet = ProgrametEStervitjes::where('user_id', $userId)
            ->withCount('kategorite')
            ->latest()
            ->get();

        $kategorite = Kategorite::with(['programet'])
            ->withCount('ushtrimet')
            ->when($this->filterProgId, fn ($q) =>
            $q->whereHas('programet', fn ($q2) =>
            $q2->where('excs_programet_e_stervitjes.id', $this->filterProgId)
            )
            )
            ->latest()
            ->get();

        $ushtrimet = Ushtrimet::with(['kategorite', 'njesia'])
            ->when($this->filterKatId, fn ($q) =>
            $q->whereHas('kategorite', fn ($q2) =>
            $q2->where('excs_kategorite.id', $this->filterKatId)
            )
            )
            ->when(! $this->filterKatId && $this->filterProgId, fn ($q) =>
            $q->whereHas('kategorite', fn ($q2) =>
            $q2->whereHas('programet', fn ($q3) =>
            $q3->where('excs_programet_e_stervitjes.id', $this->filterProgId)
            )
            )
            )
            ->latest()
            ->paginate(10);

        return view('livewire.admin.live-kategorite-e-ushtrimeve', [
            'programet'     => $programet,
            'kategorite'    => $kategorite,
            'njesia_matese' => NjesiaMatese::get(),
            'pjeset_trupit' => PjesetETrupit::all(),
            'ushtrimet'     => $ushtrimet,
        ])->layout('layouts.dashboard.app');
    }
}
