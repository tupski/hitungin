<x-admin-layout>
    <x-slot name="title">Dashboard</x-slot>

    <!-- Statistics Widgets -->
    <div class="row row-deck row-cards mb-3">
        <x-admin.widget
            title="Total Pengunjung"
            :value="number_format($totalVisitor)"
            icon="users"
            color="blue"
            change="+0%"
            changeType="neutral"
        />

        <x-admin.widget
            title="Total Kalkulator"
            :value="number_format($totalKalkulator)"
            icon="calculator"
            color="green"
        />

        <x-admin.widget
            title="Total Artikel"
            :value="number_format($totalArtikel)"
            icon="article"
            color="yellow"
        />

        <x-admin.widget
            title="Total Kategori"
            :value="number_format($totalKategori)"
            icon="category"
            color="purple"
        />
    </div>

    <!-- Charts Row -->
    <div class="row row-deck row-cards mb-3">
        <!-- Daily Visitor Chart -->
        <div class="col-lg-8">
            <x-admin.card title="Pengunjung Harian (7 Hari Terakhir)">
                <x-admin.chart id="chart-visitors" :height="300">
                    const chartVisitors = new ApexCharts(document.getElementById('chart-visitors'), {
                        chart: {
                            type: 'line',
                            height: 300,
                            toolbar: {
                                show: false
                            }
                        },
                        series: [{
                            name: 'Pengunjung',
                            data: [0, 0, 0, 0, 0, 0, 0] // Placeholder data
                        }],
                        xaxis: {
                            categories: [
                                '{{ now()->subDays(6)->format("d M") }}',
                                '{{ now()->subDays(5)->format("d M") }}',
                                '{{ now()->subDays(4)->format("d M") }}',
                                '{{ now()->subDays(3)->format("d M") }}',
                                '{{ now()->subDays(2)->format("d M") }}',
                                '{{ now()->subDays(1)->format("d M") }}',
                                '{{ now()->format("d M") }}'
                            ]
                        },
                        colors: ['#206bc4'],
                        stroke: {
                            curve: 'smooth',
                            width: 3
                        },
                        markers: {
                            size: 5
                        }
                    });
                    chartVisitors.render();
                </x-admin.chart>
            </x-admin.card>
        </div>

        <!-- Calculator Usage by Category -->
        <div class="col-lg-4">
            <x-admin.card title="Kalkulator per Kategori">
                <x-admin.chart id="chart-calculator-category" :height="300">
                    const chartCategory = new ApexCharts(document.getElementById('chart-calculator-category'), {
                        chart: {
                            type: 'donut',
                            height: 300
                        },
                        series: [
                            @foreach($kalkulatorByKategori as $kategori)
                            {{ $kategori->kalkulator_count }},
                            @endforeach
                        ],
                        labels: [
                            @foreach($kalkulatorByKategori as $kategori)
                            '{{ $kategori->nama }}',
                            @endforeach
                        ],
                        colors: ['#206bc4', '#4299e1', '#10b981', '#f59e0b'],
                        legend: {
                            position: 'bottom'
                        }
                    });
                    chartCategory.render();
                </x-admin.chart>
            </x-admin.card>
        </div>
    </div>

    <!-- Data Tables Row -->
    <div class="row row-deck row-cards">
        <!-- Popular Calculators -->
        <div class="col-lg-6">
            <x-admin.card title="Kalkulator Populer">
                <x-slot name="actions">
                    <a href="{{ route('admin.kalkulator.index') }}" class="btn btn-sm btn-primary">
                        Lihat Semua
                    </a>
                </x-slot>

                <div class="list-group list-group-flush">
                    @forelse($popularKalkulator as $kalkulator)
                    <div class="list-group-item">
                        <div class="row align-items-center">
                            <div class="col-auto">
                                <span class="badge bg-blue-lt">{{ $kalkulator->kategori->nama }}</span>
                            </div>
                            <div class="col text-truncate">
                                <a href="#" class="text-reset d-block">{{ $kalkulator->nama }}</a>
                                <div class="d-block text-secondary text-truncate mt-n1">
                                    {{ Str::limit($kalkulator->deskripsi_singkat, 60) }}
                                </div>
                            </div>
                            <div class="col-auto">
                                @if($kalkulator->unggulan)
                                <span class="badge bg-yellow">Unggulan</span>
                                @endif
                                @if($kalkulator->aktif)
                                <span class="badge bg-green">Aktif</span>
                                @else
                                <span class="badge bg-secondary">Nonaktif</span>
                                @endif
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="list-group-item text-center text-secondary">
                        Belum ada data kalkulator
                    </div>
                    @endforelse
                </div>
            </x-admin.card>
        </div>

        <!-- Recent Articles -->
        <div class="col-lg-6">
            <x-admin.card title="Artikel Terbaru">
                <x-slot name="actions">
                    <a href="{{ route('admin.artikel.index') }}" class="btn btn-sm btn-primary">
                        Lihat Semua
                    </a>
                </x-slot>

                <div class="list-group list-group-flush">
                    @forelse($recentArtikel as $artikel)
                    <div class="list-group-item">
                        <div class="row align-items-center">
                            <div class="col text-truncate">
                                <a href="#" class="text-reset d-block">{{ $artikel->judul }}</a>
                                <div class="d-block text-secondary text-truncate mt-n1">
                                    {{ $artikel->published_at ? $artikel->published_at->format('d M Y') : '-' }}
                                </div>
                            </div>
                            <div class="col-auto">
                                @if($artikel->status === 'published')
                                <span class="badge bg-green">Published</span>
                                @else
                                <span class="badge bg-secondary">Draft</span>
                                @endif
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="list-group-item text-center text-secondary">
                        Belum ada artikel yang dipublikasikan
                    </div>
                    @endforelse
                </div>
            </x-admin.card>
        </div>
    </div>
</x-admin-layout>
