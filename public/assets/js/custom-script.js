(function ($) {
  $(document).ready(function () {
    // Làm mới captcha
    $("#refreshCaptcha").on("click", function () {
      var captchaSrc = $(this).data("captcha-src");
      $("#captchaImage").attr("src", captchaSrc + "?" + Math.random());
    });

    // Lấy pathname của URL hiện tại
    const currentUrl = window.location.pathname;
    // So sánh với pathname của từng menu-link
    $(".side-menu__item").each(function () {
      const menuPath = new URL(this.href).pathname;
      if (menuPath === currentUrl) {
        // Thêm lớp active vào li chứa nó
        $(this).closest(".slide").addClass("active");
      }
    });

    // Thêm custom method cho regex
    $.validator.addMethod(
      "regexp",
      function (value, element, param) {
        // Kiểm tra giá trị nhập vào với regex
        return this.optional(element) || param.test(value);
      },
      "Tên đăng nhập không hợp lệ!"
    );

    // Custom method để so sánh ngày
    $.validator.addMethod(
      "greaterThanFromDate",
      function (value, element) {
        var fromDate = $('input[name="from_date"]').val();

        if (!fromDate || !value) return true; // Bỏ qua nếu 1 trong 2 rỗng

        var from = new Date(fromDate);
        var to = new Date(value);

        return from <= to;
      },
      "Từ ngày không được lớn hơn Đến ngày"
    );

    // Đăng ký
    $("#signup-form").validate({
      rules: {
        fullname: {
          required: true,
          rangelength: [6, 31],
        },
        loginName: {
          required: true,
          rangelength: [6, 31],
          regexp: /^[a-z0-9]+$/,
        },
        username: {
          required: true,
          rangelength: [6, 31],
          regexp: /^[a-z0-9]+$/,
        },
        password: {
          required: true,
          minlength: 6,
        },
        con_password: {
          required: true,
          equalTo: "#signup-password",
        },
        phone: {
          required: true,
          minlength: 10,
          maxlength: 10,
        },
        email: {
          required: true,
          email: true,
        },
        cccd: {
          required: true,
          rangelength: [8, 12],
        },
        address_country_id: {
          required: true,
        },
        address: {
          required: true,
        },
        captcha: {
          required: true,
        },
      },
      messages: {
        fullname: {
          required: "Vui lòng nhập Họ & Tên!",
          rangelength: "Họ & Tên phải nhập ít nhất là 6 kí tự!",
        },
        loginName: {
          required: "Vui lòng nhập Tên đăng nhập!",
          rangelength: "Tên đăng nhập phải nhập ít nhất là 6 kí tự!",
          regexp: "Tên đăng nhập chỉ bao gồm chữ cái viết thường, số, không khoảng trắng, không ký tự đặc biệt!",
        },
        username: {
          required: "Vui lòng nhập username!",
          rangelength: "Tên đăng nhập phải nhập ít nhất là 6 kí tự!",
          regexp: "Tên đăng nhập chỉ bao gồm chữ cái viết thường, số, không khoảng trắng, không ký tự đặc biệt!",
        },
        password: {
          required: "Vui lòng nhập mật khẩu!",
          minlength: "Mật khẩu phải nhập ít nhất là 6 kí tự!",
        },
        con_password: {
          required: "Vui lòng nhập lại mật khẩu!",
          equalTo: "Vui lòng nhập giống mật khẩu!",
        },
        phone: {
          required: "Vui lòng nhập số điện thoại!",
          minlength: "Số điện thoại phải là 10 số!",
          maxlength: "Số điện thoại phải là 10 số!",
        },
        email: {
          required: "Vui lòng nhập email!",
          email: "Email chưa đúng định dạng!",
        },
        cccd: {
          required: "Vui lòng nhập số CCCD/ Hộ Chiếu!",
          rangelength: "CCCD/ Hộ chiếu phải nhập từ 8 đến 12 kí tự!",
        },
        address_country_id: {
          required: "Vui lòng nhập nơi cấp CCCD/ Hộ chiếu!",
        },
        address: {
          required: "Vui lòng nhập địa chỉ!",
        },
        captcha: {
          required: "Vui lòng nhập mã xác thực!",
        },
      },
      errorPlacement: function (error, element) {
        // Kiểm tra nếu element nằm trong input-group
        if (element.closest(".input-group").length) {
          // Đưa lỗi ra bên ngoài và sau input-group
          error.insertAfter(element.closest(".input-group"));
        } else {
          // Vị trí mặc định nếu không phải input-group
          error.insertAfter(element);
        }
      },
      highlight: function (element) {
        $(element).closest(".input-group").addClass("error");
      },
      unhighlight: function (element) {
        $(element).closest(".input-group").removeClass("error");
      },
    });

    // Đăng nhập
    $("#signin-form").validate({
      rules: {
        username: {
          required: true,
        },
        password: {
          required: true,
        },
        captcha: {
          required: true,
        },
      },
      messages: {
        username: {
          required: "Vui lòng nhập username!",
        },
        password: {
          required: "Vui lòng nhập mật khẩu!",
        },
        captcha: {
          required: "Vui lòng nhập mã xác thực!",
        },
      },
      errorPlacement: function (error, element) {
        // Kiểm tra nếu element nằm trong input-group
        if (element.closest(".input-group").length) {
          // Đưa lỗi ra bên ngoài và sau input-group
          error.insertAfter(element.closest(".input-group"));
        } else {
          // Vị trí mặc định nếu không phải input-group
          error.insertAfter(element);
        }
      },
      highlight: function (element) {
        $(element).closest(".input-group").addClass("error");
      },
      unhighlight: function (element) {
        $(element).closest(".input-group").removeClass("error");
      },
    });

    // Quên mật khẩu
    $("#reset-form").validate({
      rules: {
        username: {
          required: true,
        },
        email: {
          required: true,
          email: true,
        },
        captcha: {
          required: true,
        },
      },
      messages: {
        username: {
          required: "Vui lòng nhập username!",
        },
        email: {
          required: "Vui lòng nhập email!",
          email: "Email chưa đúng định dạng!",
        },
        captcha: {
          required: "Vui lòng nhập mã xác thực!",
        },
      },
      errorPlacement: function (error, element) {
        // Kiểm tra nếu element nằm trong input-group
        if (element.closest(".input-group").length) {
          // Đưa lỗi ra bên ngoài và sau input-group
          error.insertAfter(element.closest(".input-group"));
        } else {
          // Vị trí mặc định nếu không phải input-group
          error.insertAfter(element);
        }
      },
      highlight: function (element) {
        $(element).closest(".input-group").addClass("error");
      },
      unhighlight: function (element) {
        $(element).closest(".input-group").removeClass("error");
      },
    });

    // Đổi mật khẩu
    $("#edit-pass").validate({
      rules: {
        password: {
          required: true,
        },
        new_password: {
          required: true,
          minlength: 6,
        },
        con_password: {
          required: true,
          equalTo: "#signup-new_password",
        },
        captcha: {
          required: true,
        },
      },
      messages: {
        password: {
          required: "Vui lòng nhập mật khẩu!",
        },
        new_password: {
          required: "Vui lòng nhập mật khẩu mới!",
          minlength: "Mật khẩu mới phải nhập ít nhất là 6 kí tự!",
        },
        con_password: {
          required: "Vui lòng nhập xác nhận mật khẩu mới!",
          equalTo: "Vui lòng nhập giống mật khẩu mới!",
        },
        captcha: {
          required: "Vui lòng nhập mã xác thực!",
        },
      },
      errorPlacement: function (error, element) {
        // Kiểm tra nếu element nằm trong input-group
        if (element.closest(".input-group").length) {
          // Đưa lỗi ra bên ngoài và sau input-group
          error.insertAfter(element.closest(".input-group"));
        } else {
          // Vị trí mặc định nếu không phải input-group
          error.insertAfter(element);
        }
      },
      highlight: function (element) {
        $(element).closest(".input-group").addClass("error");
      },
      unhighlight: function (element) {
        $(element).closest(".input-group").removeClass("error");
      },
    });

    // Đổi email
    $("#edit-email").validate({
      rules: {
        new_email: {
          required: true,
          email: true,
        },
        captcha: {
          required: true,
        },
      },
      messages: {
        new_email: {
          required: "Vui lòng nhập email mới!",
          email: "Email mới chưa đúng định dạng!",
        },
        captcha: {
          required: "Vui lòng nhập mã xác thực!",
        },
      },
      errorPlacement: function (error, element) {
        // Kiểm tra nếu element nằm trong input-group
        if (element.closest(".input-group").length) {
          // Đưa lỗi ra bên ngoài và sau input-group
          error.insertAfter(element.closest(".input-group"));
        } else {
          // Vị trí mặc định nếu không phải input-group
          error.insertAfter(element);
        }
      },
      highlight: function (element) {
        $(element).closest(".input-group").addClass("error");
      },
      unhighlight: function (element) {
        $(element).closest(".input-group").removeClass("error");
      },
    });

    // Đổi số điện thoại
    $("#edit-phone").validate({
      rules: {
        new_phone: {
          required: true,
          minlength: 10,
          maxlength: 10,
        },
        captcha: {
          required: true,
        },
      },
      messages: {
        new_phone: {
          required: "Vui lòng nhập số điện thoại mới!",
          minlength: "Số điện thoại phải là 10 số!",
          maxlength: "Số điện thoại phải là 10 số!",
        },
        captcha: {
          required: "Vui lòng nhập mã xác thực!",
        },
      },
      errorPlacement: function (error, element) {
        // Kiểm tra nếu element nằm trong input-group
        if (element.closest(".input-group").length) {
          // Đưa lỗi ra bên ngoài và sau input-group
          error.insertAfter(element.closest(".input-group"));
        } else {
          // Vị trí mặc định nếu không phải input-group
          error.insertAfter(element);
        }
      },
      highlight: function (element) {
        $(element).closest(".input-group").addClass("error");
      },
      unhighlight: function (element) {
        $(element).closest(".input-group").removeClass("error");
      },
    });

    // Xác thực số điện thoại OTP
    $("#edit-otp").validate({
      rules: {
        otp: {
          required: true,
          minlength: 6,
          maxlength: 6,
        },
        captcha: {
          required: true,
        },
      },
      messages: {
        otp: {
          required: "Vui lòng nhập mã OTP!",
          minlength: "Mã OTP phải là 6 số!",
          maxlength: "Mã OTP không vượt quá 6 số!",
          number: "Vui lòng nhập đúng định dạng số!",
        },
        captcha: {
          required: "Vui lòng nhập mã xác thực!",
        },
      },
      errorPlacement: function (error, element) {
        // Kiểm tra nếu element nằm trong input-group
        if (element.closest(".input-group").length) {
          // Đưa lỗi ra bên ngoài và sau input-group
          error.insertAfter(element.closest(".input-group"));
        } else {
          // Vị trí mặc định nếu không phải input-group
          error.insertAfter(element);
        }
      },
      highlight: function (element) {
        $(element).closest(".input-group").addClass("error");
      },
      unhighlight: function (element) {
        $(element).closest(".input-group").removeClass("error");
      },
    });

    // Đổi thông tin cá nhân
    $("#edit-personal-info").validate({
      rules: {
        fullname: {
          required: true,
          rangelength: [6, 31],
        },
        birth_date: {
          required: true,
        },
        address: {
          required: true,
        },
        captcha: {
          required: true,
        },
      },
      messages: {
        fullname: {
          required: "Vui lòng nhập Họ & Tên!",
          rangelength: "Họ & Tên phải nhập ít nhất là 6 kí tự!",
        },
        birth_date: {
          required: "Vui lòng chọn ngày sinh!",
        },
        address: {
          required: "Vui lòng nhập địa chỉ!",
        },
        captcha: {
          required: "Vui lòng nhập mã xác thực!",
        },
      },
      errorPlacement: function (error, element) {
        // Kiểm tra nếu element nằm trong input-group
        if (element.closest(".input-group").length) {
          // Đưa lỗi ra bên ngoài và sau input-group
          error.insertAfter(element.closest(".input-group"));
        } else {
          // Vị trí mặc định nếu không phải input-group
          error.insertAfter(element);
        }
      },
      highlight: function (element) {
        $(element).closest(".input-group").addClass("error");
      },
      unhighlight: function (element) {
        $(element).closest(".input-group").removeClass("error");
      },
    });

    // Check & update tài khoản
    $("#check-update-account").validate({
      rules: {
        password_hash: {
          minlength: 6,
        },
        email: {
          email: true,
        },
        phone: {
          minlength: 10,
          maxlength: 10,
        },
        full_name: {
          rangelength: [6, 31],
        },
        id_country_id: {
          minlength: 9,
          maxlength: 12,
        },
      },
      messages: {
        password_hash: {
          minlength: "Mật khẩu phải nhập ít nhất là 6 kí tự!",
        },
        email: {
          email: "Email chưa đúng định dạng!",
        },
        phone: {
          minlength: "Số điện thoại phải là 10 số!",
          maxlength: "Số điện thoại phải là 10 số!",
        },
        full_name: {
          rangelength: "Họ & Tên phải nhập ít nhất là 6 kí tự!",
        },
        id_country_id: {
          minlength: "CCCD/CMND phải ít nhất là 9 số!",
          maxlength: "CCCD/CMND không được vượt quá 12 số!",
        },
      },
      errorPlacement: function (error, element) {
        // Kiểm tra nếu element nằm trong input-group
        if (element.closest(".input-group").length) {
          // Đưa lỗi ra bên ngoài và sau input-group
          error.insertAfter(element.closest(".input-group"));
        } else {
          // Vị trí mặc định nếu không phải input-group
          error.insertAfter(element);
        }
      },
      highlight: function (element) {
        $(element).closest(".input-group").addClass("error");
      },
      unhighlight: function (element) {
        $(element).closest(".input-group").removeClass("error");
      },
    });

    // Check Serial
    $("#check-serial").validate({
      rules: {
        serial: {
          required: true,
        },
      },
      messages: {
        serial: {
          required: "Vui lòng nhập Serial!",
        },
      },
      errorPlacement: function (error, element) {
        // Kiểm tra nếu element nằm trong input-group
        if (element.closest(".input-group").length) {
          // Đưa lỗi ra bên ngoài và sau input-group
          error.insertAfter(element.closest(".input-group"));
        } else {
          // Vị trí mặc định nếu không phải input-group
          error.insertAfter(element);
        }
      },
      highlight: function (element) {
        $(element).closest(".input-group").addClass("error");
      },
      unhighlight: function (element) {
        $(element).closest(".input-group").removeClass("error");
      },
    });

    // Check Coin tài khoản
    $("#check-account-coin").validate({
      rules: {
        username: {
          required: true,
          rangelength: [6, 31],
          regexp: /^[a-z0-9]+$/,
        },
      },
      messages: {
        username: {
          required: "Vui lòng nhập username!",
          rangelength: "Username phải nhập ít nhất là 6 kí tự!",
          regexp: "Username chỉ bao gồm chữ cái viết thường, số, không khoảng trắng, không ký tự đặc biệt!",
        },
      },
      errorPlacement: function (error, element) {
        // Kiểm tra nếu element nằm trong input-group
        if (element.closest(".input-group").length) {
          // Đưa lỗi ra bên ngoài và sau input-group
          error.insertAfter(element.closest(".input-group"));
        } else {
          // Vị trí mặc định nếu không phải input-group
          error.insertAfter(element);
        }
      },
      highlight: function (element) {
        $(element).closest(".input-group").addClass("error");
      },
      unhighlight: function (element) {
        $(element).closest(".input-group").removeClass("error");
      },
    });

    // Thêm Coin tài khoản
    $("#create-account-coin").validate({
      ignore: [],
      rules: {
        game: {
          required: true,
        },
        username: {
          required: true,
          rangelength: [6, 31],
          regexp: /^[a-z0-9]+$/,
        },
        coin: {
          required: true,
          min: 1,
        },
      },
      messages: {
        game: {
          required: "Vui lòng chọn Game!",
        },
        username: {
          required: "Vui lòng nhập username!",
          rangelength: "Username phải nhập ít nhất là 6 kí tự!",
          regexp: "Username chỉ bao gồm chữ cái viết thường, số, không khoảng trắng, không ký tự đặc biệt!",
        },
        coin: {
          required: "Vui lòng nhập số Coin!",
          min: "Số coin cần phải >=1!",
          number: "Vui lòng nhập đúng giá trị là số!",
        },
      },
      errorPlacement: function (error, element) {
        if (element.attr("name") === "game") {
          // Đưa lỗi ra sau thẻ chứa Choices.js
          error.insertAfter(element.closest(".choices__inner"));
          // Kiểm tra nếu element nằm trong input-group
        } else if (element.closest(".input-group").length) {
          // Đưa lỗi ra bên ngoài và sau input-group
          error.insertAfter(element.closest(".input-group"));
        } else {
          // Vị trí mặc định nếu không phải input-group
          error.insertAfter(element);
        }
      },
      highlight: function (element) {
        $(element).closest(".input-group").addClass("error");
      },
      unhighlight: function (element) {
        $(element).closest(".input-group").removeClass("error");
      },
    });

    // Check Doanh thu
    $("#check-revenue").validate({
      ignore: [],
      rules: {
        game: {
          required: true,
        },
        from_date: {
          required: true,
        },
        to_date: {
          required: true,
          greaterThanFromDate: true,
        },
      },
      messages: {
        game: {
          required: "Vui lòng chọn Game!",
        },
        from_date: {
          required: "Vui lòng chọn ngày!",
        },
        to_date: {
          required: "Vui lòng chọn ngày!",
        },
      },
      errorPlacement: function (error, element) {
        if (element.attr("name") === "game") {
          // Đưa lỗi ra sau thẻ chứa Choices.js
          error.insertAfter(element.closest(".choices__inner"));
        } else if (
          element.attr("name") === "from_date" ||
          element.attr("name") === "to_date"
        ) {
          error.insertAfter(element.closest(".input-group"));
        } else if (element.closest(".input-group").length) {
          // Đưa lỗi ra bên ngoài và sau input-group
          error.insertAfter(element.closest(".input-group"));
        } else {
          // Vị trí mặc định nếu không phải input-group
          error.insertAfter(element);
        }
      },
      highlight: function (element) {
        $(element).closest(".input-group").addClass("error");
      },
      unhighlight: function (element) {
        $(element).closest(".input-group").removeClass("error");
      },
    });

    // Check Lịch sử nạp thẻ và Ngân Lượng
    $("#check-card-recharge-history").validate({
      ignore: [],
      rules: {
        username: {
          required: true,
          rangelength: [6, 31],
          regexp: /^[a-z0-9]+$/,
        },
        from_date: {
          required: true,
        },
        to_date: {
          required: true,
          greaterThanFromDate: true,
        },
      },
      messages: {
        username: {
          required: "Vui lòng nhập username!",
          rangelength: "Username phải nhập ít nhất là 6 kí tự!",
          regexp: "Username chỉ bao gồm chữ cái viết thường, số, không khoảng trắng, không ký tự đặc biệt!",
        },
        from_date: {
          required: "Vui lòng chọn ngày!",
        },
        to_date: {
          required: "Vui lòng chọn ngày!",
        },
      },
      errorPlacement: function (error, element) {
        if (element.attr("name") === "game") {
          // Đưa lỗi ra sau thẻ chứa Choices.js
          error.insertAfter(element.closest(".choices__inner"));
        } else if (
          element.attr("name") === "from_date" ||
          element.attr("name") === "to_date"
        ) {
          error.insertAfter(element.closest(".input-group"));
        } else if (element.closest(".input-group").length) {
          // Đưa lỗi ra bên ngoài và sau input-group
          error.insertAfter(element.closest(".input-group"));
        } else {
          // Vị trí mặc định nếu không phải input-group
          error.insertAfter(element);
        }
      },
      highlight: function (element) {
        $(element).closest(".input-group").addClass("error");
      },
      unhighlight: function (element) {
        $(element).closest(".input-group").removeClass("error");
      },
    });
  });
})(jQuery);
