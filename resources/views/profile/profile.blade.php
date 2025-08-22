<x-layout title="Your Profile">
    <h1 class="text-5xl font-extrabold text-center my-6 text-transparent bg-gradient-to-r from-black to-gray-800 bg-clip-text">
        Your Profile
    </h1>

    @auth
        <!-- Profile Info -->
        <div class="mb-8">
            <h2 class="text-2xl font-semibold text-center text-gray-300">User Stats</h2>
            <div class="bg-gray-800 rounded-lg shadow-lg p-6">
                <ul class="space-y-4 text-gray-200">
                    <li class="flex justify-between items-center">
                        <span>Total Games</span>
                        <span class="font-semibold text-white">{{ $gamesCount }}</span>
                    </li>
                    <li class="flex justify-between items-center">
                        <span>Total Reviews</span>
                        <span class="font-semibold text-white">{{ $reviewsCount }}</span>
                    </li>
                    <li class="flex justify-between items-center">
                        <span>Favorite Games</span>
                        <span class="font-semibold text-white">{{ $favoriteGamesCount }}</span>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Graphs Section -->
        <div class="my-8 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-2 gap-8">

            <!-- Games Owned Graph -->
            <div class="w-full p-4 bg-gray-800 shadow-lg rounded-lg border border-gray-700">
                <h2 class="text-2xl font-semibold mb-4 text-center text-white">Games Owned</h2>
                <div id="gamesOwnedChart"></div>
            </div>

            <!-- Total Reviews Graph -->
            <div class="w-full p-4 bg-gray-800 shadow-lg rounded-lg border border-gray-700">
                <h2 class="text-2xl font-semibold mb-4 text-center text-white">Total Reviews</h2>
                <div id="reviewsChart"></div>
            </div>

            <!-- Favorite Games Graph -->
            <div class="w-full p-4 bg-gray-800 shadow-lg rounded-lg border border-gray-700">
                <h2 class="text-2xl font-semibold mb-4 text-center text-white">Favorite Games</h2>
                <div id="favoritesChart"></div>
            </div>

            <!-- Platform Distribution Graph -->
            <div class="w-full p-4 bg-gray-800 shadow-lg rounded-lg border border-gray-700">
                <h2 class="text-2xl font-semibold mb-4 text-center text-white">Platform Distribution</h2>
                <div id="platformPieChart"></div>
            </div>
        </div>

    @else
        <p class="text-center text-lg text-gray-500 mt-6">
            You need to 
            <a href="/login" class="text-blue-500 hover:text-blue-700">sign in</a> 
            to view your profile.
        </p>
    @endauth

    <!-- Add JavaScript for ApexCharts -->
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Game owned chart (Bar chart)
            var optionsGamesOwned = {
                chart: {
                    type: 'bar',
                    height: 350
                },
                series: [{
                    name: 'Games Owned',
                    data: [{{ $gamesCount }}], // User's owned games count
                }],
                xaxis: {
                    categories: ['Games'],
                },
                yaxis: {
                    title: {
                        text: 'Number of Games'
                    },
                    min: 0,
                },
                plotOptions: {
                    bar: {
                        borderRadius: 4,
                        horizontal: false,
                    }
                },
                theme: {
                    mode: 'light',
                    palette: 'palette1',
                    monochrome: {
                        enabled: true,
                        color: '#1E40AF',
                        shadeTo: 'light',
                        shadeIntensity: 0.65
                    }
                }
            };

            var chartGamesOwned = new ApexCharts(document.querySelector("#gamesOwnedChart"), optionsGamesOwned);
            chartGamesOwned.render();

            // Total Reviews chart (Single value chart)
            var optionsReviews = {
                chart: {
                    type: 'bar',
                    height: 350
                },
                series: [{
                    name: 'Reviews',
                    data: [{{ $reviewsCount }}], // User's total reviews count
                }],
                xaxis: {
                    categories: ['Total Reviews'],
                },
                yaxis: {
                    title: {
                        text: 'Number of Reviews'
                    },
                    min: 0,
                },
                plotOptions: {
                    bar: {
                        borderRadius: 4,
                        horizontal: false,
                    }
                },
                theme: {
                    mode: 'light',
                    palette: 'palette2',
                    monochrome: {
                        enabled: true,
                        color: '#FF6384',
                        shadeTo: 'light',
                        shadeIntensity: 0.65
                    }
                }
            };

            var chartReviews = new ApexCharts(document.querySelector("#reviewsChart"), optionsReviews);
            chartReviews.render();

            // Favorite Games chart (Single value chart)
            var optionsFavorites = {
                chart: {
                    type: 'bar',
                    height: 350
                },
                series: [{
                    name: 'Favorites',
                    data: [{{ $favoriteGamesCount }}], // User's favorite games count
                }],
                xaxis: {
                    categories: ['Favorite Games'],
                },
                yaxis: {
                    title: {
                        text: 'Number of Favorites'
                    },
                    min: 0,
                },
                plotOptions: {
                    bar: {
                        borderRadius: 4,
                        horizontal: false,
                    }
                },
                theme: {
                    mode: 'light',
                    palette: 'palette3',
                    monochrome: {
                        enabled: true,
                        color: '#FFCE56',
                        shadeTo: 'light',
                        shadeIntensity: 0.65
                    }
                }
            };

            var chartFavorites = new ApexCharts(document.querySelector("#favoritesChart"), optionsFavorites);
            chartFavorites.render();

            // Platform Distribution chart (Pie chart)
            var optionsPlatformDistribution = {
                chart: {
                    type: 'pie',
                    height: 500 // Increased the size of the pie chart
                },
                labels: @json($platformsCount->keys()), // Platform names
                series: @json($platformsCount->values()), // Platform distribution
                responsive: [{
                    breakpoint: 480,
                    options: {
                        chart: {
                            width: '100%'
                        },
                    },
                }],
                theme: {
                    mode: 'light',
                    palette: 'palette4'
                }
            };
            var chartPlatform = new ApexCharts(document.querySelector("#platformPieChart"), optionsPlatformDistribution);
            chartPlatform.render();
        });
    </script>
</x-layout>
