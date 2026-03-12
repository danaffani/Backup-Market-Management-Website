@extends('dashboard.layouts.app')

@section('content')
<div class="container flex flex-col items-center">
    <h1 class="text-2xl font-semibold mb-6">{{ $chartTitle }}</h1>
    <canvas id="dynamicChart" class="bg-white bg-opacity-70 p-4 rounded-lg"></canvas>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var ctx = document.getElementById('dynamicChart').getContext('2d');
        var chartData = @json($chartData);
        var colors = @json($colors);

        var labels = chartData.map(data => data.label);
        var data = chartData.map(data => data.value);

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: '{{ $chartLabel }}',
                    data: data,
                    backgroundColor: colors,
                    borderColor: colors.map(color => {
                        // Darken the border color a bit
                        var colorObj = new Option().style;
                        colorObj.color = color;
                        var hex = colorObj.color;
                        var darken = hex.replace(/^#/, '').match(/.{2}/g).map(x => (parseInt(x, 16) * 0.8 | 0).toString(16).padStart(2, '0')).join('');
                        return `#${darken}`;
                    }),
                    borderWidth: 1
                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            color: '#030712', // Dark color for Y-axis labels
                            font: {
                                size: 14, // Larger font size
                                weight: 'bold' // Bolder font weight
                            }
                        },
                        title: {
                            display: true,
                            text: '{{ $chartLabel }}',
                            color: '#030712', // Dark color for Y-axis title
                            font: {
                                size: 16, // Larger font size for title
                                weight: 'bold' // Bolder font weight for title
                            }
                        }
                    },
                    x: {
                        ticks: {
                            color: '#030712', // Dark color for X-axis labels
                            font: {
                                size: 14, // Larger font size
                                weight: 'bold' // Bolder font weight
                            }
                        },
                        title: {
                            display: true,
                            text: 'Pasar',
                            color: '#030712', // Dark color for X-axis title
                            font: {
                                size: 16, // Larger font size for title
                                weight: 'bold' // Bolder font weight for title
                            }
                        }
                    }
                },
                plugins: {
                    legend: {
                        labels: {
                            color: '#030712', // Dark color for legend labels
                            font: {
                                size: 16, // Larger font size
                                weight: 'bold' // Bolder font weight
                            }
                        }
                    }
                }
            }
        });
    });
</script>
@endsection
