<!-- regi_input.php : register.php에서 전달받은 값을 데이터베이스에 입력 -->

<?php
  // db연결을 위한 주소
  include('dbconn.php');

  // 전달받은 값 변수에 담기
  $mb_id = trim($_POST['mb_id']); // trim 공백 제거
  $mb_pw = trim($_POST['mb_password']);
  $mb_name = trim($_POST['mb_name']);
  $mb_tel = trim($_POST['mb_tel']);
  $mb_email = trim($_POST['mb_email']);
  // 관심사는 배열로 출력해야함
  // $mb_hobby = isset($_POST['mb_hobby'])?implode(',', $_POST['mb_hobby']:"");
  $mb_hobby = $_POST['mb_hobby']?implode(',', $_POST['mb_hobby']):"";
  $mb_job = $_POST['mb_job']??""; //직업
  // 현지역시간으로 재설정
  date_default_timezone_set('Asia/Seoul');
  $mb_datetime = date('Y-m-d H:i:s', time());

  // 패스워드 암호화
  $mb_pw = password_hash($mb_pw, PASSWORD_DEFAULT);

  // 값출력하기
  echo '아이디 : ' . $mb_id . '<br>';
  echo '비밀번호 : ' . $mb_pw . '<br>';
  echo '이름 : ' . $mb_name . '<br>';
  echo '전화번호 : ' . $mb_tel . '<br>';
  echo '이메일 : ' . $mb_email . '<br>';
  echo '직업 : ' . $mb_job . '<br>';
  echo '관심사 : ' . $mb_hobby . '<br>';
  // 관심사값 출력
  // $mb_hobby = count($_POST['mb_hobby']); //count 몇개를 선택했는지 세주는 함수
  // for($i=0;$i<$mb_hobby;$i++){
  //   echo $_POST['mb_hobby'][$i];
  //   if($i!=$mb_hobby-1)
  //   echo ", ";
  // }
  echo '<br>입력일 : ' . $mb_datetime;

  // db에 데이터 입력하기
  $sql = "insert into pro3_member set mb_id='$mb_id', mb_password='$mb_pw', mb_name='#mb_name', mb_level = '1', mb_tel='$mb_tel', mb_email='$mb_email', mb_hobby='$mb_hobby', mb_job = '$mb_job', mb_datetime = '$mb_datetime'";
  $result = mysqli_query($conn, $sql);
  if($result){
    echo "<script>alert('가입이 완료되었습니다.');</script>";
    echo "<script>location.replace('../login.php');</script>";
  }else{
    echo "입력실패 : " . mysqli_error($conn);
    mysqli_close($conn);
  }
?>