<?php
require 'db.php';

// Simple basic auth or secret token can be added here, omitting for simplicity in this task
// unless specifically requested. We will just show the dashboard.

try {
    $stmt = $pdo->query("SELECT * FROM feedback ORDER BY id DESC");
    $feedbacks = $stmt->fetchAll();
} catch (\PDOException $e) {
    die("데이터베이스 연결 실패: " . $e->getMessage());
}

?>
<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>설문 결과 관리자 페이지</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        body { padding: 0; display: block; }
        .admin-header {
            background: rgba(0,0,0,0.3);
            padding: 2rem;
            text-align: center;
            border-bottom: 1px solid var(--glass-border);
        }
        .admin-header h1 { margin-bottom: 0; }
    </style>
</head>
<body>
    <div class="admin-header">
        <h1>📊 설문 결과 대시보드</h1>
        <p class="subtitle" style="margin-top: 0.5rem;">총 <?= count($feedbacks) ?>개의 응답이 있습니다.</p>
    </div>

    <div class="admin-container" style="margin: 0 auto;">
        <div style="background: var(--glass-bg); padding: 2rem; border-radius: 16px; border: 1px solid var(--glass-border);">
            <?php if (count($feedbacks) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>유입 경로</th>
                        <th>방문 목적</th>
                        <th>첫인상</th>
                        <th>정보 접근성</th>
                        <th style="min-width: 200px;">유용한 콘텐츠</th>
                        <th>추가 기능</th>
                        <th>추천 점수</th>
                        <th>제출 일시</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($feedbacks as $row): ?>
                    <tr>
                        <td style="font-weight: bold; color: var(--accent-hover);">#<?= $row['id'] ?></td>
                        <td>
                            <?= htmlspecialchars($row['q1_path']) ?>
                            <?php if ($row['q1_path'] === '기타' && !empty($row['q1_other'])) {
                                echo "<br><span class='badge'>" . htmlspecialchars($row['q1_other']) . "</span>";
                            } ?>
                        </td>
                        <td>
                            <?php 
                                $q2 = json_decode($row['q2_info'], true);
                                if (is_array($q2)) {
                                    foreach ($q2 as $item) echo "<span class='badge'>".htmlspecialchars($item)."</span> ";
                                } else {
                                    echo htmlspecialchars($row['q2_info']);
                                }
                            ?>
                        </td>
                        <td><?= htmlspecialchars($row['q3_impression']) ?></td>
                        <td><?= htmlspecialchars($row['q4_find']) ?></td>
                        <td style="white-space: pre-wrap; word-break: break-all; font-size: 0.9rem;"><?= htmlspecialchars($row['q5_useful']) ?></td>
                        <td>
                            <?php 
                                $q6 = json_decode($row['q6_features'], true);
                                if (is_array($q6)) {
                                    foreach ($q6 as $item) {
                                        if ($item === '기타') continue;
                                        echo "<span class='badge'>".htmlspecialchars($item)."</span> ";
                                    }
                                    if (in_array('기타', $q6) && !empty($row['q6_other'])) {
                                        echo "<span class='badge' style='background:rgba(239,68,68,0.2); border-color:#ef4444;'>기타: " . htmlspecialchars($row['q6_other']) . "</span>";
                                    }
                                } else {
                                    echo htmlspecialchars($row['q6_features']);
                                }
                            ?>
                        </td>
                        <td style="text-align: center; font-size: 1.2rem; font-weight: bold; color: <?= $row['q7_recommend'] >= 8 ? '#10b981' : ($row['q7_recommend'] <= 4 ? '#ef4444' : '#f59e0b') ?>;">
                            <?= htmlspecialchars($row['q7_recommend']) ?>/10
                        </td>
                        <td style="font-size: 0.85rem; color: #94a3b8;"><?= htmlspecialchars($row['created_at']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php else: ?>
                <div style="text-align: center; padding: 4rem 0;">
                    <p style="font-size: 1.2rem; color: var(--text-secondary);">아직 설문 응답이 없습니다.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
