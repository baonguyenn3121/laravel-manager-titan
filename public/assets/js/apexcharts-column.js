(function () {
    "use strict";

    //Biểu đồ Coin trong game
    var options = {
        series: [
            {
                name: "Coin hiện có",
                data: [tkcmCoin],
            },
        ],
        chart: {
            type: "bar",
            height: 250,
            stacked: false,
            toolbar: {
                show: false,
            },
        },
        colors: ["#6c5ffc"],
        plotOptions: {
            bar: {
                horizontal: false,
                columnWidth: "50%",
                endingShape: "rounded",
            },
        },
        xaxis: {
            categories: ["Tình Kiếm Chi Mộng"],
            labels: {
                style: {
                    colors: "#8c9097",
                    fontSize: "11px",
                    fontWeight: 600,
                },
            },
        },
        yaxis: {
            labels: {
                formatter: function (val) {
                    return val.toLocaleString("vi-VN");
                },
                style: {
                    colors: "#8c9097",
                    fontSize: "11px",
                    fontWeight: 600,
                },
            },
        },
        tooltip: {
            y: {
                formatter: function (val) {
                    return val.toLocaleString("vi-VN") + " coin";
                },
            },
        },
        fill: {
            opacity: 1,
        },
        legend: {
            show: false,
        },
    };

    var chart = new ApexCharts(
        document.querySelector("#column-stacked-coin"),
        options
    );
    chart.render();

    //Biểu đồ Coin trong game
    var options = {
        series: [
            {
                name: "Coin đã chuyển",
                data: [transferCoin],
            },
        ],
        chart: {
            type: "bar",
            height: 250,
            stacked: false,
            toolbar: {
                show: false,
            },
        },
        colors: ["#6c5ffc"],
        plotOptions: {
            bar: {
                horizontal: false,
                columnWidth: "50%",
                endingShape: "rounded",
            },
        },
        xaxis: {
            categories: ["Tình Kiếm Chi Mộng"],
            labels: {
                style: {
                    colors: "#8c9097",
                    fontSize: "11px",
                    fontWeight: 600,
                },
            },
        },
        yaxis: {
            labels: {
                formatter: function (val) {
                    return val.toLocaleString("vi-VN");
                },
                style: {
                    colors: "#8c9097",
                    fontSize: "11px",
                    fontWeight: 600,
                },
            },
        },
        tooltip: {
            y: {
                formatter: function (val) {
                    return val.toLocaleString("vi-VN") + " coin";
                },
            },
        },
        fill: {
            opacity: 1,
        },
        legend: {
            show: false,
        },
    };

    var chart = new ApexCharts(
        document.querySelector("#column-stacked-transfer-coin"),
        options
    );
    chart.render();
})();
