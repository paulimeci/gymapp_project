<div>
    @section('page-title', 'Programet, Kategoritë & Ushtrimet')

    @section('breadcrumb')
        <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
            <ol class="breadcrumb align-items-center mb-0 lh-1">
                <li class="breadcrumb-item">
                    <a href="{{ route('dashboard') }}" class="d-flex align-items-center text-decoration-none">
                        <i class="ri-home-4-line fs-18 text-primary me-1"></i>
                        <span class="text-secondary fw-medium">Dashboard</span>
                    </a>
                </li>
                <li class="breadcrumb-item active"><span class="fw-medium">Programet & Ushtrimet</span></li>
            </ol>
        </nav>
    @endsection

    {{-- ═══════════════════════════════════════
         1. PROGRAMET E STËRVITJES
    ════════════════════════════════════════ --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h5 class="mb-1 fw-semibold">Programet</h5>
            <p class="text-secondary fs-13 mb-0">PPL, PPL-UL, Anterior/Posterior — kliko për të filtruar kategoritë</p>
        </div>
        <button wire:click="openProgModal" class="btn btn-dark rounded-3">
            <i class="ri-add-line me-1"></i> Shto Program
        </button>
    </div>

    <div class="row mb-3">
        @forelse($programet as $program)
            @php
                $progAktiv = $filterProgId === $program->id;
            @endphp
            <div class="col-xxl-3 col-xl-3 col-md-4 col-sm-6 col-12">
                <div class="card rounded-3 mb-3 border {{ $progAktiv ? 'border-2 border-primary shadow-sm bg-primary bg-opacity-10' : 'border-0 bg-white' }}"
                     wire:click="filtroProg({{ $program->id }})"
                     style="cursor:pointer; transition: transform .15s, box-shadow .15s; {{ $progAktiv ? 'transform:translateY(-2px)' : '' }}">
                    <div class="card-body p-3">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill px-2 py-1 fs-11">
                                {{ $program->kategorite_count }} kategori
                            </span>
                            <div class="d-flex gap-1">
                                <button wire:click.stop="editProg({{ $program->id }})"
                                        class="border-0 bg-transparent p-0 lh-1" title="Edito">
                                    <i class="material-symbols-outlined fs-15 text-body">edit</i>
                                </button>
                                <button wire:click.stop="deleteProg({{ $program->id }})"
                                        wire:confirm="Fshij programin '{{ $program->emri_programit }}'?"
                                        class="border-0 bg-transparent p-0 lh-1" title="Fshij">
                                    <i class="material-symbols-outlined fs-15 text-danger">delete</i>
                                </button>
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <i class="material-symbols-outlined fs-20 text-primary">calendar_view_week</i>
                            <span class="fw-bold fs-14 text-body">{{ $program->emri_programit }}</span>
                            @if($progAktiv)
                                <i class="material-symbols-outlined fs-16 text-primary ms-auto">check_circle</i>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card border-0 rounded-3 mb-3">
                    <div class="card-body p-4 text-center">
                        <p class="text-secondary mb-2">Nuk ka programe stërvitjeje ende.</p>
                        <button wire:click="openProgModal" class="btn btn-sm btn-primary rounded-2">
                            <i class="ri-add-line me-1"></i> Shto programin e parë
                        </button>
                    </div>
                </div>
            </div>
        @endforelse
    </div>

    {{-- ═══════════════════════════════════════
         2. KATEGORITË
    ════════════════════════════════════════ --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <div>
                <h5 class="mb-1 fw-semibold">Kategoritë</h5>
                <p class="text-secondary fs-13 mb-0">Push, Pull, Legs, Upper, Lower — kliko për të filtruar ushtrimet</p>
            </div>
            @if($filterProgId)
                @php $progAktivObj = $programet->firstWhere('id', $filterProgId); @endphp
                @if($progAktivObj)
                    <span class="badge bg-primary bg-opacity-15 text-primary rounded-pill px-3 py-2 fs-12">
                        Programi: {{ $progAktivObj->emri_programit }}
                        <button wire:click="filtroProg(null)"
                                class="border-0 bg-transparent p-0 ms-1 lh-1 text-primary"
                                title="Hiq filtrin e programit">
                            <i class="material-symbols-outlined fs-14" style="vertical-align:middle">close</i>
                        </button>
                    </span>
                @endif
            @endif
        </div>
        <button wire:click="openKatModal" class="btn btn-primary rounded-3">
            <i class="ri-add-line me-1"></i> Shto Kategori
        </button>
    </div>

    <div class="row mb-2">
        @forelse($kategorite as $kategoria)
            @php
                $colors = ['primary','danger','success','warning','info'];
                $color  = $colors[$loop->index % count($colors)];
                $aktive = $filterKatId === $kategoria->id;
            @endphp
            <div class="col-xxl-2 col-xl-3 col-md-4 col-sm-6 col-12">
                <div class="card border border-{{ $color }} border-opacity-25 rounded-3 mb-3 bg-{{ $color }} bg-opacity-10
                            {{ $aktive ? 'border-2 border-' . $color . ' border-opacity-100 shadow-sm' : '' }}"
                     wire:click="filtroKat({{ $kategoria->id }})"
                     style="cursor:pointer; transition: transform .15s, box-shadow .15s;
                            {{ $aktive ? 'transform:translateY(-3px)' : '' }}">
                    <div class="card-body p-2 px-3">
                        <div class="d-flex justify-content-end gap-1 mb-1">
                            <button wire:click.stop="editKat({{ $kategoria->id }})"
                                    class="border-0 bg-transparent p-0 lh-1">
                                <i class="material-symbols-outlined fs-14 text-body">edit</i>
                            </button>
                            <button wire:click.stop="deleteKat({{ $kategoria->id }})"
                                    wire:confirm="Fshij kategorinë '{{ $kategoria->emri }}'?"
                                    class="border-0 bg-transparent p-0 lh-1">
                                <i class="material-symbols-outlined fs-14 text-danger">delete</i>
                            </button>
                        </div>
                        <div class="d-flex align-items-center gap-2 py-1">
                            <i class="material-symbols-outlined fs-22 text-{{ $color }}">fitness_center</i>
                            <span class="fs-13 fw-bold text-body">{{ $kategoria->emri }}</span>
                            @if($aktive)
                                <i class="material-symbols-outlined fs-13 text-{{ $color }} ms-auto">check_circle</i>
                            @endif
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-1">
                            <span class="fs-11 text-secondary fw-medium">{{ $kategoria->ushtrimet_count }} ushtrime</span>
                            <span class="fs-11 text-secondary">{{ $kategoria->programet->pluck('emri_programit')->join(', ') ?: 'Pa program' }}</span>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card border-0 rounded-3 mb-4">
                    <div class="card-body p-5 text-center">
                        <i class="material-symbols-outlined fs-48 text-secondary mb-3 d-block">category</i>
                        <p class="text-secondary mb-3">
                            {{ $filterProgId ? 'Nuk ka kategori të lidhura me këtë program.' : 'Nuk ka kategori ende.' }}
                        </p>
                        <button wire:click="openKatModal" class="btn btn-primary rounded-3">
                            <i class="ri-add-line me-1"></i> Shto kategori
                        </button>
                    </div>
                </div>
            </div>
        @endforelse
    </div>

    {{-- ═══════════════════════════════════════
         3. USHTRIMET
    ════════════════════════════════════════ --}}
    <div class="card bg-white border-0 rounded-3 mb-4">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <h5 class="mb-0 fw-semibold">Ushtrimet</h5>
                    @if($filterKatId)
                        @php $katAktive = $kategorite->firstWhere('id', $filterKatId); @endphp
                        @if($katAktive)
                            <span class="badge bg-primary bg-opacity-15 text-primary rounded-pill px-3 py-2 fs-13">
                                {{ $katAktive->emri }}
                                <button wire:click="filtroKat(null)"
                                        class="border-0 bg-transparent p-0 ms-1 lh-1 text-primary"
                                        title="Hiq filtrin">
                                    <i class="material-symbols-outlined fs-14" style="vertical-align:middle">close</i>
                                </button>
                            </span>
                        @endif
                    @endif
                </div>
                <button wire:click="openUshModal"
                        class="btn btn-outline-primary py-1 px-4 fs-14 fw-medium rounded-3 hover-bg">
                    <i class="ri-add-line"></i> Shto Ushtrim
                </button>
            </div>

            <div class="default-table-area">
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Emri</th>
                            <th scope="col">Kategoritë</th>
                            <th scope="col">Përshkrimi</th>
                            <th scope="col">Njësia</th>
                            <th scope="col">Action</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($ushtrimet as $ushtrimi)
                            <tr>
                                <td class="text-secondary fs-13">{{ $ushtrimet->firstItem() + $loop->index }}</td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <i class="material-symbols-outlined fs-20 text-primary">fitness_center</i>
                                        <span class="fw-medium fs-14">{{ $ushtrimi->emri }}</span>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex flex-wrap gap-1">
                                        @forelse($ushtrimi->kategorite as $k)
                                            @php
                                                $colors = ['primary','danger','success','warning','info'];
                                                $color  = $colors[$loop->index % count($colors)];
                                            @endphp
                                            <span class="badge border border-{{ $color }} border-opacity-25 bg-{{ $color }} bg-opacity-10 rounded-pill px-2 py-1 fs-12 fw-bold"
                                                  style="color: var(--bs-{{ $color }}) !important;">
                                                {{ $k->emri }}
                                            </span>
                                        @empty
                                            <span class="text-secondary fs-13">—</span>
                                        @endforelse
                                    </div>
                                </td>
                                <td class="text-secondary fs-13">{{ $ushtrimi->pershkrimi ?: '—' }}</td>
                                <td class="text-secondary fs-13">{{ $ushtrimi->njesia?->emri ?? '—' }}</td>
                                <td>
                                    <div class="d-flex align-items-center gap-1">
                                        <button wire:click="editUsh({{ $ushtrimi->id }})"
                                                class="ps-0 border-0 bg-transparent lh-1 position-relative top-2">
                                            <i class="material-symbols-outlined fs-16 text-body">edit</i>
                                        </button>
                                        <button wire:click="deleteUsh({{ $ushtrimi->id }})"
                                                wire:confirm="Fshij ushtrimin '{{ $ushtrimi->emri }}'?"
                                                class="ps-0 border-0 bg-transparent lh-1 position-relative top-2">
                                            <i class="material-symbols-outlined fs-16 text-danger">delete</i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-secondary">
                                    <i class="material-symbols-outlined fs-48 d-block mb-2">fitness_center</i>
                                    {{ $filterKatId ? 'Nuk ka ushtrime për këtë kategori.' : 'Nuk ka ushtrime ende.' }}
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>

                @if($ushtrimet->hasPages())
                    <div class="d-flex justify-content-center justify-content-sm-between align-items-center text-center flex-wrap gap-2 p-4">
                        <span class="fs-12 fw-medium">
                            Duke shfaqur {{ $ushtrimet->firstItem() }}–{{ $ushtrimet->lastItem() }}
                            nga {{ $ushtrimet->total() }} rezultate
                        </span>
                        <nav aria-label="Pagination">
                            <ul class="pagination mb-0 justify-content-center">
                                <li class="page-item {{ $ushtrimet->onFirstPage() ? 'disabled' : '' }}">
                                    <button class="page-link icon" wire:click="previousPage" {{ $ushtrimet->onFirstPage() ? 'disabled' : '' }}>
                                        <i class="material-symbols-outlined">keyboard_arrow_left</i>
                                    </button>
                                </li>
                                @foreach($ushtrimet->getUrlRange(1, $ushtrimet->lastPage()) as $page => $url)
                                    <li class="page-item {{ $page == $ushtrimet->currentPage() ? 'active' : '' }}">
                                        <button class="page-link" wire:click="gotoPage({{ $page }})">{{ $page }}</button>
                                    </li>
                                @endforeach
                                <li class="page-item {{ !$ushtrimet->hasMorePages() ? 'disabled' : '' }}">
                                    <button class="page-link icon" wire:click="nextPage" {{ !$ushtrimet->hasMorePages() ? 'disabled' : '' }}>
                                        <i class="material-symbols-outlined">keyboard_arrow_right</i>
                                    </button>
                                </li>
                            </ul>
                        </nav>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- ═══════════════════════════════════════
         MODAL — PROGRAMI
    ════════════════════════════════════════ --}}
    @if($showProgModal)
        <div class="modal fade show d-block" tabindex="-1" style="background:rgba(0,0,0,.45)">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 rounded-3 shadow">
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-semibold">
                            {{ $editingProgId ? 'Edito Programin' : 'Shto Program të Ri' }}
                        </h5>
                        <button wire:click="$set('showProgModal', false)" class="btn-close" type="button"></button>
                    </div>
                    <div class="modal-body pt-3">
                        <label class="form-label fw-medium">Emri i Programit <span class="text-danger">*</span></label>
                        <input wire:model="prog_emri" type="text"
                               class="form-control rounded-2 @error('prog_emri') is-invalid @enderror"
                               placeholder="p.sh. PPL, PPL-UL, Anterior/Posterior...">
                        @error('prog_emri') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="modal-footer border-0 pt-2">
                        <button wire:click="$set('showProgModal', false)" class="btn btn-outline-secondary rounded-2">Anulo</button>
                        <button wire:click="saveProg" class="btn btn-primary rounded-2">
                            <span wire:loading wire:target="saveProg" class="spinner-border spinner-border-sm me-1"></span>
                            {{ $editingProgId ? 'Ruaj Ndryshimet' : 'Shto Programin' }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- ═══════════════════════════════════════
         MODAL — KATEGORIA
    ════════════════════════════════════════ --}}
    @if($showKatModal)
        <div class="modal fade show d-block" tabindex="-1" style="background:rgba(0,0,0,.45)">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 rounded-3 shadow">
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-semibold">
                            {{ $editingKatId ? 'Edito Kategorinë' : 'Shto Kategori të Re' }}
                        </h5>
                        <button wire:click="$set('showKatModal', false)" class="btn-close" type="button"></button>
                    </div>
                    <div class="modal-body pt-3">
                        <div class="mb-3">
                            <label class="form-label fw-medium">Emri <span class="text-danger">*</span></label>
                            <input wire:model="kat_emri" type="text"
                                   class="form-control rounded-2 @error('kat_emri') is-invalid @enderror"
                                   placeholder="p.sh. Push, Pull, Legs...">
                            @error('kat_emri') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-medium">Përshkrimi</label>
                            <textarea wire:model="kat_pershkrimi" rows="3"
                                      class="form-control rounded-2"
                                      placeholder="Përshkrim i shkurtër..."></textarea>
                        </div>
                        <div class="mb-1">
                            <label class="form-label fw-medium d-block mb-2">Programet ku bën pjesë</label>
                            <div class="d-flex flex-wrap gap-2">
                                @foreach($programet as $prog)
                                    <div class="form-check m-0 d-flex align-items-center gap-2">
                                        <input class="form-check-input mt-0" type="checkbox"
                                               wire:model="programetEZgjedhura"
                                               value="{{ $prog->id }}" id="prog_{{ $prog->id }}">
                                        <label class="badge border border-primary bg-primary bg-opacity-10 text-primary rounded-pill px-2 py-1 fs-13 fw-semibold m-0"
                                               style="cursor:pointer" for="prog_{{ $prog->id }}">
                                            {{ $prog->emri_programit }}
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-2">
                        <button wire:click="$set('showKatModal', false)" class="btn btn-outline-secondary rounded-2">Anulo</button>
                        <button wire:click="saveKat" class="btn btn-primary rounded-2">
                            <span wire:loading wire:target="saveKat" class="spinner-border spinner-border-sm me-1"></span>
                            {{ $editingKatId ? 'Ruaj Ndryshimet' : 'Shto Kategorinë' }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- ═══════════════════════════════════════
         MODAL — USHTRIMI
    ════════════════════════════════════════ --}}
    @if($showUshModal)
        <div class="modal fade show d-block" tabindex="-1" style="background:rgba(0,0,0,.45)">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 rounded-3 shadow">
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-semibold">
                            {{ $editingUshId ? 'Edito Ushtrimin' : 'Shto Ushtrim të Ri' }}
                        </h5>
                        <button wire:click="$set('showUshModal', false)" class="btn-close" type="button"></button>
                    </div>
                    <div class="modal-body pt-3">
                        <div class="mb-3">
                            <label class="form-label fw-medium">Emri <span class="text-danger">*</span></label>
                            <input wire:model="ush_emri" type="text"
                                   class="form-control rounded-2 @error('ush_emri') is-invalid @enderror"
                                   placeholder="p.sh. Lat Pulldown, Romanian Deadlift...">
                            @error('ush_emri') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-medium">Përshkrimi</label>
                            <textarea wire:model="ush_pershkrimi" rows="2"
                                      class="form-control rounded-2"
                                      placeholder="Përshkrim i shkurtër..."></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-medium">Njësia Matëse <span class="text-danger">*</span></label>
                            <select wire:model="id_njesia_matese" class="form-select rounded-2 @error('id_njesia_matese') is-invalid @enderror">
                                <option value="">Zgjidh njësinë...</option>
                                @foreach($njesia_matese as $njesia)
                                    <option value="{{ $njesia->id }}">{{ $njesia->emri }} ({{ $njesia->shkurtimi }})</option>
                                @endforeach
                            </select>
                            @error('id_njesia_matese') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-medium">Pjesa e Trupit <span class="text-danger">*</span></label>
                            <select wire:model="id_pjesa_trupit" class="form-select rounded-2 @error('id_pjesa_trupit') is-invalid @enderror">
                                <option value="">Zgjidh pjesën e trupit...</option>
                                @foreach($pjeset_trupit as $pjesa)
                                    <option value="{{ $pjesa->id }}">{{ ucfirst($pjesa->emri) }}</option>
                                @endforeach
                            </select>
                            @error('id_pjesa_trupit') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-1">
                            <label class="form-label fw-medium d-block mb-2">Kategoritë</label>
                            <div class="d-flex flex-wrap gap-2">
                                @foreach($kategorite as $k)
                                    @php
                                        $colors = ['primary','danger','success','warning','info'];
                                        $color  = $colors[$loop->index % count($colors)];
                                    @endphp
                                    <div class="form-check m-0 d-flex align-items-center gap-2">
                                        <input class="form-check-input mt-0" type="checkbox"
                                               wire:model="kategoritEZgjedhura"
                                               value="{{ $k->id }}" id="kat_{{ $k->id }}">
                                        <label class="badge border border-{{ $color }} bg-{{ $color }} bg-opacity-10 text-{{ $color }} rounded-pill px-2 py-1 fs-13 fw-semibold m-0"
                                               style="cursor:pointer; display: inline-block; line-height: 1.2; color: var(--bs-{{ $color }}) !important;"
                                               for="kat_{{ $k->id }}">
                                            {{ $k->emri }}
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-2">
                        <button wire:click="$set('showUshModal', false)" class="btn btn-outline-secondary rounded-2">Anulo</button>
                        <button wire:click="saveUsh" class="btn btn-primary rounded-2">
                            <span wire:loading wire:target="saveUsh" class="spinner-border spinner-border-sm me-1"></span>
                            {{ $editingUshId ? 'Ruaj Ndryshimet' : 'Shto Ushtrimin' }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
