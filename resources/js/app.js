import ApexCharts from 'apexcharts';
import './bootstrap';
import 'flowbite';

if (localStorage.getItem('color-theme') === 'dark' || (!('color-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
    document.documentElement.classList.add('dark');
} else {
    document.documentElement.classList.remove('dark')
}


var themeToggleDarkIcon = document.getElementById('theme-toggle-dark-icon');
var themeToggleLightIcon = document.getElementById('theme-toggle-light-icon');

// Change the icons inside the button based on previous settings
if (localStorage.getItem('color-theme') === 'dark' || (!('color-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
    themeToggleLightIcon.classList.remove('hidden');
} else {
    themeToggleDarkIcon.classList.remove('hidden');
}

var themeToggleBtn = document.getElementById('theme-toggle');

themeToggleBtn.addEventListener('click', function () {

    // toggle icons inside button
    themeToggleDarkIcon.classList.toggle('hidden');
    themeToggleLightIcon.classList.toggle('hidden');

    // if set via local storage previously
    if (localStorage.getItem('color-theme')) {
        if (localStorage.getItem('color-theme') === 'light') {
            document.documentElement.classList.add('dark');
            localStorage.setItem('color-theme', 'dark');
        } else {
            document.documentElement.classList.remove('dark');
            localStorage.setItem('color-theme', 'light');
        }

        // if NOT set via local storage previously
    } else {
        if (document.documentElement.classList.contains('dark')) {
            document.documentElement.classList.remove('dark');
            localStorage.setItem('color-theme', 'light');
        } else {
            document.documentElement.classList.add('dark');
            localStorage.setItem('color-theme', 'dark');
        }
    }
});

const fetchChartData = async () => {
    try {
        const response = await fetch('/api/product-category-percentage'); // replace with your actual API route
        const data = await response.json();

        const series = data.map(item => item.percentage);
        const labels = data.map(item => item.category);
        const colors = [
            "#3B82F6",
            "#10B981",
            "#F59E0B",
            "#6366F1",
            "#EC4899",
            "#14B8A6",
            "#8B5CF6",
            "#F43F5E",
            "#22D3EE",
            "#A855F7"
        ];


        return {
            series: series,
            colors: colors.slice(0, series.length),
            chart: {
                height: 420,
                width: "100%",
                type: "polarArea",
            },
            stroke: {
                colors: ["white"],
                // lineCap: "",
            },
            plotOptions: {
                pie: {
                    labels: {
                        show: true,
                    },
                    size: "100%",
                    dataLabels: {
                        offset: -25
                    }
                },
            },
            labels: labels,
            dataLabels: {
                enabled: true,
                style: {
                    fontFamily: "Inter, sans-serif",
                },
            },
            legend: {
                position: "bottom",
                fontFamily: "Inter, sans-serif",
            },
            yaxis: {
                labels: {
                    formatter: value => `${value}%`,
                },
            },
            xaxis: {
                labels: {
                    formatter: value => `${value}%`,
                },
                axisTicks: {
                    show: false,
                },
                axisBorder: {
                    show: false,
                },
            },
        };
    } catch (error) {
        console.error("Error fetching chart data:", error);
        return null;
    }
};

(async () => {
    const options = await fetchChartData();
    if (!options) return;

    if (document.getElementById("pie-chart") && typeof ApexCharts !== 'undefined') {
        const chart = new ApexCharts(document.getElementById("pie-chart"), options);
        chart.render();
    }
})();

