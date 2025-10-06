<?php
// Xử lý đăng ký thành viên

$errors = [];
$success = '';
$show_confirmation = false;
$user_data = [];
$ho_ten = $email = $ngay_sinh = $gioi_tinh = $tinh_thanh = $gioi_thieu = '';
$so_thich = [];
$dong_y = false;
$anh_dai_dien = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ho_ten = trim($_POST['ho_ten'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $mat_khau = $_POST['mat_khau'] ?? '';
    $ngay_sinh = $_POST['ngay_sinh'] ?? '';
    $gioi_tinh = $_POST['gioi_tinh'] ?? '';
    $tinh_thanh = $_POST['tinh_thanh'] ?? '';
    $so_thich = $_POST['so_thich'] ?? [];
    $gioi_thieu = trim($_POST['gioi_thieu'] ?? '');
    $dong_y = isset($_POST['dong_y']) ? true : false;
    $form_source = $_POST['form_source'] ?? '';


    if (empty($ho_ten)) {
        $errors[] = 'Họ tên là bắt buộc.';
    }
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Email không hợp lệ.';
    }
    if (empty($mat_khau) || strlen($mat_khau) < 6) {
        $errors[] = 'Mật khẩu phải có ít nhất 6 ký tự.';
    }
    if (empty($ngay_sinh)) {
        $errors[] = 'Ngày sinh là bắt buộc.';
    } else {
        $ngay_sinh_date = DateTime::createFromFormat('Y-m-d', $ngay_sinh);
        if (!$ngay_sinh_date || $ngay_sinh_date > new DateTime()) {
            $errors[] = 'Ngày sinh không hợp lệ.';
        }
    }
    if (empty($gioi_tinh)) {
        $errors[] = 'Giới tính là bắt buộc.';
    }
    if (empty($tinh_thanh)) {
        $errors[] = 'Tỉnh/Thành phố là bắt buộc.';
    }
    if (empty($so_thich) || count($so_thich) === 0) {
        $errors[] = 'Bạn phải chọn ít nhất một sở thích.';
    }
    if (!$dong_y) {
        $errors[] = 'Bạn phải đồng ý với điều khoản.';
    }

    
    if (isset($_FILES['anh_dai_dien'])) {
        switch ($_FILES['anh_dai_dien']['error']) {
            case UPLOAD_ERR_OK:
                $upload_dir = __DIR__ . '/uploads/';
                if (!is_dir($upload_dir)) {
                    if (!mkdir($upload_dir, 0755, true)) {
                        $errors[] = 'Không thể tạo thư mục uploads. Kiểm tra quyền ghi.';
                    }
                }
                if (is_writable($upload_dir)) {
                    $file_name = basename($_FILES['anh_dai_dien']['name']);
                    $target_file = $upload_dir . time() . '_' . $file_name;
                    $image_file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
                    $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
                    if (!in_array($image_file_type, $allowed_types)) {
                        $errors[] = 'Chỉ chấp nhận file JPG, JPEG, PNG & GIF.';
                    } elseif ($_FILES['anh_dai_dien']['size'] > 5000000) {
                        $errors[] = 'File quá lớn, tối đa 5MB.';
                    } elseif (move_uploaded_file($_FILES['anh_dai_dien']['tmp_name'], $target_file)) {
                        $anh_dai_dien = $target_file;
                    } else {
                        $errors[] = 'Lỗi upload file: Không thể lưu file vào thư mục. Kiểm tra quyền ghi của thư mục uploads.';
                    }
                } else {
                    $errors[] = 'Thư mục uploads không có quyền ghi. Hãy cấp quyền 755 hoặc 777 cho thư mục.';
                }
                break;
            case UPLOAD_ERR_INI_SIZE:
                $errors[] = 'File quá lớn theo giới hạn server (upload_max_filesize trong php.ini).';
                break;
            case UPLOAD_ERR_FORM_SIZE:
                $errors[] = 'File quá lớn theo giới hạn form.';
                break;
            case UPLOAD_ERR_PARTIAL:
                $errors[] = 'File chỉ upload một phần.';
                break;
            case UPLOAD_ERR_NO_FILE:
                break;
            default:
                $errors[] = 'Lỗi upload file không xác định.';
                break;
        }
    }

    if (!empty($errors)) {
        $success = 'Đăng ký thất bại!';
    } else {
        $mat_khau_hash = password_hash($mat_khau, PASSWORD_DEFAULT);
        $so_thich_str = implode(', ', $so_thich);

        $user_data = [
            'Nguồn form' => $form_source,
            'Họ tên' => $ho_ten,
            'Email' => $email,
            'Ngày sinh' => $ngay_sinh,
            'Giới tính' => $gioi_tinh,
            'Tỉnh/Thành phố' => $tinh_thanh,
            'Sở thích' => $so_thich_str,
            'Giới thiệu' => $gioi_thieu,
            'Ảnh đại diện' => $anh_dai_dien ? basename($anh_dai_dien) : 'Không có'
        ];
        $success = 'Đăng Ký Thành Công!';
        $show_confirmation = true;
        
        //reset
        $ho_ten = $email = $ngay_sinh = $gioi_tinh = $tinh_thanh = $gioi_thieu = '';
        $so_thich = [];
        $dong_y = false;
        $anh_dai_dien = '';
    }
}
?>

