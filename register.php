<!-- 회원가입폼 -->
<?php 
  // db연결을 위한 주소
  include('./php/dbconn.php');

  //세션정보가 있다면 회원수정
  if(isset($_SESSION['ss_mb_id'])){
    $mb_id = $_SESSION['ss_mb_id']; //세션 아이디를 'mb_id'변수에 저장
    //회원정보를 조회하는 sql쿼리문을 통해 화면에 출력
    $sql = "select * from pro3_member where mb_id = '$mb_id'"; //데이터베이스에서 조회한 아이디는 세션아이디와 같다.. id가 일치하는 자료를 검색
    $result = mysqli_query($conn, $sql);
    $mb = mysqli_fetch_assoc($reslut);
    mysqli_close();

    $mode = 'modify'; //회원수정
    $title = '회원수정';
    $sub_title = '';
    $modify_mb_info = 'readonly';
    $href = './index.php'; //회원수정을 마치면 회원정보리스트로 이동

  }else{//세션정보가 없다면 신규가입(회원가입)
    $mode = 'insert';
    $title = '회원가입';
    $sub_title = '회원이 되어 다양한 혜택을 경험해보세요!';
    $modify_mb_info = '';
    $href = './login.php'; //로그인 화면 이동
  }
?>

<html lang="ko">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>렛츠단양 - <?php echo $title ?></title>
  <?php include('./php/header.php'); ?>
  <style>
    main{
      padding-top:100px;
      width:96%; margin: 0 auto;
    }
    .register_form h2{display:none;}
    /* 모달서식 */
    .modal{
      width: 100%; height: 100%; 
      background-color: red; 
      position: fixed; top: 0; left: 0;
      font-weight: bold; z-index: 99999;
    }
    .modal{background:#fff;}
  </style>
  <main>
    <div class="back">
      <a href="javascript:window.history.back();" title="뒤로가기"><i class="bi bi-chevron-left"></i></a>
      <h2><?php echo $title ?></h2>
    </div>
    <section class="register_form">
      <h2>회원가입</h2>
      <form name="회원가입" method="post" action="./php/regi_input.php" onsubmit="return formCheck();">
        <fieldset>
          <legend>회원가입</legend>
          
          <!-- 아이디입력 -->
          <p>
            <label for="mb_id">아이디</label>
            <span class="input-group">
              <input type="text" placeholder="아이디 입력(6~20자)" name="mb_id" id="mb_id" class="form-control"  aria-label="Username" style="margin:0">
              <input type="button" id="id_check" value="중복확인" class="btn submit">
            </span>
          </p>
          <!-- 비밀번호입력 -->
          <p>
            <label for="mb_password">비밀번호</label>
            <input type="password" placeholder="비밀번호 입력(문자, 숫자, 특수문자 포함 8~20자)" name="mb_password" id="mb_password" class="form-control">
          </p>
          <!-- 비밀번호확인 -->
          <p>
            <label for="mb_password2">비밀번호 확인</label>
            <input type="password" placeholder="비밀번호 재입력" name="mb_password2" id="mb_password2" class="form-control">
          </p>
          <!-- 이름입력 -->
          <p>
            <label for="mb_name">이름</label>
            <input type="text" placeholder="이름을 입력해주세요" name="mb_name" id="mb_name" class="form-control">
          </p>
          <!-- 전화번호입력 -->
          <p>
            <label for="mb_tel">전화번호</label>
            <input type="text" placeholder="전화번호 입력('-'를 제외한 11자리 입력)" name="mb_tel" id="mb_tel" class="form-control">
          </p>
          <!-- 이메일입력 -->
          <p>
            <label for="mb_email">이메일 주소</label>
            <input type="email" placeholder="userid@domain.com" name="mb_email" id="mb_email" class="form-control">
          </p>          
          <!-- 개인정보 보호 이용 동의서 -->
          <p>
            <span style="float:left; font-size:var(--f_16); margin: 2px 0; font-weight:bold">개인정보이용동의서</span>
            <a href="#none" title="개인정보이용동의서보기" style="float:right; padding-top:4px; font-size:var(--f_14);" id='view_more'>자세히보기</a>
          </p>
          <p style="clear:both">
            <input type="checkbox" id="ch_btn" class="form-check-input">
            <label for="ch_btn" class="form-check-label">위 사항에 동의합니다.</label>
          </p>
          <!-- 가입/취소버튼 -->
          <p>
            <input type="submit" id="join_btn" value="가입하기" class="btn submit btn100">
            <a href="<?php echo $href ?>" title="" class="btn cancle btn100">가입취소</a>
          </p>
        </fieldset>
      </form>
    </section>
  </main>

  <?php include('./php/footer.php'); ?>
  <script src="./script/register.js"></script>
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.2.4/jquery.min.js"></script>
  <script>
    $(document).ready(function(){

      // 개인정보동의서
      let modal = `
      <div class="modal"> 
        <div class="m_inner"> 
          <h3>개인정보이용동의서</h3>
          <p>dsfkalfjieakdjflka</p>
          <p><input type="button" value="닫기" id="btn02"></p>
        </div>
      </div>`;
      
      $('#view_more').click(function(){
        // alert('dafdsa');
        $('body').append(modal);
      });

      $('#btn02').click(function(){
        $('.popup').hide();
      });

    });
  </script>
</body>
</html>