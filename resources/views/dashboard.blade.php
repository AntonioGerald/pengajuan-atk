<x-app-layout>
    @section('title', 'Dashboard')
    <x-slot name="header">
        <h2 class="fw-semibold fs-4 text-dark m-0">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <style>
        :root{ 
            --color-main: #ffffff; /* primary */
            --color-secondary: #16b3ac; /* secondary */
            --color-accent: #d1dc05; /* accent */
            --text-dark: #0b2230;
        }
        .logo-strip img{ max-height: 60px; object-fit: contain; }
        .logo-strip{ gap: 24px; }

        .role-badge{
            display: inline-flex;
            align-items: center;
            gap: .35rem;
            padding: .15rem .55rem;
            border-radius: 999px;
            font-size: .75rem;
            background: rgba(22,179,172,.08);
            color: var(--color-secondary);
        }

        .btn-icon svg{
            width: 16px;
            height: 16px;
            margin-right: .35rem;
        }

        .summary-cards{
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 1rem;
            margin-top: 1.5rem;
            margin-bottom: 0.75rem;
        }

        .summary-card{
            border-radius: .75rem;
            border: 1px solid rgba(15, 23, 42, .06);
            padding: .9rem 1rem;
            background: #f8fafc;
        }

        .summary-card-title{
            font-size: .8rem;
            text-transform: uppercase;
            letter-spacing: .06em;
            color: #64748b;
            margin-bottom: .25rem;
        }

        .summary-card-value{
            font-size: 1.3rem;
            font-weight: 600;
            color: var(--text-dark);
        }

        .summary-card-sub{
            font-size: .75rem;
            color: #94a3b8;
        }

        .role-summary-text{
            font-size: .8rem;
            color: #64748b;
            margin-top: .25rem;
        }

        .empty-state{
            border-radius: .75rem;
            border: 1px dashed rgba(148,163,184,.6);
            background: #f8fafc;
            padding: 1rem 1.25rem;
            margin-top: 1.5rem;
            display: flex;
            gap: .75rem;
            align-items: flex-start;
        }

        .empty-state-icon{
            width: 32px;
            height: 32px;
            flex-shrink: 0;
            color: var(--color-secondary);
        }

        .empty-state-title{
            font-weight: 600;
            margin-bottom: .15rem;
        }

        .empty-state-text{
            font-size: .85rem;
            color: #64748b;
            margin-bottom: .5rem;
        }

        .badge-predikat{
            display: inline-flex;
            align-items: center;
            padding: .15rem .5rem;
            border-radius: 999px;
            font-size: .7rem;
            font-weight: 600;
        }

        .badge-k1{ background: rgba(16,185,129,.12); color: #047857; }
        .badge-k2{ background: rgba(59,130,246,.12); color: #1d4ed8; }
        .badge-k3{ background: rgba(234,179,8,.16); color: #92400e; }
        .badge-k4{ background: rgba(239,68,68,.12); color: #b91c1c; }

        .chart-card {
            border-radius: .75rem;
            border: 1px solid rgba(15, 23, 42, .06);
            padding: .75rem 1rem;
            background: #ffffff;
            margin-top: 1.25rem;
        }
        .chart-card-title {
            font-size: .8rem;
            text-transform: uppercase;
            letter-spacing: .06em;
            color: #64748b;
            margin-bottom: .5rem;
        }

        @media (max-width: 767.98px){
            .summary-cards{
                grid-template-columns: repeat(1, minmax(0, 1fr));
            }
        }
    </style>

    <!-- Logo strip -->
    <div class="py-4">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-center align-items-center logo-strip text-center">
                <img src="{{ asset('assets_images/Logo Kemenkes BKK Bengkulu.png') }}" alt="Logo Kemenkes BKK Bengkulu">
                <img src="{{ asset('assets_images/Logo Karantina Kesehatan.png') }}" alt="Logo Karantina Kesehatan">
                <img src="{{ asset('assets_images/Logo BKK BKL.png') }}" alt="Logo BKK Bengkulu">
            </div>
        </div>
    </div>

    <div class="py-5" style="background: var(--color-main); color: var(--text-dark);">
        <div class="container">
            <div class="bg-white border rounded shadow-sm">
                <div class="accent-bar"></div>
                <div class="p-4 p-md-5">

                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <h4 class="mt-2 text-dark mb-0">
                            Selamat datang, <span class="fw-bold">{{ auth()->user()->name }}</span>!
                        </h4>
                        <div class="role-badge ms-3 mt-1">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="7" r="4" />
                                <path d="M5.5 21a6.5 6.5 0 0 1 13 0Z" />
                            </svg>
                            <span>
                                @php
                                    $roleLabel = match(auth()->user()->role) {
                                        'admin' => 'Admin',
                                        'operator' => 'Operator',
                                        'ketua' => 'Ketua',
                                        'kepala' => 'Kepala',
                                        default => 'User',
                                    };
                                @endphp
                                {{ $roleLabel }}
                            </span>
                        </div>
                    </div>

                    @if (session('status'))
                        <div class="alert alert-success mb-2" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif

                    @if (session('success'))
                        <div class="alert alert-success mb-2" role="alert">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="summary-cards">
                        @if(auth()->user()->role === 'user')
                            <div class="summary-card">
                                <div class="summary-card-title">Menu</div>
                                <div class="summary-card-value">Pengajuan ATK</div>
                                <div class="summary-card-sub">Buat dan pantau status pengajuan ATK Anda.</div>
                                <a href="{{ route('atk-requests.index') }}" class="btn btn-sm btn-secondary-brand btn-icon mt-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M3 3v18h18" />
                                        <path d="M7 14l4-4 4 4 4-6" />
                                    </svg>
                                    Buka Pengajuan
                                </a>
                            </div>
                        @endif

                        @if(auth()->user()->role === 'ketua')
                            <div class="summary-card">
                                <div class="summary-card-title">Menu</div>
                                <div class="summary-card-value">Approval Ketua</div>
                                <div class="summary-card-sub">Review, approve, atau reject pengajuan tim.</div>
                                <a href="{{ route('ketua.atk-requests.index') }}" class="btn btn-sm btn-secondary-brand btn-icon mt-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M3 3v18h18" />
                                        <path d="M7 14l4-4 4 4 4-6" />
                                    </svg>
                                    Buka Approval
                                </a>
                            </div>
                        @endif

                        @if(auth()->user()->role === 'operator')
                            <div class="summary-card">
                                <div class="summary-card-title">Menu</div>
                                <div class="summary-card-value">Proses Operator</div>
                                <div class="summary-card-sub">Proses pengajuan dan catat pergerakan stok.</div>
                                <a href="{{ route('operator.atk-requests.index') }}" class="btn btn-sm btn-secondary-brand btn-icon mt-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M3 3v18h18" />
                                        <path d="M7 14l4-4 4 4 4-6" />
                                    </svg>
                                    Buka Proses
                                </a>
                            </div>
                        @endif

                        @if(auth()->user()->role === 'admin')
                            <div class="summary-card">
                                <div class="summary-card-title">Menu</div>
                                <div class="summary-card-value">Master Items</div>
                                <div class="summary-card-sub">Kelola master barang ATK dan stok.</div>
                                <a href="{{ route('admin.atk-items.index') }}" class="btn btn-sm btn-secondary-brand btn-icon mt-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M3 3v18h18" />
                                        <path d="M7 14l4-4 4 4 4-6" />
                                    </svg>
                                    Buka Master
                                </a>
                            </div>
                        @endif
                    </div>

                    <div class="chart-card">
                        <div class="chart-card-title">Stok Barang</div>

                        <div class="table-responsive">
                            <table class="table table-sm table-hover align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th style="width: 70px;">Gambar</th>
                                        <th>Nama Barang</th>
                                        <th class="text-end" style="width: 120px;">Stok</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse(($items ?? collect()) as $i => $item)
                                        <tr>
                                            <td>
                                                @php
                                                    $src = null;
                                                    if (!empty($item->image_path)) {
                                                        $path = (string) $item->image_path;
                                                        if (preg_match('/^https?:\/\//i', $path)) {
                                                            $src = $path;
                                                        } elseif (str_starts_with($path, '/')) {
                                                            $src = $path;
                                                        } elseif (str_starts_with($path, 'assets_images/')) {
                                                            $src = asset($path);
                                                        } else {
                                                            $src = \Illuminate\Support\Facades\Storage::url($path);
                                                        }
                                                    }
                                                @endphp

                                                @if ($src)
                                                    <img src="{{ $src }}" alt="{{ $item->nama }}" style="width:40px;height:40px;object-fit:cover;border-radius:8px;">
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td>{{ $item->nama }}</td>
                                            <td class="text-end">{{ $item->stok }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="text-center text-muted">Belum ada data stok barang.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('logout') }}" class="mt-4">
                        @csrf
                        <button type="submit" class="btn btn-outline-secondary">
                            Logout
                        </button>
                    </form>

                </div>
            </div>
        </div>
    </div>

</x-app-layout>
