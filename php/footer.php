<footer>
    <div class="f_wrap">
      <h2><a href="index.html" title="메인페이지바로가기"><img src="./img/렛츠단양-로고.png" alt="하단로고"></a></h2>
      <ul class="f_etc">
        <li><a href="#none" title="회사소개">회사소개</a></li>
        <li><a href="#none" title="고객센터">고객센터</a></li>
        <li><a href="#none" title="광고/제휴문의">광고/제휴문의</a></li>
        <li><a href="#none" title="법적고지">법적고지</a></li>
        <li><a href="#none" title="이용약관">이용약관</a></li>
        <li><a href="#none" title="청소년보호정책">청소년보호정책</a></li>
        <li><a href="#none" title="이메일무단수집거부">이메일무단수집거부</a></li>
        <li><a href="#none" title="개인정보처리방침">개인정보처리방침</a></li>
      </ul>
      <ul class="f_sns">
        <li><a href="#none" title="페이스북"><i class="bi bi-facebook"></i></a></li>
        <li><a href="#none" title="인스타그램"><i class="bi bi-instagram"></i></a></li>
        <li><a href="#none" title="유튜브"><i class="bi bi-youtube"></i></a></li>
      </ul>
      <div class="address">
        <p>00북도 00군 00읍 00리 00건물 5층</p>
        <p>인터넷 뉴스 서비스 사업자 번호 000-00-0000</p>
        <p>(주)렛츠단양 대표이사 : 김대표</p>
        <address>Let’sDanyang. ALL RIGHTS RESERVED</address>
      </div>
    </div>
    <!-- 하단내비 -->
    <nav class="f_nav">
      
        <!-- 하단내비 2 -->
        <ul class="f_gnb2">
          <li>
            <a href="#none" title="홈">
              <i class="bi bi-headset"></i>
              <span>전화상담</span>
            </a>
          </li>
          <li>
            <a href="#none" title="검색">
              <i class="bi bi-chat-dots"></i>
              <span>채팅상담</span>
            </a>
          </li>
          <li>
            <a href="#none" title="마이페이지">
              <i class="bi bi-luggage-fill"></i>
              <span>짐보관</span>
            </a>
          </li>
          <li>
            <a href="#none" title="주차정보">
              <i class="bi bi-car-front-fill"></i>
              <span>주차정보</span>
            </a>
          </li>
        </ul>
      <div class="f_nav_wrap">

        <ul class="f_gnb">
          <li>
            <a href="#none" title="홈">
              <i class="bi bi-house-door"></i>
              <span>홈</span>
            </a>
          </li>
          <li>
            <a href="#none" title="검색">
              <i class="bi bi-search"></i>
              <span>검색</span>
            </a>
          </li>
          <li>
            <?php
              if(isset($_SESSION['ss_mb_id'])){
                echo  
                "<a href='#none' title='회원정보'>
                  <i class='bi bi-person-fill'></i>
                  <span>회원정보</span>
                </a>";
              }else{
                echo  
                "<a href='login.php' title='로그인'>
                  <i class='bi bi-person-fill'></i>
                  <span>로그인</span>
                </a>";
              }
            ?>
          </li>
          <li>
            <a href="#none" title="저장한 장소">
              <i class="bi bi-bookmark-fill"></i>
              <span>저장장소</span>
            </a>
          </li>
        </ul>
        
        <!-- 플러스버튼 -->
        <div class="f_more_bg">
          <span class="f_more_btn">
            <i class="bi bi-plus-lg"></i>
          </span>
        </div>
      </div>

    </nav>
    <a href="#" class="t_btn"><i class="bi bi-arrow-bar-up"></i></a>
  </footer>

  
  <!-- 스와이퍼 -->
  <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
  <!-- 제이쿼리 -->
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="./script/index.js"></script>