<!DOCTYPE html>
<!-- file gửi form đk tv -->
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng ký thành viên</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="form-container">
        <h1>Đăng ký thành viên</h1>
        
        <?php if (!empty($errors)): ?>
            <div class="error">
                <?php echo htmlspecialchars($success); ?>
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo htmlspecialchars($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        
        <?php if ($show_confirmation): ?>
            <div class="success"><?php echo htmlspecialchars($success); ?></div>
            <div class="confirmation">
                <h2>Thông tin đăng ký của bạn:</h2>
                <ul>
                    <?php foreach ($user_data as $key => $value): ?>
                        <li><strong><?php echo htmlspecialchars($key); ?>:</strong> 
                            <?php 
                            if ($key === 'Giới thiệu') {
                                echo nl2br(htmlspecialchars($value));
                            } else {
                                echo htmlspecialchars($value);
                            }
                            ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <p style="text-align: center; margin-top: 20px;">
                <a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">Đăng ký tài khoản mới</a>
            </p>
        <?php endif; ?>

        <?php if (!$show_confirmation): ?>
            <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="form_source" value="registration">
                
                <label for="ho_ten">Họ tên:</label>
                <input type="text" id="ho_ten" name="ho_ten" value="<?php echo htmlspecialchars($ho_ten); ?>" required>

                <label for="email">Email:</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required>

                <label for="mat_khau">Mật khẩu:</label>
                <input type="password" id="mat_khau" name="mat_khau" required>

                <label for="ngay_sinh">Ngày sinh:</label>
                <input type="date" id="ngay_sinh" name="ngay_sinh" value="<?php echo htmlspecialchars($ngay_sinh); ?>" required>

                <label>Giới tính:</label>
                <div class="radio-group">
                    <label><input type="radio" name="gioi_tinh" value="Nam" <?php echo ($gioi_tinh === 'Nam') ? 'checked' : ''; ?> required> Nam</label>
                    <label><input type="radio" name="gioi_tinh" value="Nữ" <?php echo ($gioi_tinh === 'Nữ') ? 'checked' : ''; ?>> Nữ</label>
                    <label><input type="radio" name="gioi_tinh" value="Khác" <?php echo ($gioi_tinh === 'Khác') ? 'checked' : ''; ?>> Khác</label>
                </div>

                <label for="tinh_thanh">Tỉnh/Thành phố:</label>
                <select id="tinh_thanh" name="tinh_thanh" required>
                    <option value="">Chọn tỉnh/thành phố</option>
                    <option value="Ha Noi" <?php echo ($tinh_thanh === 'Ha Noi') ? 'selected' : ''; ?>>Hà Nội</option>
                    <option value="Ho Chi Minh" <?php echo ($tinh_thanh === 'Ho Chi Minh') ? 'selected' : ''; ?>>TP. Hồ Chí Minh</option>
                </select>

                <label>Sở thích:</label>
                <div class="checkbox-group">
                    <label><input type="checkbox" name="so_thich[]" value="Đọc sách" <?php echo (in_array('Đọc sách', $so_thich)) ? 'checked' : ''; ?>> Đọc sách</label>
                    <label><input type="checkbox" name="so_thich[]" value="Thể thao" <?php echo (in_array('Thể thao', $so_thich)) ? 'checked' : ''; ?>> Thể thao</label>
                    <label><input type="checkbox" name="so_thich[]" value="Du lịch" <?php echo (in_array('Du lịch', $so_thich)) ? 'checked' : ''; ?>> Du lịch</label>
                </div>

                <label for="gioi_thieu">Giới thiệu:</label>
                <textarea id="gioi_thieu" name="gioi_thieu" placeholder="Nhập giới thiệu về bản thân"><?php echo htmlspecialchars($gioi_thieu); ?></textarea>

                <label for="anh_dai_dien">Ảnh đại diện:</label>
                <input type="file" id="anh_dai_dien" name="anh_dai_dien" accept="image/*">

                <label>
                    <input type="checkbox" name="dong_y" <?php echo $dong_y ? 'checked' : ''; ?> required>
                    Đồng ý với điều khoản sử dụng.
                </label>

                <button type="submit" name="submit" value="1">Đăng ký</button>
            </form>
        <?php endif; ?>

        <script>
            if (document.querySelector('form')) {
                document.querySelector('form').addEventListener('submit', function(e) {
                    const hoTen = document.getElementById('ho_ten').value.trim();
                    const email = document.getElementById('email').value.trim();
                    const matKhau = document.getElementById('mat_khau').value;
                    const ngaySinh = document.getElementById('ngay_sinh').value;
                    const gioiTinh = document.querySelector('input[name="gioi_tinh"]:checked');
                    const tinhThanh = document.getElementById('tinh_thanh').value;
                    const soThich = document.querySelectorAll('input[name="so_thich[]"]:checked');
                    const dongY = document.querySelector('input[name="dong_y"]:checked');

                    if (!hoTen) {
                        alert('Họ tên là bắt buộc.');
                        e.preventDefault();
                        return;
                    }
                    if (!email || !email.includes('@')) {
                        alert('Email không hợp lệ.');
                        e.preventDefault();
                        return;
                    }
                    if (matKhau.length < 6) {
                        alert('Mật khẩu phải có ít nhất 6 ký tự.');
                        e.preventDefault();
                        return;
                    }
                    if (!ngaySinh) {
                        alert('Ngày sinh là bắt buộc.');
                        e.preventDefault();
                        return;
                    }
                    if (!gioiTinh) {
                        alert('Giới tính là bắt buộc.');
                        e.preventDefault();
                        return;
                    }
                    if (!tinhThanh) {
                        alert('Tỉnh/Thành phố là bắt buộc.');
                        e.preventDefault();
                        return;
                    }
                    if (soThich.length === 0) {
                        alert('Bạn phải chọn ít nhất một sở thích.');
                        e.preventDefault();
                        return;
                    }
                    if (!dongY) {
                        alert('Bạn phải đồng ý với điều khoản.');
                        e.preventDefault();
                        return;
                    }
                });
            }
        </script>
    </div>
</body>
</html>