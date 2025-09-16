<?php
$mail = new PHPMailer(true);
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

try {
    // Server settings
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'hoangvu.pcx@gmail.com';  // Gmail của bạn
    $mail->Password   = 'kkke fhxt xflj ubju'; // Mật khẩu ứng dụng
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; 
    $mail->Port       = 587;

    // Người gửi
    $mail->setFrom('hoangvu.pcx@gmail.com', 'Otakusic');
    // Người nhận
    $mail->addAddress('nguyenhoangvu.sgn@gmail.com', 'Receiver Name');

    // Nội dung
    $mail->isHTML(true);
    $mail->Subject = 'Test gửi mail bằng PHPMailer';
    $mail->Body    = '<b>Xin chào!</b> Đây là email test từ PHP.';
    $mail->AltBody = 'Xin chào! Đây là email test từ PHP.';

    $mail->send();
} catch (Exception $e) {
    echo "Không gửi được. Lỗi: {$mail->ErrorInfo}";
}
?>
<div style="padding: 20px; font-size: 16px; line-height: 1.5;">
    <h3>Kích hoạt tài khoản của bạn</h3>
    <p>Chào <?php echo $username; ?>,</p>
    <p>Thank you for registering with PhpFast! To complete your registration, please activate your account by clicking the button below:</p>
    <p style="text-align: center;">
        <a href="<?php echo $activation_link; ?>" style="display: inline-block; padding: 10px 20px; background-color: #007bff; color: #fff; text-decoration: none; border-radius: 5px;">Activate Account</a>
    </p>
    <?php if(isset($activation_no) && !empty($activation_no)) : ?>
    <p>Or enter activation code for verify account:</p>
    <p><center><h3><?php echo $activation_no; ?></h3></center></p>
    <p>If you did not sign up for this account, please ignore this email.</p>
    <?php endif; ?>

</div>