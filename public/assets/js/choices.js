(function () {
    "use strict";

    // Khởi tạo birth-day
    const birthDay = new Choices("#signup-birth-day", {
        allowHTML: true, // Cho phép HTML trong các lựa chọn
        searchEnabled: true, // Cho phép tìm kiếm
        itemSelectText: "", // Xóa text mặc định khi chọn một lựa chọn
    });

    // Khởi tạo birth-month
    const birthMonth = new Choices("#signup-birth-month", {
        allowHTML: true, // Cho phép HTML trong các lựa chọn
        searchEnabled: true, // Cho phép tìm kiếm
        itemSelectText: "", // Xóa text mặc định khi chọn một lựa chọn
    });

    // Khởi tạo birth-year
    const birthYear = new Choices("#signup-birth-year", {
        allowHTML: true, // Cho phép HTML trong các lựa chọn
        searchEnabled: true, // Cho phép tìm kiếm
        itemSelectText: "", // Xóa text mặc định khi chọn một lựa chọn
    });

    // Khởi tạo day
    const day = new Choices("#day", {
        allowHTML: true, // Cho phép HTML trong các lựa chọn
        searchEnabled: true, // Cho phép tìm kiếm
        itemSelectText: "", // Xóa text mặc định khi chọn một lựa chọn
    });

    // Khởi tạo month
    const month = new Choices("#month", {
        allowHTML: true, // Cho phép HTML trong các lựa chọn
        searchEnabled: true, // Cho phép tìm kiếm
        itemSelectText: "", // Xóa text mặc định khi chọn một lựa chọn
    });

    // Khởi tạo year
    const year = new Choices("#year", {
        allowHTML: true, // Cho phép HTML trong các lựa chọn
        searchEnabled: true, // Cho phép tìm kiếm
        shouldSort: false, // Không sắp xếp các lựa chọn
        itemSelectText: "", // Xóa text mặc định khi chọn một lựa chọn
    });
})();
