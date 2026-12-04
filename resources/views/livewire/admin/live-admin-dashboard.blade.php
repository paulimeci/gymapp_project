<div>
    {{-- Notifikimi i suksesit --}}
    @if (session()->has('message'))
        <div class="alert alert-success alert-dismissible fade show mb-4 rounded-3 shadow-sm" role="alert">
            <i class="material-symbols-outlined align-middle me-1">check_circle</i>
            {{ session('message') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Rreshti Kryesor: Welcome Banner & Statistika --}}
    <div class="row justify-content-center">
        <!-- Banner-i i mirëseardhjes -->
        <div class="col-lg-8">
            <div class="card bg-primary border-0 rounded-3 welcome-box mb-4 shadow-sm">
                <div class="card-body p-4">
                    <div class="row align-items-center">
                        <div class="col-lg-8 col-md-8 col-sm-8">
                            <div class="border-bottom border-white-50 position-relative top-5 mb-3 pb-2">
                                <h3 class="text-white fw-semibold mb-1">
                                    Përshëndetje, <span class="text-warning">{{\Illuminate\Support\Facades\Auth::user()->name}}!</span>
                                </h3>
                                <p class="text-light opacity-75">Ja statusi dhe konfigurimi i stërvitjes tënde.</p>
                            </div>

                            <div class="d-flex align-items-center flex-wrap gap-4 gap-xxl-5">
                                <div class="d-flex align-items-center welcome-status-item">
                                    <div class="flex-shrink-0">
                                        <i class="material-symbols-outlined text-white fs-36">fitness_center</i>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h5 class="text-white fw-semibold mb-0">
                                            {{ $activeProgram?->program?->name ?? 'Asnjë program' }}
                                        </h5>
                                        <p class="text-light opacity-75 mb-0">
                                            {{ $activeProgram?->programVariant?->name ? 'Radha: ' . $activeProgram->programVariant->name : 'Programi Aktiv' }}
                                        </p>
                                    </div>
                                </div>

                                <div class="d-flex align-items-center welcome-status-item">
                                    <div class="flex-shrink-0">
                                        <i class="material-symbols-outlined text-white fs-36">calendar_month</i>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h5 class="text-white fw-semibold mb-0">
                                            {{ $activeProgram?->programVariant?->days_per_week ?? 0 }} Ditë / Javë
                                        </h5>
                                        <p class="text-light opacity-75 mb-0">Frekuenca e stërvitjes</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-4">
                            <div class="welcome-img text-center text-sm-end mt-4 mt-sm-0">
                                <img src="{{asset('assets/images/welcome.png')}}" alt="welcome" class="img-fluid" style="max-height: 140px;">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kartela e Statistikave -- Statusi i Muajit -->
        <div class="col-lg-4">
            <div class="card bg-white border-0 rounded-3 mb-4 stats-box shadow-sm">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between flex-wrap gap-2">
                        <div>
                            <span class="text-muted fw-medium fs-14">Stërvitje (30 Ditët e Fundit)</span>
                            <h3 class="fs-24 mt-2 mb-0 fw-bold text-dark">
                                {{ $sessionsThisMonth ?? 0 }} <span class="fs-16 fw-normal text-muted">Seanca</span>
                            </h3>
                        </div>
                        <span class="badge bg-success-subtle text-success h-100 py-2 px-3 fw-semibold fs-12">Muaji Aktual</span>
                    </div>

                    <hr class="my-3 border-light">

                    <ul class="ps-0 mb-0 list-unstyled stats-list">
                        <li class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-muted fs-14">Dita Aktuale e Ciklit:</span>
                            <span class="badge bg-primary fs-13">Dita {{ $activeProgram?->current_day_number ?? 1 }}</span>
                        </li>
                        <li class="d-flex justify-content-between align-items-center">
                            <span class="text-muted fs-14">Data e fillimit:</span>
                            <span class="fw-medium text-dark fs-14">
                                {{ $activeProgram?->started_at ? \Carbon\Carbon::parse($activeProgram->started_at)->format('d/m/Y') : '-' }}
                            </span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    {{-- Rreshti i Dytë: Forma e Konfigurimit nga User-i & Stërvitjet e Fundit --}}
    <div class="row justify-content-center">
        <!-- Formular për konfiguruar programin personal -->
        <div class="col-lg-5">
            <div class="card bg-white border-0 rounded-3 mb-4 shadow-sm">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-3">
                        <i class="material-symbols-outlined text-primary me-2">tune</i>
                        <h3 class="mb-0 fs-18 fw-bold">Konfiguro Programin Tënd</h3>
                    </div>
                    <p class="text-muted fs-14 mb-4">Plotëso programin bazë, sa herë në javë shkon në palestër dhe radhën e ditëve.</p>

                    <form wire:submit.prevent="saveUserProgram">
                        <!-- Zgjedhja e Programit Bazë -->
                        <div class="mb-3">
                            <label class="form-label fw-medium text-dark fs-14">Programi Bazë</label>
                            <select wire:model="selectedProgramId" class="form-select form-control">
                                <option value="">-- Zgjidh Programin --</option>
                                @foreach($programs as $program)
                                    <option value="{{ $program->id }}">{{ $program->emri_programit }}</option>
                                @endforeach
                            </select>
                            @error('selectedProgramId') <small class="text-danger mt-1 d-block">{{ $message }}</small> @enderror
                        </div>

                        <!-- Frekuenca Javore -->
                        <div class="mb-3">
                            <label class="form-label fw-medium text-dark fs-14">Sa herë në javë shkon te palestra?</label>
                            <div class="input-group">
                                <input type="number" wire:model="daysPerWeek" min="1" max="7" class="form-control" placeholder="p.sh. 4">
                                <span class="input-group-text bg-light text-muted fs-14">Ditë / Javë</span>
                            </div>
                            @error('daysPerWeek') <small class="text-danger mt-1 d-block">{{ $message }}</small> @enderror
                        </div>

                        <!-- Radha e Ditëve / Ciklit -->
                        <div class="mb-4">
                            <label class="form-label fw-medium text-dark fs-14">Radha e ditëve (të ndara me presje)</label>
                            <input type="text" wire:model="dayOrder" placeholder="p.sh. Legs, Push, Pull ose Push, Pull, Legs" class="form-control">
                            <small class="text-muted fs-12 mt-1 d-block">Llogaritet automatikisht edhe kur cikli kalon kufijtë e javës.</small>
                            @error('dayOrder') <small class="text-danger mt-1 d-block">{{ $message }}</small> @enderror
                        </div>

                        <button type="submit" class="btn btn-primary w-100 rounded-3 py-2 fw-medium d-flex align-items-center justify-content-center">
                            <i class="material-symbols-outlined me-1">save</i>
                            Ruaj Konfigurimin
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Tabela e Seancave të Fundit (Herët e fundit që ka qenë në palestër) -->
        <div class="col-lg-7">
            <div class="card bg-white border-0 rounded-3 mb-4 shadow-sm">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-3">
                        <div class="d-flex align-items-center">
                            <i class="material-symbols-outlined text-primary me-2">history</i>
                            <h3 class="mb-0 fs-18 fw-bold">Herët e Fundit në Palestër</h3>
                        </div>
                        <span class="fs-12 text-muted bg-light px-2 py-1 rounded">5 seancat e fundit</span>
                    </div>

                    <div class="default-table-area">
                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead class="table-light">
                                <tr>
                                    <th scope="col" class="fs-13 text-muted">Data</th>
                                    <th scope="col" class="fs-13 text-muted">Fokusimi / Dita</th>
                                    <th scope="col" class="fs-13 text-muted">Kohëzgjatja</th>
                                    <th scope="col" class="fs-13 text-muted text-end">Statusi</th>
                                </tr>
                                </thead>
                                <tbody>
                                @forelse($recentWorkouts as $workout)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <i class="material-symbols-outlined text-muted me-2 fs-18">event</i>
                                                <span class="fw-medium text-dark fs-14">
                                                        {{ \Carbon\Carbon::parse($workout->data_stervitjes)->format('d M Y') }}
                                                    </span>
                                            </div>
                                        </td>
                                        <td>
                                                <span class="badge bg-light text-dark border fw-normal fs-13 px-2 py-1">
                                                    {{ $workout->emri_dites ?? 'Stërvitje' }}
                                                </span>
                                        </td>
                                        <td class="fs-14 text-body">
                                            {{ $workout->kohezgjatja_minuta ? $workout->kohezgjatja_minuta . ' min' : '-' }}
                                        </td>
                                        <td class="text-end">
                                            <span class="badge bg-success-subtle text-success fs-12 fw-semibold px-2 py-1">Përfunduar</span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-4 text-muted">
                                            <i class="material-symbols-outlined d-block fs-36 mb-2 text-secondary">fitness_center</i>
                                            Nuk ke regjistruar ende asnjë stërvitje.
                                        </td>
                                    </tr>
                                @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
