<x-filament-panels::page>
    {{-- En-tête avec les statistiques générales --}}
    <div class="grid grid-cols-1 gap-4 md:grid-cols-3 mb-6">
        <x-filament::section>
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-medium">Total Produits</h2>
                    <p class="text-3xl font-bold">{{ $this->getTotalProducts() }}</p>
                </div>
                <x-heroicon-o-shopping-bag class="w-12 h-12 text-primary-500" />
            </div>
        </x-filament::section>

        <x-filament::section>
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-medium">Total Commandes</h2>
                    <p class="text-3xl font-bold">{{ $this->getTotalOrders() }}</p>
                </div>
                <x-heroicon-o-shopping-cart class="w-12 h-12 text-primary-500" />
            </div>
        </x-filament::section>

        <x-filament::section>
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-medium">Chiffre d'affaires</h2>
                    <p class="text-3xl font-bold">{{ number_format($this->getTotalRevenue(), 2) }} DT</p>
                </div>
                <x-heroicon-o-currency-dollar class="w-12 h-12 text-primary-500" />
            </div>
        </x-filament::section>

        <x-filament::section>
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-medium">Total Clients</h2>
                    <p class="text-3xl font-bold">{{ $this->getTotalCustomers() }}</p>
                </div>
                <x-heroicon-o-users class="w-12 h-12 text-primary-500" />
            </div>
        </x-filament::section>
    </div>

    {{-- Graphiques de tendance --}}
    <div class="grid grid-cols-1 gap-6 mb-6">
        <x-filament::section>
            <h2 class="text-xl font-semibold mb-4">Évolution des ventes des 6 derniers mois</h2>
            <div class="h-80" x-data="{
                labels: {{ json_encode(array_keys($this->getMonthlySales()['counts'])) }},
                orderValues: {{ json_encode(array_values($this->getMonthlySales()['counts'])) }},
                revenueValues: {{ json_encode(array_values($this->getMonthlySales()['revenue'])) }},
                init() {
                    const chart = new ApexCharts(this.$refs.chart, {
                        chart: {
                            type: 'area',
                            height: 350,
                            toolbar: {
                                show: false
                            }
                        },
                        series: [
                            {
                                name: 'Commandes',
                                data: this.orderValues
                            },
                            {
                                name: 'Revenus (DT)',
                                data: this.revenueValues
                            }
                        ],
                        xaxis: {
                            categories: this.labels
                        },
                        yaxis: [
                            {
                                title: {
                                    text: 'Nombre de commandes'
                                }
                            },
                            {
                                opposite: true,
                                title: {
                                    text: 'Revenus (DT)'
                                }
                            }
                        ],
                        colors: ['#3b82f6', '#10b981'],
                        stroke: {
                            curve: 'smooth'
                        },
                        dataLabels: {
                            enabled: false
                        },
                        tooltip: {
                            y: {
                                formatter: function (val) {
                                    return val
                                }
                            }
                        }
                    });
                    chart.render();
                }
            }">
                <div x-ref="chart"></div>
            </div>
        </x-filament::section>
    </div>

    {{-- Section commandes et statuts de paiement --}}
    <div class="grid grid-cols-1 gap-6 md:grid-cols-2 mb-6">
        <x-filament::section>
            <h2 class="text-xl font-semibold mb-4">Statut des paiements</h2>
            <div class="h-64" x-data="{
                labels: ['Commandes payées', 'Commandes non payées'],
                values: [{{ $this->getOrdersWithPayment() }}, {{ $this->getOrdersWithoutPayment() }}],
                init() {
                    const chart = new ApexCharts(this.$refs.chart, {
                        chart: {
                            type: 'pie',
                            height: 350
                        },
                        series: this.values,
                        labels: this.labels,
                        colors: ['#10b981', '#f97316'],
                        responsive: [{
                            breakpoint: 480,
                            options: {
                                chart: {
                                    width: 200
                                },
                                legend: {
                                    position: 'bottom'
                                }
                            }
                        }]
                    });
                    chart.render();
                }
            }">
                <div x-ref="chart"></div>
            </div>
        </x-filament::section>

        <x-filament::section>
            <h2 class="text-xl font-semibold mb-4">Méthodes de paiement</h2>
            <div class="h-64" x-data="{
                labels: {{ json_encode(array_map(function($method) {
                    return $method === 'cash' ? 'Paiement à la livraison' : 'Paiement en ligne';
                }, array_keys($this->getOrdersByPaymentMethod()))) }},
                values: {{ json_encode(array_values($this->getOrdersByPaymentMethod())) }},
                init() {
                    const chart = new ApexCharts(this.$refs.chart, {
                        chart: {
                            type: 'donut',
                            height: 350
                        },
                        series: this.values,
                        labels: this.labels,
                        colors: ['#8b5cf6', '#ec4899'],
                        dataLabels: {
                            enabled: true
                        },
                        responsive: [{
                            breakpoint: 480,
                            options: {
                                chart: {
                                    width: 200
                                },
                                legend: {
                                    position: 'bottom'
                                }
                            }
                        }]
                    });
                    chart.render();
                }
            }">
                <div x-ref="chart"></div>
            </div>
        </x-filament::section>
    </div>

    {{-- Ventes des 7 derniers jours --}}
    <div class="grid grid-cols-1 gap-6 mb-6">
        <x-filament::section>
            <h2 class="text-xl font-semibold mb-4">Ventes des 7 derniers jours</h2>
            <div class="h-80" x-data="{
                labels: {{ json_encode(array_keys($this->getDailySalesLastWeek()['counts'])) }},
                orderValues: {{ json_encode(array_values($this->getDailySalesLastWeek()['counts'])) }},
                revenueValues: {{ json_encode(array_values($this->getDailySalesLastWeek()['revenue'])) }},
                init() {
                    const chart = new ApexCharts(this.$refs.chart, {
                        chart: {
                            type: 'bar',
                            height: 350,
                            stacked: false,
                            toolbar: {
                                show: false
                            }
                        },
                        series: [
                            {
                                name: 'Commandes',
                                data: this.orderValues
                            },
                            {
                                name: 'Revenus (DT)',
                                data: this.revenueValues
                            }
                        ],
                        xaxis: {
                            categories: this.labels
                        },
                        yaxis: [
                            {
                                title: {
                                    text: 'Nombre de commandes'
                                }
                            },
                            {
                                opposite: true,
                                title: {
                                    text: 'Revenus (DT)'
                                }
                            }
                        ],
                        colors: ['#3b82f6', '#10b981'],
                        plotOptions: {
                            bar: {
                                horizontal: false,
                                columnWidth: '55%',
                                endingShape: 'rounded'
                            },
                        },
                        dataLabels: {
                            enabled: false
                        },
                        stroke: {
                            show: true,
                            width: 2,
                            colors: ['transparent']
                        },
                        fill: {
                            opacity: 1
                        },
                        tooltip: {
                            y: {
                                formatter: function (val, { seriesIndex }) {
                                    return seriesIndex === 1 ? val + ' DT' : val;
                                }
                            }
                        }
                    });
                    chart.render();
                }
            }">
                <div x-ref="chart"></div>
            </div>
        </x-filament::section>
    </div>

 

    {{-- Information supplémentaire --}}
    <div class="grid grid-cols-1 gap-6 md:grid-cols-3 mb-6">
        <x-filament::section>
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-semibold">Panier moyen</h2>
                <x-heroicon-o-shopping-bag class="w-8 h-8 text-primary-500" />
            </div>
            <div class="text-center">
                <p class="text-4xl font-bold text-primary-600">{{ number_format($this->getAverageOrderValue(), 2) }} DT</p>
            </div>
        </x-filament::section>

    
    </div>

    {{-- Ajouter cette section à votre page --}}
