<?php
// Survey Form View
?>
<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>홈페이지 방문 피드백</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=Outfit:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>홈페이지 방문 피드백 부탁드립니다</h1>
            <p class="subtitle">소중한 시간 내어 피드백 주셔서 감사합니다.<br>여러분의 의견은 더 나은 사이트를 만드는 데 큰 도움이 됩니다.</p>
        </header>
        
        <form action="submit.php" method="POST">
            <!-- Q1 -->
            <div class="question-block">
                <div class="question-title">1. 어떤 경로로 이 사이트를 방문하셨나요?</div>
                <div class="options-group">
                    <label class="radio-label"><input type="radio" name="q1_path" value="검색 엔진 (Google, Naver 등)" required> 검색 엔진 (Google, Naver 등)</label>
                    <label class="radio-label"><input type="radio" name="q1_path" value="SNS (Instagram, Facebook, Threads 등)"> SNS (Instagram, Facebook, Threads 등)</label>
                    <label class="radio-label"><input type="radio" name="q1_path" value="지인 추천"> 지인 추천</label>
                    <label class="radio-label"><input type="radio" name="q1_path" value="포트폴리오/작품 링크"> 포트폴리오/작품 링크</label>
                    <label class="radio-label"><input type="radio" name="q1_path" value="우연히 발견"> 우연히 발견</label>
                    <label class="radio-label">
                        <input type="radio" name="q1_path" value="기타" id="q1_other_radio"> 기타
                        <input type="text" name="q1_other" id="q1_other_text" placeholder="직접 입력" disabled>
                    </label>
                </div>
            </div>

            <!-- Q2 -->
            <div class="question-block">
                <div class="question-title">2. 어떤 정보를 찾으러 오셨나요? (중복 선택 가능)</div>
                <div class="options-group">
                    <label class="checkbox-label"><input type="checkbox" name="q2_info[]" value="바이브 코딩 학습 자료"> 바이브 코딩 학습 자료</label>
                    <label class="checkbox-label"><input type="checkbox" name="q2_info[]" value="디자인/일러스트 작품"> 디자인/일러스트 작품</label>
                    <label class="checkbox-label"><input type="checkbox" name="q2_info[]" value="강의/워크샵 정보"> 강의/워크샵 정보</label>
                    <label class="checkbox-label"><input type="checkbox" name="q2_info[]" value="교수/전문가 프로필"> 교수/전문가 프로필</label>
                    <label class="checkbox-label"><input type="checkbox" name="q2_info[]" value="프로젝트 협업 문의"> 프로젝트 협업 문의</label>
                    <label class="checkbox-label"><input type="checkbox" name="q2_info[]" value="그냥 둘러보기"> 그냥 둘러보기</label>
                </div>
            </div>

            <!-- Q3 -->
            <div class="question-block">
                <div class="question-title">3. 사이트의 첫인상은 어떠셨나요?</div>
                <div class="options-group">
                    <label class="radio-label"><input type="radio" name="q3_impression" value="매우 인상적이고 독창적" required> 😍 매우 인상적이고 독창적</label>
                    <label class="radio-label"><input type="radio" name="q3_impression" value="깔끔하고 전문적"> 😊 깔끔하고 전문적</label>
                    <label class="radio-label"><input type="radio" name="q3_impression" value="평범하지만 무난함"> 😐 평범하지만 무난함</label>
                    <label class="radio-label"><input type="radio" name="q3_impression" value="약간 혼란스러움"> 😕 약간 혼란스러움</label>
                    <label class="radio-label"><input type="radio" name="q3_impression" value="개선이 많이 필요함"> 😞 개선이 많이 필요함</label>
                </div>
            </div>

            <!-- Q4 -->
            <div class="question-block">
                <div class="question-title">4. 원하는 정보를 찾기 쉬웠나요?</div>
                <div class="options-group">
                    <label class="radio-label"><input type="radio" name="q4_find" value="매우 쉬웠다 (직관적)" required> 매우 쉬웠다 (직관적)</label>
                    <label class="radio-label"><input type="radio" name="q4_find" value="쉬웠다 (조금 탐색 필요)"> 쉬웠다 (조금 탐색 필요)</label>
                    <label class="radio-label"><input type="radio" name="q4_find" value="보통이다"> 보통이다</label>
                    <label class="radio-label"><input type="radio" name="q4_find" value="어려웠다 (구조 파악 힘듦)"> 어려웠다 (구조 파악 힘듦)</label>
                    <label class="radio-label"><input type="radio" name="q4_find" value="찾지 못했다"> 찾지 못했다</label>
                </div>
            </div>

            <!-- Q5 -->
            <div class="question-block">
                <div class="question-title">5. 가장 인상 깊었거나 유용했던 콘텐츠는?</div>
                <p class="subtitle" style="font-size: 0.9rem; margin-bottom: 0.5rem;">예: 바이브 코딩 튜토리얼, 프로젝트 갤러리, 블로그 글 제목 등 구체적으로 적어주세요.</p>
                <textarea name="q5_useful" placeholder="답변을 입력해주세요..." required></textarea>
            </div>

            <!-- Q6 -->
            <div class="question-block">
                <div class="question-title">6. 이 사이트에 추가되었으면 하는 기능이나 콘텐츠는?</div>
                <div class="options-group">
                    <label class="checkbox-label"><input type="checkbox" name="q6_features[]" value="온라인 코딩 에디터/플레이그라운드"> 온라인 코딩 에디터/플레이그라운드</label>
                    <label class="checkbox-label"><input type="checkbox" name="q6_features[]" value="강의 일정/신청 시스템"> 강의 일정/신청 시스템</label>
                    <label class="checkbox-label"><input type="checkbox" name="q6_features[]" value="커뮤니티/댓글 기능"> 커뮤니티/댓글 기능</label>
                    <label class="checkbox-label"><input type="checkbox" name="q6_features[]" value="작품 다운로드/공유 기능"> 작품 다운로드/공유 기능</label>
                    <label class="checkbox-label"><input type="checkbox" name="q6_features[]" value="뉴스레터 구독"> 뉴스레터 구독</label>
                    <label class="checkbox-label">
                        <input type="checkbox" name="q6_features[]" value="기타" id="q6_other_check"> 기타
                        <input type="text" name="q6_other" id="q6_other_text" placeholder="직접 입력" disabled>
                    </label>
                </div>
            </div>

            <!-- Q7 -->
            <div class="question-block">
                <div class="question-title">7. 이 사이트를 다른 사람에게 추천하실 의향이 있나요?</div>
                <div class="range-slider">
                    <input type="range" name="q7_recommend" min="0" max="10" value="5" id="rangeInput" oninput="rangeValue.innerText = this.value">
                    <div class="range-labels">
                        <span>0 (절대 아니다)</span>
                        <span>5 (보통)</span>
                        <span>10 (적극 추천!)</span>
                    </div>
                </div>
                <div style="text-align: center; margin-top: 1rem; font-weight: bold;">
                    선택 점수: <span id="rangeValue" style="color: var(--accent-color); font-size: 1.2rem;">5</span>
                </div>
            </div>

            <button type="submit" class="btn-submit">제출하기</button>

            <div class="footer-text">
                <p>🙏 소중한 피드백은 사이트 개선에 직접 반영됩니다.</p>
                <p>문의: <a href="mailto:jvisualschool@gmail.com">jvisualschool@gmail.com</a> | 웹사이트: <a href="https://jvibeschool.net/" target="_blank">jvibeschool.net</a></p>
                <p style="font-size: 0.8rem; margin-top: 0.5rem; opacity: 0.7;">*이 설문조사는 jvibeschool.net 방문자 경험 개선을 위해 진행됩니다.*</p>
            </div>
        </form>
    </div>

    <script>
        // Q1 기타 라디오 버튼 연동
        const q1Radios = document.querySelectorAll('input[name="q1_path"]');
        const q1OtherText = document.getElementById('q1_other_text');
        q1Radios.forEach(r => {
            r.addEventListener('change', function() {
                if (document.getElementById('q1_other_radio').checked) {
                    q1OtherText.disabled = false;
                    q1OtherText.focus();
                } else {
                    q1OtherText.disabled = true;
                    q1OtherText.value = '';
                }
            });
        });

        // Q6 기타 체크박스 연동
        const q6OtherCheck = document.getElementById('q6_other_check');
        const q6OtherText = document.getElementById('q6_other_text');
        q6OtherCheck.addEventListener('change', function() {
            if (this.checked) {
                q6OtherText.disabled = false;
                q6OtherText.focus();
            } else {
                q6OtherText.disabled = true;
                q6OtherText.value = '';
            }
        });
    </script>
</body>
</html>
