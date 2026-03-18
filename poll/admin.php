<?php
require 'db.php';

try {
    $stmt = $pdo->query("SELECT * FROM feedback ORDER BY id DESC");
    $feedbacks = $stmt->fetchAll();
} catch (\PDOException $e) {
    die("데이터베이스 연결 실패: " . $e->getMessage());
}

$total = count($feedbacks);
$avg_score = 0;
$paths = [];
$purposes = [];
$score_counts = array_fill(0, 11, 0); // 0-10 점수
$impressions = [];

if ($total > 0) {
    $sum_score = 0;
    foreach ($feedbacks as $f) {
        $paths[$f['q1_path']] = ($paths[$f['q1_path']] ?? 0) + 1;
        $impressions[$f['q3_impression']] = ($impressions[$f['q3_impression']] ?? 0) + 1;
        
        $q2 = json_decode($f['q2_info'], true);
        if (is_array($q2)) {
            foreach ($q2 as $item) {
                $purposes[$item] = ($purposes[$item] ?? 0) + 1;
            }
        }

        $s = (int)$f['q7_recommend'];
        $sum_score += $s;
        $score_counts[$s]++;
    }
    $avg_score = round($sum_score / $total, 1);
    
    // Sort array descending by counts for the bar chart
    arsort($purposes);
    arsort($paths);
}

// Convert for JS
$js_paths_labels = json_encode(array_keys($paths));
$js_paths_data = json_encode(array_values($paths));

$js_purposes_labels = json_encode(array_keys($purposes));
$js_purposes_data = json_encode(array_values($purposes));

$js_scores_labels = json_encode(array_keys($score_counts));
$js_scores_data = json_encode(array_values($score_counts));

?>
<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>설문 결과 대시보드</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { padding: 0; display: block; }
        .admin-header {
            background: rgba(0,0,0,0.3);
            padding: 2.5rem;
            text-align: center;
            border-bottom: 1px solid var(--glass-border);
        }
        .admin-header h1 { margin-bottom: 0.5rem; }
        .stats-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2.5rem;
        }
        .stat-card {
            background: var(--glass-bg);
            border: 1px solid var(--glass-border);
            border-radius: 16px;
            padding: 1.5rem;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        .stat-card h3 { color: var(--text-secondary); font-size: 1.1rem; margin-bottom: 0.5rem; }
        .stat-card .value { font-size: 2.5rem; font-weight: 700; color: var(--accent-hover); }
        .charts-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            margin-bottom: 2.5rem;
        }
        .chart-box {
            background: rgba(0,0,0,0.2);
            border-radius: 16px;
            padding: 1.5rem;
            border: 1px solid var(--glass-border);
        }
        @media (max-width: 768px) {
            .charts-row { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <div class="admin-header">
        <h1>📊 설문조사 통계 & 결과 대시보드</h1>
        <p class="subtitle">방문자 피드백을 한눈에 분석하고 확인할 수 있습니다.</p>
    </div>

    <div class="admin-container" style="margin: 0 auto; max-width: 1300px;">
        <!-- KPI Cards -->
        <div class="stats-cards">
            <div class="stat-card">
                <h3>총 설문 응답</h3>
                <div class="value"><?= $total ?>명</div>
            </div>
            <div class="stat-card">
                <h3>평균 추천 점수</h3>
                <div class="value" style="color: #10b981;"><?= $avg_score ?> / 10</div>
            </div>
            <div class="stat-card">
                <h3>가장 많은 방문 목적</h3>
                <div class="value" style="font-size: 1.8rem; color: #e879f9;">
                    <?= $total > 0 ? htmlspecialchars(array_keys($purposes)[0]) : '-' ?>
                </div>
            </div>
        </div>

        <?php if ($total > 0): ?>
        <!-- Charts Grid -->
        <div class="charts-row">
            <div class="chart-box">
                <center><h3 style="margin-bottom: 1rem;">유입 경로 분포</h3></center>
                <canvas id="pathChart"></canvas>
            </div>
            <div class="chart-box">
                <center><h3 style="margin-bottom: 1rem;">방문 목적 TOP 순위</h3></center>
                <canvas id="purposeChart"></canvas>
            </div>
        </div>
        <div class="charts-row">
            <div class="chart-box" style="grid-column: 1 / -1;">
                <center><h3 style="margin-bottom: 1rem;">사이트 추천 점수 분포</h3></center>
                <canvas id="scoreChart" style="max-height: 250px;"></canvas>
            </div>
        </div>
        
        <script>
            Chart.defaults.color = '#cbd5e1';
            Chart.defaults.font.family = 'Inter, Outfit, sans-serif';

            // 1. Path Pie Chart
            new Chart(document.getElementById('pathChart'), {
                type: 'doughnut',
                data: {
                    labels: <?= $js_paths_labels ?>,
                    datasets: [{
                        data: <?= $js_paths_data ?>,
                        backgroundColor: ['#8b5cf6', '#e879f9', '#3b82f6', '#10b981', '#f59e0b', '#ef4444'],
                        borderWidth: 0,
                        hoverOffset: 4
                    }]
                },
                options: { plugins: { legend: { position: 'right' } } }
            });

            // 2. Purpose Bar Chart
            new Chart(document.getElementById('purposeChart'), {
                type: 'bar',
                data: {
                    labels: <?= $js_purposes_labels ?>,
                    datasets: [{
                        label: '응답 수',
                        data: <?= $js_purposes_data ?>,
                        backgroundColor: 'rgba(139, 92, 246, 0.7)',
                        borderColor: '#8b5cf6',
                        borderWidth: 1,
                        borderRadius: 5
                    }]
                },
                options: { 
                    indexAxis: 'y',
                    plugins: { legend: { display: false } },
                    scales: { x: { beginAtZero: true } }
                }
            });

            // 3. Score Line Chart
            new Chart(document.getElementById('scoreChart'), {
                type: 'line',
                data: {
                    labels: <?= $js_scores_labels ?>,
                    datasets: [{
                        label: '응답자 수',
                        data: <?= $js_scores_data ?>,
                        borderColor: '#10b981',
                        backgroundColor: 'rgba(16, 185, 129, 0.2)',
                        fill: true,
                        tension: 0.4,
                        borderWidth: 3,
                        pointBackgroundColor: '#10b981',
                        pointRadius: 5
                    }]
                },
                options: {
                    plugins: { legend: { display: false } },
                    scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
                }
            });
        </script>
        <?php endif; ?>

        <!-- Table View -->
        <h2 style="margin-bottom: 1rem; margin-top: 1rem;">📋 상세 응답 목록</h2>
        <div style="background: var(--glass-bg); padding: 2rem; border-radius: 16px; border: 1px solid var(--glass-border);">
            <?php if ($total > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>유입 경로</th>
                        <th>방문 목적</th>
                        <th>첫인상</th>
                        <th>정보 접근성</th>
                        <th style="min-width: 250px;">유용한 콘텐츠</th>
                        <th>추가 기능</th>
                        <th>추천 점수</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($feedbacks as $row): ?>
                    <tr>
                        <td style="font-weight: bold; color: var(--accent-hover);">#<?= $row['id'] ?></td>
                        <td>
                            <?= htmlspecialchars($row['q1_path']) ?>
                            <?php if ($row['q1_path'] === '기타' && !empty($row['q1_other'])): ?>
                                <br><span class='badge'><?= htmlspecialchars($row['q1_other']) ?></span>
                            <?php endif; ?>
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
