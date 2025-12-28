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