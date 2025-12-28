<!DOCTYPE html>
<html lang="ko">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>렛츠단양 - 로그인</title>
  <link rel="stylesheet" href="./css/login.css" type="text/css">
  <?php include('./php/header.php'); ?>

  <main>    
    <div class="back">
      <a href="index.php" title="뒤로가기"><i class="bi bi-chevron-left"></i></a>
      <h2 class="title">로그인</h2>
    </div>
    <section class="login_form">
      <h2>로그인</h2>
      <form name="로그인" method="post" action="./php/login_check.php" onsubmit="return form_check();">
        <fieldset>
          <legend>로그인</legend>
          <p>
            <label for="mb_id">아이디</label>
            <input type="text" placeholder="아이디를 입력해주세요" name="mb_id" id="mb_id" class="form-control">
            <input type="checkbox" id="id_check" class="form-check-input" style="padding-top:6px;">
            <label for="id_check" class="la_check form-check-label">아이디 저장</label>
          </p>
          <p>
            <label for="mb_password">비밀번호</label>
            <input type="password" placeholder="패스워드를 입력해주세요" name="mb_password" id="mb_password" class="form-control">
          </p>
          <p>
            <input type="submit" value="로그인" id="login_btn" class="btn submit btn100">
            <input type="reset" value="취소" id="cancle_btn" class="btn cancle btn100">
          </p>
          <p class="searegi">
            <a href="#" title="아이디 찾기">아이디 찾기</a>
            <a href="#" title="비밀번호 변경">비밀번호 찾기</a>
            <a href="register.php" title="회원가입">회원가입</a>
          </p>
        </fieldset>
      </form>
    </section>
    <section class="sns_login">
      <h3>간편로그인</h3>
      <div class="links">
        <a href="#none" title="네이버로그인"><img src="./img/naver.png" alt="네이버"></a>
        <a href="javascript:void(0);" onclick="kakaoLogin()" title="카카오로그인"><img src="./img/kakao.png" alt="카카오"></a>
        <a href="#none" title="구글로그인"><img src="./img/google.png" alt="구글"></a>
        <a href="#none" title="애플로그인"><img src="./img/apple.png" alt="애플"></a>
      </div>
    </section>
  </main>

  <?php include('./php/footer.php'); ?>

  <!-- 자바스크립트 쿠키생성파일 -->
  <script src="./script/javascript_cookie.js"></script>
  <!-- 카카오 간편로그인 -->
  <script src="https://developers.kakao.com/sdk/js/kakao.js"></script>
  <script src="./script/login.js"></script>
  <script>
    // 카카오 간편로그인
    Kakao.init('b8a94aac4972b1369199aa0b5126bd00');
    // sdk초기화여부판단 
    console.log(Kakao.isInitialized());
    //카카오로그인 
    function kakaoLogin() {
      //Kakao.Auth.authorize()
      Kakao.Auth.login({
        success: function (response) {
          Kakao.API.request({ 
            url: '/v2/user/me', success: function (response) {
              console.log(response)
              }, fail: function (error) { 
                console.log(error)
              }, 
              })
            }, fail: function (error) { 
              console.log(error) 
            }, 
          }) 
        } 

      //카카오로그아웃 
      function kakaoLogout() {
      if (Kakao.Auth.getAccessToken()) { 
        Kakao.API.request({
      url: '/v1/user/unlink',
      })
      .then(function(response) {
        console.log(response);
      })
      .catch(function(error) {
        console.log(error);
      });
      // Kakao.API.request({ 
      // url: '/v1/user/unlink', success: function (response) { 
      // console.log(response) 
      // }, fail: function (error) { 
      //   console.log(error) }, 
      //});
      Kakao.Auth.setAccessToken(undefined) 
    }}
    // 폼체크
    function form_check(){
      if(document.getElementById('mb_id').value.length<1){
        alert('아이디를 입력하지 않았습니다. 다시 확인하세요');
        document.getElementById('mb_id').focus();
        return false;
      }
      if(document.getElementById('mb_password').value.length<1){
        alert('비밀번호를 입력하지 않았습니다. 다시 확인하세요');
        document.getElementById('mb_password').focus();
        return false;
      }

      //비밀번호
      let pw = document.getElementById('mb_password').value;
      const resultDiv2 = document.getElementById('result2');   
      // 비밀번호 정규식
      const regex_pwd = /^(?!((?:[A-Za-z]+)|(?:[~!@#$%^&*()_+=]+)|(?:[0-9]+))$)[A-Za-z\d~!@#$%^&*()_+=]{8,16}$/;
      // 비밀번호
      if( !regex_pwd.test(pw) ) {
        // alert("비밀번호는 8자 이상의 영문,숫자,특수문자 사용해야합니다");
        resultDiv2.innerHTML="비밀번호는 8자 이상의 영문,숫자,특수문자 사용해야합니다";
        resultDiv2.style.color="red"
        document.getElementById('pw').focus();
        return false;
      }
    }
  </script>
</body>
</html>