@extends('admin.layouts.app')

@section('title', 'Thống kê doanh thu')

@section('content')
<div class="space-y-6">
    {{-- Header & Filter --}}
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <h2 class="text-2xl font-bold text-gray-800">Báo cáo doanh thu</h2>
        
        <form action="{{ route('admin.revenue.index') }}" method="GET" class="flex items-center gap-2">
            <select name="range" onchange="this.form.submit()" class="border-gray-300 rounded-md shadow-sm focus:border-purple-500 focus:ring focus:ring-purple-200 focus:ring-opacity-50">
                <option value="7_days" {{ $range == '7_days' ? 'selected' : '' }}>7 ngày qua</option>
                <option value="30_days" {{ $range == '30_days' ? 'selected' : '' }}>30 ngày qua</option>
                <option value="year" {{ $range == 'year' ? 'selected' : '' }}>Năm nay</option>
            </select>
        </form>
    </div>

    {{-- Summary Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Total Revenue -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600">Tổng doanh thu</p>
                    <p class="text-2xl font-bold text-gray-800 mt-2">
                        {{ number_format($totalRevenue, 0, ',', '.') }}đ
                    </p>
                </div>
                <div class="bg-purple-100 p-3 rounded-lg">
                    <i class="fas fa-money-bill-wave w-8 h-8 text-purple-600"></i>
                </div>
            </div>
        </div>

        <!-- Total Orders -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600">Tổng đơn hàng</p>
                    <p class="text-2xl font-bold text-gray-800 mt-2">{{ $totalOrders }}</p>
                </div>
                <div class="bg-blue-100 p-3 rounded-lg">
                    <i class="fas fa-shopping-cart w-8 h-8 text-blue-600"></i>
                </div>
            </div>
        </div>

        <!-- Average Order Value -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600">Giá trị trung bình</p>
                    <p class="text-2xl font-bold text-gray-800 mt-2">
                        {{ number_format($averageOrderValue, 0, ',', '.') }}đ
                    </p>
                </div>
                <div class="bg-green-100 p-3 rounded-lg">
                    <i class="fas fa-chart-pie w-8 h-8 text-green-600"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Charts --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Revenue Chart -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4">Biểu đồ doanh thu</h3>
            <canvas id="revenueChart"></canvas>
        </div>

        <!-- Orders Chart -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4">Biểu đồ đơn hàng</h3>
            <canvas id="ordersChart"></canvas>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const chartData = @json($chartData);

    // Revenue Chart
    new Chart(document.getElementById('revenueChart'), {
        type: 'line',
        data: {
            labels: chartData.labels,
            datasets: [{
                label: 'Doanh thu (VNĐ)',
                data: chartData.revenues,
                borderColor: 'rgb(147, 51, 234)', // Purple-600
                backgroundColor: 'rgba(147, 51, 234, 0.1)',
                tension: 0.3,
                fill: true
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            let label = context.dataset.label || '';
                            if (label) {
                                label += ': ';
                            }
                            if (context.parsed.y !== null) {
                                label += new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND' }).format(context.parsed.y);
                            }
                            return label;
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return new Intl.NumberFormat('vi-VN', { notation: "compact", compactDisplay: "short" }).format(value) + 'đ';
                        }
                    }
                }
            }
        }
    });

    // Orders Chart
    new Chart(document.getElementById('ordersChart'), {
        type: 'bar',
        data: {
            labels: chartData.labels,
            datasets: [{
                label: 'Số đơn hàng',
                data: chartData.counts,
                backgroundColor: 'rgb(59, 130, 246)', // Blue-500
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });
</script>
@endpush
@endsection