<div class="grid grid-cols-1 gap-6 mb-6">
    <x-filament::section>
        <h2 class="text-xl font-semibold mb-4">Top 10 des produits les plus vendus</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs uppercase bg-gray-50">
                    <tr>
                        <th class="px-6 py-3">Produit</th>
                        <th class="px-6 py-3 text-right">Prix unitaire</th>
                        <th class="px-6 py-3 text-right">Quantité vendue</th>
                        <th class="px-6 py-3 text-right">Chiffre d'affaires</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($this->getTopSellingProducts() as $product)
                    <tr class="bg-white border-b hover:bg-gray-50">
                        <td class="px-6 py-4 font-medium text-gray-900">{{ $product['name'] }}</td>
                        <td class="px-6 py-4 text-right">{{ number_format($product['price'], 2) }} DT</td>
                        <td class="px-6 py-4 text-right">{{ $product['total_quantity'] }}</td>
                        <td class="px-6 py-4 text-right">{{ number_format($product['total_revenue'], 2) }} DT</td>
                    </tr>
                    @endforeach
                    @if(count($this->getTopSellingProducts()) == 0)
                    <tr class="bg-white border-b">
                        <td colspan="4" class="px-6 py-4 text-center">Aucune donnée disponible</td>
                    </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </x-filament::section>
</div>
</x-filament-panels::page>


{{-- Inclure les scripts ApexCharts --}}
@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
@endpush