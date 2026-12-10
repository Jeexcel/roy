<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard Analytics') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    @if (session('error'))
                        <div class="mb-4 text-red-600">
                            {{ session('error') }}
                        </div>
                    @endif

                    <div class="py-12">
                        <div class="container">
                            <div class="row">
                                <div class="col-md-4 mb-4">
                                    <div class="card text-white bg-primary">
                                        <div class="card-body">
                                            <h5 class="card-title">Total Visitors</h5>
                                            <p class="card-text display-4">{{ $visitorData['total'] }}</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-4">
                                    <div class="card text-white bg-success">
                                        <div class="card-body">
                                            <h5 class="card-title">Unique Visitors</h5>
                                            <p class="card-text display-4">{{ $visitorData['unique'] }}</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-4">
                                    <div class="card text-white bg-info">
                                        <div class="card-body">
                                            <h5 class="card-title">Returning Visitors</h5>
                                            <p class="card-text display-4">{{ $visitorData['returning'] }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                    
                            <!-- Chart for visitor data -->
                            <div class="bg-light p-4 rounded-lg">
                                <canvas id="visitorChart" height="300"></canvas>
                            </div>
                    
                  <!--          <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mt-6">Articles and Visit Counts</h3>
                            <table class="table table-striped mt-4">
                                <thead class="thead-light">
                                    <tr>
                                        <th>Title</th>
                                        <th>Visit Count</th>
                                    </tr>
                                </thead>
                                <tbody>
                                 //   d@foreach ($articles as $article)
                                        <tr>
                                  //          <td> darticle[title] }}</td>
                                  //          <td>{ darticle[visit_count] }}</td>
                                        </tr>
                                //    d@endforeach
                                </tbody>
                            </table> -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Include Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const ctx = document.getElementById('visitorChart').getContext('2d');
            const visitorData = @json($visitorData['daily']); // Pass daily visitor data to JavaScript
            
            // Prepare labels and data
            const labels = Object.keys(visitorData).map(date => {
                // Format the date from YYYYMMDD to DD-MM
                const year = date.substring(0, 4);
                const month = date.substring(4, 6);
                const day = date.substring(6, 8);
                return `${day}-${month}`; // Format as DD-MM
            });
            const data = Object.values(visitorData);

            const visitorChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Daily Active Visitors',
                        data: data,
                        backgroundColor: 'rgba(75, 192, 192, 0.2)',
                        borderColor: 'rgba(75, 192, 192, 1)',
                        borderWidth: 1,
                        fill: true,
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        x: {
                            title: {
                                display: true,
                                text: 'Date (DD-MM)',
                            },
                        },
                        y: {
                            title: {
                                display: true,
                                text: 'Number of Visitors',
                            },
                            beginAtZero: true,
                        }
                    }
                }
            });
        });
    </script>
</x-app-layout>