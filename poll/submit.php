<?php
require 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $q1_path = $_POST['q1_path'] ?? '';
    $q1_other = $_POST['q1_other'] ?? '';
    $q2_info = isset($_POST['q2_info']) ? json_encode($_POST['q2_info'], JSON_UNESCAPED_UNICODE) : '[]';
    $q3_impression = $_POST['q3_impression'] ?? '';
    $q4_find = $_POST['q4_find'] ?? '';
    $q5_useful = $_POST['q5_useful'] ?? '';
    $q6_features = isset($_POST['q6_features']) ? json_encode($_POST['q6_features'], JSON_UNESCAPED_UNICODE) : '[]';
    $q6_other = $_POST['q6_other'] ?? '';
    $q7_recommend = isset($_POST['q7_recommend']) ? (int)$_POST['q7_recommend'] : 5;

    $stmt = $pdo->prepare("INSERT INTO feedback 
        (q1_path, q1_other, q2_info, q3_impression, q4_find, q5_useful, q6_features, q6_other, q7_recommend) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");

    try {
        $stmt->execute([
            $q1_path, $q1_other, $q2_info, $q3_impression, $q4_find,
            $q5_useful, $q6_features, $q6_other, $q7_recommend
        ]);
        $success = true;
    } catch (\PDOException $e) {
        $success = false;
        $error = "제출 중 오류가 발생했습니다. 나중에 다시 시도해주세요.";
    }
}
?>
<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>제출 완료</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container" style="text-align: center;">
        <?php if (isset($success) && $success): ?>
            <h1 style="color: var(--success-color);">제출 완료! 🎉</h1>
            <p class="subtitle" style="margin-top: 1rem; font-size: 1.2rem;">소중한 피드백 감사드립니다.</p>
            <p class="subtitle" style="margin-top: 1rem;">여러분의 귀중한 의견을 바탕으로 더 나은 사이트를 만들겠습니다.</p>
        <?php else: ?>
            <h1 style="color: #ef4444;">오류 발생</h1>
            <p class="subtitle" style="margin-top: 1rem;"><?= htmlspecialchars($error ?? '알 수 없는 오류가 발생했습니다.') ?></p>
        <?php endif; ?>
        
        <a href="index.php" class="btn-submit" style="display: inline-block; width: auto; padding: 1rem 3rem; text-decoration: none; margin-top: 2rem;">설문조사로 돌아가기</a>
    </div>
</body>
</html>
