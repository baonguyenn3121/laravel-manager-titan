(function () {
    "use strict";

    /* basic pie chart */
    var options = {
        series: [totalCardAmount, totalNganLuongAmount],
        chart: {
            height: 300,
            type: "pie",
        },
        colors: ["#6c5ffc", "#FBA420"],
        labels: ["Nạp bằng thẻ", "Nạp bằng Ngân Lượng"],
        legend: {
            position: "bottom",
        },
        tooltip: {
            y: {
                formatter: function (val) {
                    return formatCurrency(val);
                },
            },
        },
        dataLabels: {
            dropShadow: {
                enabled: false,
            },
        },
    };
    var chart = new ApexCharts(document.querySelector("#pie-basic"), options);
    chart.render();

    // Hàm định dạng kiểu tiền Việt Nam
    function formatCurrency(number) {
        return number.toLocaleString("vi-VN") + " đ";
    }
})();
