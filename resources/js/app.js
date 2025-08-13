import ApexCharts from 'apexcharts';
import './bootstrap';
import 'flowbite';

const themeToggleInput = document.getElementById('toggle');

function setTheme(isDark) {
    if (isDark) {
        document.documentElement.classList.add('dark');
        localStorage.setItem('color-theme', 'dark');
    } else {
        document.documentElement.classList.remove('dark');
        localStorage.setItem('color-theme', 'light');
    }
}

// Load saved theme and set toggle correctly (checked = light mode)
if (localStorage.getItem('color-theme') === 'dark' ||
    (!('color-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
    themeToggleInput.checked = false; // dark mode = unchecked
    setTheme(true);
} else {
    themeToggleInput.checked = true; // light mode = checked
    setTheme(false);
}

// Toggle theme on input change
themeToggleInput.addEventListener('change', function () {
    setTheme(!this.checked); // checked = light mode → so invert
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

