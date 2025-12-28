<?php
  include('./php/dbconn.php');
  $mb_id = $_SESSION['ss_mb_id'];
  // echo $mb_id;
?>
<!DOCTYPE html>
<html lang="ko">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>렛츠단양</title>
  <!-- 파비콘 -->
  <link rel="apple-touch-icon" sizes="180x180" href="./img/apple-touch-icon.png">
  <link rel="icon" type="image/png" sizes="32x32" href="./img/favicon-32x32.png">
  <link rel="icon" type="image/png" sizes="16x16" href="./img/favicon-16x16.png">
  <link rel="manifest" href="/site.webmanifest">
  <!-- 스와이퍼 -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
  <!-- 부트스트랩 css -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" type="text/css">
  <!-- 부트스트랩 js -->  
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <!-- 부트스트랩 아이콘 -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <!-- rest.css -->
  <link rel="stylesheet" href="./css/reset.css" type="text/css">
  <!-- base.css -->
  <link rel="stylesheet" href="./css/base.css" type="text/css">
  <!-- common.css -->
  <link rel="stylesheet" href="./css/common.css" type="text/css">
  <!-- index.css -->
  <link rel="stylesheet" href="./css/index.css" type="text/css">
</head>
<body>
  <header>
    <div class="h_wrap">
      <h1>
        <a href="index.php" title="메인페이지바로가기"><img src="./img/렛츠단양-로고.png" alt="상단로고"></a>
      </h1>
      <ul class="etc">
        <li class="nav-item dropdown">
          <i class="bi bi-globe dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false" role="tablist"></i>
          <ul class="dropdown-menu">
            <li class="dropdown-item"><a href="#none">KO</a></li>
            <li class="dropdown-item"><a href="#none">EN</a></li>
          </ul>
        </li>
        <li><i class="bi bi-list" style="font-size: 28px"></i></li>
      </ul>
    </div>

    <!-- 전체메뉴 -->
    <div class="a_gnb">
      <h2><a href="index.php"><img src="./img/렛츠단양-로고.png" alt="전체메뉴 상단로고"></a></h2>
      <i class="bi bi-x-lg"></i>
      <!-- 회원정보 -->
      <div class="user">
        <h3>회원정보</h3>
        <?php
          // echo $mb_id;
          if(isset($_SESSION['ss_mb_id'])){
            //echo '로그인 성공';
            echo  "<p>" . "'$mb_id'님" . " 어서오세요.</p>";
            echo "<a href='./php/logout.php' title='로그아웃' class='btn cancle'>로그아웃</a>";
          }else{
            echo "<p>로그인을 통해 더욱 다양한 혜택을 누리세요!</p>";
            echo "<a href='login.php' title='로그인' class='btn submit'>로그인</a>";
          }
        ?>
      </div>
      <div class="accordion" id="accordionExample">
        <div class="accordion-item">
          <h2 class="accordion-header">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="false" aria-controls="collapseTwo">
              렛츠단양
            </button>
          </h2>
          <div id="collapseOne" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
            <ul class="accordion-body">
              <li><a href="#none" title="렛츠단양소개">렛츠단양소개</a></li>
              <li><a href="#none" title="단양소개">단양소개</a></li>
            </ul>
          </div>
        </div>
        <div class="accordion-item">
          <h2 class="accordion-header">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
              렛츠단양투어
            </button>
          </h2>
          <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
            <ul class="accordion-body">
              <li><a href="#none" title="투어소개">투어소개</a></li>
              <li><a href="#none" title="투어예약">투어예약</a></li>
            </ul>
          </div>
        </div>
        <div class="accordion-item">
          <h2 class="accordion-header">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
              렛츠단양추천
            </button>
          </h2>
          <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
            <ul class="accordion-body">
              <li><a href="#none" title="장소추천">장소추천</a></li>
              <li><a href="#none" title="먹거리추천">먹거리추천</a></li>
            </ul>
          </div>
        </div>
        <div class="accordion-item">
          <h2 class="accordion-header">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseThree">
              게시판
            </button>
          </h2>
          <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
            <ul class="accordion-body">
              <li><a href="list.php" title="공지사항">공지사항</a></li>
              <li><a href="list.php" title="리뷰게시판">리뷰게시판</a></li>
            </ul>
          </div>
        </div>
        <div class="accordion-item">
          <h2 class="accordion-header">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFive" aria-expanded="false" aria-controls="collapseThree">
              고객센터
            </button>
          </h2>
          <div id="collapseFive" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
            <ul class="accordion-body">
              <li><a href="#none" title="제휴안내">제휴안내</a></li>
              <li><a href="#none" title="자주하는질문">자주하는질문</a></li>
              <li><a href="#none" title="1:1안내">1:1안내</a></li>
            </ul>
          </div>
        </div>
      </div>
      <ul class="h_sns">
        <li><a href="#none" title="페이스북"><i class="bi bi-facebook"></i></a></li>
        <li><a href="#none" title="인스타그램"><i class="bi bi-instagram"></i></a></li>
        <li><a href="#none" title="유튜브"><i class="bi bi-youtube"></i></a></li>
      </ul>
      <div class="ad" style="clear: both; background-image: url(./img/ad1.jpg); background-size: cover; background-repeat: no-repeat; background-position: 0px -50px; width: 95%; height: 100px;"><a href="#none" title="광고"></a></div>
    </div>    
  </header>

  <main>
    <!-- 메인슬라이드 -->
    <div id="carouselExampleIndicators" class="carousel slide">
      <div class="carousel-indicators">
        <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
        <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1" aria-label="Slide 2"></button>
        <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2" aria-label="Slide 3"></button>
        <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="3" aria-label="Slide 4"></button>
      </div>
      <div class="carousel-inner">
        <div class="carousel-item active px-2" style="background-image: url(./img/main0.jpg); background-size: cover; background-repeat: no-repeat;">
          <div class="carousel-caption">
            <h5>단양, 여기</h5>
            <p>찬란하고 아름다운 단양 팔경과 체험, 문화 관광을 안내합니다.</p>
          </div>
        </div>
        <div class="carousel-item px-2" style="background-image: url(./img/main1.jpg); background-size: cover; background-repeat: no-repeat;">
          <div class="carousel-caption">
            <h5>단양, 여기</h5>
            <p>찬란하고 아름다운 단양 팔경과 체험, 문화 관광을 안내합니다.</p>
          </div>
        </div>
        <div class="carousel-item px-2" style="background-image: url(./img/main2.jpg); background-size: cover; background-repeat: no-repeat;">
          <div class="carousel-caption">
            <h5>단양, 여기</h5>
            <p>찬란하고 아름다운 단양 팔경과 체험, 문화 관광을 안내합니다.</p>
          </div>
        </div>
        <div class="carousel-item px-2" style="background-image: url(./img/main3.jpg); background-size: cover; background-repeat: no-repeat;">
          <div class="carousel-caption">
            <h5>단양, 여기</h5>
            <p>찬란하고 아름다운 단양 팔경과 체험, 문화 관광을 안내합니다.</p>
          </div>
        </div>
      </div>
      <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev" style="bottom:-60px">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next" style="bottom:-60px">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
      </button>
    </div>
    <!-- 단양8경 -->
    <section class="d_8">
      <h2 class="m_title_c">단양팔경</h2>
      <p class="s_title_c">자연 속에서 쉬고 즐기며 힐링할 수 있는 아름다운 단양</p>
      <div class="grid">
        <div>
          <a href="#none" title="하선암바로가기">
            <img src="./img/하선암.png" alt="하선암">
            <span class="name_8">하선암</span>
          </a>
        </div>
        <div>
          <a href="#none" title="중선암바로가기">
            <img src="./img/중선암.png" alt="중선암">
            <span class="name_8">중선암</span>
          </a>
        </div>
        <div>
          <a href="#none" title="상선암바로가기">
            <img src="./img/상선암.png" alt="상선암">
            <span class="name_8">상선암</span>
          </a>
        </div>
        <div>
          <a href="#none" title="사인암바로가기">
            <img src="./img/사인암.png" alt="사인암">
            <span class="name_8">사인암</span>
          </a>
        </div>
        <div>
          <a href="#none" title="구담봉바로가기">
            <img src="./img/구담봉.png" alt="구담봉">
            <span class="name_8">구담봉</span>
          </a>
        </div>
        <div>
          <a href="#none" title="옥순봉바로가기">
            <img src="./img/옥순봉.png" alt="옥순봉">
            <span class="name_8">옥순봉</span>
          </a>
        </div>
        <div>
          <a href="#none" title="도담삼봉바로가기">
            <img src="./img/도담삼봉.png" alt="도담삼봉">
            <span class="name_8">도담삼봉</span>
          </a>
        </div>
        <div>
          <a href="#none" title="">
            <img src="./img/석문.png" alt="석문">
            <span class="name_8">석문</span>
          </a>
        </div>
      </div>
      <a href="#none" title="더보기" class="more_btn">더보기<i class="bi bi-chevron-right"></i></a>
    </section>
    <div class="ad" style="background-image: url(./img/ad1.jpg); background-size: cover; background-repeat: no-repeat; background-position: 0px -20px; width: 100%; height: 180px;"></div>

    <!-- 테마코스 추천장소 -->
    <section class="tab_con">
      <!-- 탭 메뉴 -->
      <ul class="nav nav-tabs" id="myTab" role="tablist">
        <li class="nav-item" role="presentation">
          <a class="nav-link active" id="theme-tab" data-bs-toggle="tab"
            data-bs-target="#theme" role="tab" aria-controls="theme"
            aria-selected="true">테마코스</a>
        </li>
        <li class="nav-item" role="presentation">
          <a class="nav-link" id="recome-tab" data-bs-toggle="tab"
            data-bs-target="#recome" role="tab"
            aria-controls="recome" aria-selected="false">추천장소</a>
        </li>
      </ul>
      
      <!-- 내용 -->
      <div class="tab-content" id="myTabContent">
        <div class="tab-pane fade show active" id="theme" role="tabpanel" aria-labelledby="theme-tab">
          <a href="#none" title="효도여행코스" class="g_cont" style="background-image: url(./img/theme1.jpg); background-size: cover;">
            <p>부모님과의 여행</p>
            <h3>효도여행코스</h3>
          </a>
          <a href="#none" title="가족여행코스" class="g_cont" style="background-image: url(./img/theme2.jpg); background-size: cover;">
            <p>아이들과 함께</p>
            <h3>가족여행코스</h3>
          </a>
          <a href="#none" title="커플여행코스" class="g_cont" style="background-image: url(./img/theme3.jpg); background-size: cover;">
            <p>연인과 함께</p>
            <h3>커플여행코스</h3>
          </a>
          <a href="#none" title="1인여행코스" class="g_cont" style="background-image: url(./img/theme4.jpg); background-size: cover; background-position: 0px -140px; color: #fff;">
            <p>자유로운 영혼</p>
            <h3>1인여행코스</h3>
          </a>
        </div>
        <div class="tab-pane fade" id="recome" role="tabpanel" aria-labelledby="recome-tab">
          <a href="#none" title="스카이라운지" class="g_cont" style="background-image: url(./img/recome1.jpg); background-size: cover; background-position: 0px -140px; color: #fff;">
            <p>단양 경치가 한눈에!</p>
            <h3>만천하 스카이워크</h3>
          </a>
          <a href="#none" title="가족여행코스" class="g_cont" style="background-image: url(./img/recome2.jpg); background-size: cover; background-position: 0px -140px; color: #fff;">
            <p>시원한 여름을 보내고 싶다면?</p>
            <h3>고수동굴</h3>
          </a>
          <a href="#none" title="커플여행코스" class="g_cont" style="background-image: url(./img/recome3.jpg); background-size: cover; color: #fff;">
            <p>액티비티의 끝판왕</p>
            <h3>패러글라이딩</h3>
          </a>
          <a href="#none" title="1인여행코스" class="g_cont" style="background-image: url(./img/recome4.jpg); background-size: cover; color: #fff;">
            <p>천태종의 살아있는 역사</p>
            <h3>구인사</h3>
          </a>
        </div>
      </div>        
      <div class="reser">
        <h2 class="m_title_c">투어예약</h2>
        <p class="s_title_c">렛츠단양만의 특별한 투어, 지금 예약하세요!</p>
        <button class="btn center">예약하러가기</button>
      </div>
    </section>

    <!-- 쇼핑 -->
    <section class="shop">
      <div>
        <h2 class="m_title_l">쇼핑</h2>
        <p class="s_title_l" style="float: left;">꼭! 사야하는 단양 기념품&특산품</p>
        <a href="#none" title="더보기" class="more_btn" style="float: right; padding: 18px 2% 0 0;">더보기<i class="bi bi-chevron-right"></i></a>
        </div>

      <!-- 쇼핑콘텐츠 -->
      <div class="swiper mySwiper">
        <div class="swiper-wrapper">
          <div class="swiper-slide card">
            <img src="./img/shop1.jpg" class="card-img-top" alt="치킨">
            <div class="card-body">
              <h5 class="card-title">아주 맛있는 단양 치킨</h5>
              <p class="card-text">단양 토박이가 추천하는 진짜 치킨</p>
              <p class="card-text price">18,000원(2000원 할인)</p>
              <small>단양치킨</small>
              <i class="bi bi-heart"></i>
            </div>
          </div>
          <div class="swiper-slide card">
            <img src="./img/shop2.jpg" class="card-img-top" alt="떡갈비">
            <div class="card-body">
              <h5 class="card-title">단양 특미! 마늘 떡갈비</h5>
              <p class="card-text">단양에서 꼭 먹어야하는 메뉴</p>
              <p class="card-text price">25,000원 (5000원 할인)</p>
              <small>단양떡갈비</small>
              <i class="bi bi-heart"></i>
            </div>
          </div>
          <div class="swiper-slide card">
            <img src="./img/shop3.jpg" class="card-img-top" alt="마늘빵">
            <div class="card-body">
              <h5 class="card-title">마늘과 꿀의 만남, 단양 마늘빵</h5>
              <p class="card-text">단양에서 꼭 먹어야하는 메뉴</p>
              <p class="card-text price">8,000원</p>
              <small>단양마늘빵</small>
              <i class="bi bi-heart"></i>
            </div>
          </div>
          <div class="swiper-slide card">
            <img src="./img/shop4.jpg" class="card-img-top" alt="만두">
            <div class="card-body">
              <h5 class="card-title">방송 출연! 단양만두</h5>
              <p class="card-text">여러 방송에 등장한 그 만두!</p>
              <p class="card-text price">12,000원</p>
              <small>단양만두</small>
              <i class="bi bi-heart"></i>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- 리뷰 -->
    <section class="review">
      <div>
        <h2 class="m_title_l">리뷰</h2>
        <p class="s_title_l" style="float: left;">생생 리뷰 찐찐 리뷰</p>
        <a href="#none" title="더보기" class="more_btn" style="float: right; padding-top: 18px;">더보기<i class="bi bi-chevron-right"></i></a>
      </div>
      <!-- 리뷰콘텐츠 -->
      <!-- Swiper -->
      <div class="swiper mySwiper2">
        <div class="swiper-wrapper">
          <div class="swiper-slide card">
            <img src="./img/rev1.jpg" class="card-img-top" alt="리뷰" style="background-color: #ccc;">
            <div class="card-body">
              <p class="card-text">'도담'이라는 뜻은 섬이 호수 같다고 하여 온 말이고, ‘삼봉’은 가운데의 장군봉과 양 옆의 첩봉, 처봉을 통틀어 부르는 말인데요.장군봉에는 삼도정이라고 불리는 정자가 있어 더욱 아름다운 운치를 자아냅니다. 유람선이나 모터보트를 이용하면 도담삼봉을 더욱 가까이서 볼 수 있으니 참고하세요.</p>
            </div>
          </div>
          <div class="swiper-slide card">
            <img src="./img/rev2.jpg" class="card-img-top" alt="리뷰2" style="background-color: #ccc;">
            <div class="card-body">
              <p class="card-text">패러글라이딩 활공장에 문을 연 '카페 산'은 패러글라이더 사이에 입소문이 나면서 알려졌는데요. 직접 패러글라이딩을 하는 것은 물론, 높게 펼쳐진 하늘을 배경으로 구경하면서 대리만족하기에도 안성맞춤입니다. 요즘은 경치를 즐기고 사진을 찍기 위해 방문하는 사람이 많은데요.</p>
            </div>
          </div>
          <div class="swiper-slide card">
            <img src="./img/rev3.jpg" class="card-img-top" alt="리뷰3" style="background-color: #ccc;">
            <div class="card-body">
              <p class="card-text">2022년 충청북도가 추천한 한국관광공사가 선정한 안심 관광지에 올라 연중 많은 여행객들이 끊이지 않고 찾아오고 있는데요. 전망대 꼭대기를 향해 나선형 보도를 따라 빙글빙글 올라가는 내내 파노라마로 다가오는 풍경을 흥미롭게 감상할 수 있습니다.</p>
            </div>
          </div>
          <div class="swiper-slide card">
            <img src="./img/rev4.jpg" class="card-img-top" alt="리뷰4" style="background-color: #ccc;">
            <div class="card-body">
              <p class="card-text">가슴이 뻥 뚫리는 전망이 일품으로 카페 외부에 의자와 포토존을 만들어놓아 하늘을 수놓은 페러글라이딩 낙하산과 함께 사진을 남길 수 있습니다. 단양에서 꼭 해봐야할 액티비티 즐기기 좋은 곳을 찾는다면? 온가족이 함께 즐길 수 있는 뷰맛집 & 액티비티 카페, '카페 산'을 추천합니다.</p>
            </div>
          </div>
        </div>
        <div class="swiper-pagination"></div>
      </div>
    </section>

    <!-- 공지 -->
    <section class="notice">
      <div style="padding: 50px 2% 0 2%;">
        <h2 class="m_title_l" style="padding-left: 2%;">공지</h2>
        <p class="s_title_l" style="float: left; padding-left: 2%;">새로운 소식을 접하세요!</p>
        <a href="list.php" title="더보기" class="more_btn" style="float: right; padding-top: 18px;">더보기<i class="bi bi-chevron-right"></i></a>
        </div>
      <ul class="notice_list">
        <li>
          <a href="#none" title="뉴스 바로가기">
            <h5>스마트도서관 서비스 일시 중단 안내</h5>
            <p class="text">관상어 체험 전시시설 설치 공사(구, 다누리도서관 위치)로 인하여 단양군립스마트도서관  운영이 잠정 제한됨을 안내드립니다.</p>
            <p class="no_date">2024-06-18</p>
          </a>
        </li>
        <li>
          <a href="#none" title="뉴스 바로가기">
            <h5>2024 단양 수상레포츠 사진 공모전 ”Dive In Danyang” 개최</h5>
            <p class="text">2024 단양 수상레포츠 사진 공모전 ”Dive In Danyang”을 아래와 같이 개최·접수하오니 많은 관심과 참여 부탁드립니다.</p>
            <p class="no_date">2024-06-18</p>
          </a>
        </li>
        <li>
          <a href="#none" title="뉴스 바로가기">
            <h5>2024 단양군 벚꽃 야경투어 알림</h5>
            <p class="text">"2024년 단양군 벚꽃 야경투어" 행사를 아래와 같이 알려드리니 많은 관심과 참여 부탁드립니다. </p>
            <p class="no_date">2024-06-18</p>
          </a>
        </li>
        <li>
          <a href="#none" title="뉴스 바로가기">
            <h5>단양관광관리공단 하절기 관광지 운영 알림</h5>
            <p class="text">저희 공단에서는 하절기 시설물 보호를 위해 캠핑장 및 야영시설을 아래와 같이 운영하오니 이용에 참고하시기 바랍니다.</p>
            <p class="no_date">2024-06-18</p>
          </a>
        </li>
      </ul>
    </section>
  </main>

  <?php include('./php/footer.php'); ?>
</body>
</html>