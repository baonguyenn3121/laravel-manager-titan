(function ($) {
    $(document).ready(function () {
        // JQuery Smart Wizard Step
        $("#smartwizard").smartWizard({
            theme: "dots",
            lang: {
                next: "Tiếp tục",
                previous: "Quay lại",
            },
            toolbar: {
                showNextButton: true, // Hiển thị nút Next
                showPreviousButton: true, // Hiển thị nút Previous
                extraHtml: `
                  <button id="btn-finish" class="btn btn-primary" style="display: none;" onclick="onFinish()">Tạo tài khoản</button>
              `,
            },
        });

        $("#smartwizard").on(
            "showStep",
            function (e, anchorObject, stepIndex, stepDirection) {
                let stepInfo = $("#smartwizard").smartWizard("getStepInfo");
                const finishButton = $("#btn-finish");
                const nextButton = $(".sw-btn-next");

                if (stepIndex === stepInfo.totalSteps - 1) {
                    finishButton.show();
                    nextButton.hide();
                } else {
                    finishButton.hide();
                    nextButton.show();
                }
            }
        );

        function onFinish() {
            if ($("#signup-form").valid()) {
                $("#signup-form").submit();
            }
        }

        // Thêm validation khi chuyển bước
        $("#smartwizard").on(
            "leaveStep",
            function (e, anchorObject, currentStepIndex, nextStepIndex) {
                // Nếu đang ở step-1 và muốn chuyển bước
                if (currentStepIndex === 0 && nextStepIndex === 1) {
                    return $("#signup-form").valid(); // Kiểm tra validation của form
                }
                return true;
            }
        );
    });
})(jQuery);
