/*
----------------------------------------------
: Custom - Dashboard CRM js (Fixed Version) :
----------------------------------------------
*/
"use strict";

$(document).ready(function () {

    /* ---------- Helper Function For Charts ---------- */
    function renderChart(selector, options) {
        var el = document.querySelector(selector);
        if (!el) return;
        var chart = new ApexCharts(el, options);
        chart.render();
    }

    /* ---------- Apex Line Chart ---------- */
    var lineOptions = {
        chart: {
            height: 250,
            type: 'area',
            toolbar: { show: false },
            zoom: {
                type: 'x',
                enabled: false,
                autoScaleYaxis: true
            }
        },
        dataLabels: { enabled: false },
        stroke: { curve: 'smooth' },
        colors: ['#0080ff', '#d4d8de'],
        series: [
            {
                name: 'Inward',
                data: [31, 40, 28, 51, 42, 109, 100]
            },
            {
                name: 'Outward',
                data: [11, 32, 45, 32, 34, 52, 41]
            }
        ],
        legend: { show: false },
        xaxis: {
            type: 'datetime',
            categories: [
                "2018-09-19T00:00:00",
                "2018-09-19T01:30:00",
                "2018-09-19T02:30:00",
                "2018-09-19T03:30:00",
                "2018-09-19T04:30:00",
                "2018-09-19T05:30:00",
                "2018-09-19T06:30:00"
            ],
            axisBorder: { show: true, color: 'rgba(0,0,0,0.05)' },
            axisTicks: { show: true, color: 'rgba(0,0,0,0.05)' }
        },
        yaxis: {
            labels: { align: "center" },
            opposite: true
        },
        grid: {
            row: { colors: ['transparent', 'transparent'], opacity: .2 },
            borderColor: 'rgba(0,0,0,0.05)'
        },
        tooltip: {
            x: { format: 'dd/MM/yy HH:mm' }
        }
    };

    renderChart("#apex-line-chart", lineOptions);


    /* ---------- Apex Bar Chart ---------- */
    var barOptions = {
        chart: {
            height: 362,
            type: 'bar',
            toolbar: { show: false }
        },
        plotOptions: {
            bar: {
                horizontal: false,
                columnWidth: '25%',
                endingShape: 'rounded'
            }
        },
        dataLabels: { enabled: false },
        stroke: {
            show: true,
            width: 2,
            colors: ['transparent']
        },
        colors: ['#0080ff', '#d4d8de'],
        series: [
            {
                name: 'Net Profit',
                data: [44, 55, 57, 56, 61, 58]
            },
            {
                name: 'Revenue',
                data: [76, 85, 101, 98, 87, 105]
            }
        ],
        legend: { show: false },
        xaxis: {
            categories: ['Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul'],
            axisBorder: { show: true, color: 'rgba(0,0,0,0.05)' },
            axisTicks: { show: true, color: 'rgba(0,0,0,0.05)' }
        },
        yaxis: {
            labels: { align: "center" },
            opposite: true
        },
        grid: {
            row: { colors: ['transparent', 'transparent'], opacity: .2 },
            borderColor: 'rgba(0,0,0,0.05)'
        },
        fill: { opacity: 1 },
        tooltip: {
            y: {
                formatter: function (val) {
                    return "$ " + val + " thousands";
                }
            }
        }
    };

    renderChart("#apex-bar-chart", barOptions);


    /* ---------- Apex Pie Chart ---------- */
    var pieOptions = {
        chart: {
            type: 'donut',
            width: 180,
            height: 150
        },
        plotOptions: {
            pie: {
                donut: {
                    size: "85%"
                }
            }
        },
        dataLabels: { enabled: false },
        colors: ['#0080ff', '#d4d8de'],
        series: [60, 40],
        legend: { show: false }
    };

    renderChart("#apex-pie-chart", pieOptions);


    /* ---------- Apex Radial Chart ---------- */
    var radialOptions = {
        chart: {
            height: 250,
            type: 'radialBar'
        },
        plotOptions: {
            radialBar: {
                dataLabels: {
                    name: {
                        fontSize: '18px',
                        fontFamily: 'Muli'
                    },
                    value: {
                        fontSize: '16px',
                        fontFamily: 'Muli'
                    },
                    total: {
                        show: true,
                        label: 'Total',
                        formatter: function () {
                            return 249;
                        }
                    }
                }
            }
        },
        colors: ['#0080ff', '#18d26b', '#ffa800', '#d4d8de'],
        series: [44, 55, 67, 83],
        labels: ['News', 'Media', 'Ads', 'Others']
    };

    renderChart("#apex-radial-chart", radialOptions);


    /* ---------- User Slider ---------- */
    if ($.fn.slick && $('.user-slider').length) {
        $('.user-slider').slick({
            autoplay: true,
            arrows: true,
            dots: false,
            infinite: true,
            adaptiveHeight: true,
            slidesToShow: 1,
            slidesToScroll: 1,
            prevArrow: '<i class="feather icon-chevron-left"></i>',
            nextArrow: '<i class="feather icon-chevron-right"></i>',
            rtl: true
        });
    }

});
