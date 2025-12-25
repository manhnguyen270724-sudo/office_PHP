/* js/main.js */

$(document).ready(function() {
    
    // Hiệu ứng hover cho menu (nếu cần)
    $('.navbar-nav li').hover(function() {
        $(this).find('.dropdown-menu').stop(true, true).delay(200).fadeIn(200);
    }, function() {
        $(this).find('.dropdown-menu').stop(true, true).delay(200).fadeOut(200);
    });

    // Validate Form Đặt Lịch
    $('#bookingForm').on('submit', function(e) {
        let hasError = false;
        let phone = $('input[name="customer_phone"]').val();
        let name = $('input[name="customer_name"]').val();

        // Reset thông báo lỗi cũ (nếu có logic hiển thị lỗi inline)
        
        // Kiểm tra tên
        if(name.trim().length < 2) {
            alert('Vui lòng nhập họ tên hợp lệ (ít nhất 2 ký tự).');
            hasError = true;
        }

        // Kiểm tra số điện thoại (đơn giản)
        // Regex cho số điện thoại VN: bắt đầu bằng 0, theo sau là 9 chữ số
        let phoneRegex = /(03|05|07|08|09|01[2|6|8|9])+([0-9]{8})\b/;
        if (!phoneRegex.test(phone) && phone.length < 10) {
            alert('Số điện thoại không đúng định dạng!');
            hasError = true;
        }

        if(hasError) {
            e.preventDefault(); // Ngăn không cho submit form nếu có lỗi
        }
    });

});