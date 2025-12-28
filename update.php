<?php
  include('./php/dbconn.php');

  //view.php에서 넘겨진 id값을 받아서 출력
  $id = $_GET['id'];
  $id = mysqli_real_escape_string($conn, $id);
  // echo $id;

  $sql = "select * from pro3_notice where id='$id'";
  $result = mysqli_query($conn, $sql);
  $row = mysqli_fetch_array($result);

  // echo $row[0] . 'id 변경안함<br>';
  // echo $row[1] . '<br>';
  // echo $row[2] . 'name 변경안함<br>';
  // echo $row[3] . '<br>';
  // echo $row[4] . '<br>';
  // echo date("Y-m_d", strtotime($row[5])) . '<br>';


?>
<!DOCTYPE html>
<html lang="ko">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>렛츠단양 - 글수정</title>
    <!-- <link href="./css/board.css" type="text/css" rel="stylesheet"> -->
    <?php include('./php/header.php'); ?>
    <style>
      main{
        padding-top:100px;
        width:96%; margin: 0 auto;
      }
      .update_form h2{display:none;}
      .board h2{display:none}
      textarea.form-control {
        min-height: calc(1.5em + .75rem + calc(var(--bs-border-width)* 2));
        background-color: var(--c_sub3);
        resize: none;
        height: 300px;
      }
    </style>
    <main>
      <div class="back">
        <a href="javascript:window.history.back();" title="뒤로가기"><i class="bi bi-chevron-left"></i></a>
        <h2 class="title">글수정</h2>
      </div>
      <section class="update_form">
        <h2>글수정</h2>
        <form name="글수정하기" method="post" action="./php/dbinput.php" onsubmit="return formCheck();">
          <fieldset>
            <legend>글수정</legend>
            <input type="hidden" name="id" value="<?php echo $row['id']?>">
            <p>
              <label for="title">글제목</label>
              <input type="text" maxlength="255" id="title" name="title" value="<?php echo $row[1] ?>" class="form-control">
            </p>
            <p>
              <label for="name">작성자</label>
              <input type="text" maxlength="50" id="name" name="name" value="<?php echo $row[2] ?>" readonly class="form-control">
            </p>
            <p>
              <label for="txtbox">내용</label>
              <textarea cols="50" rows="30" id="txtbox" name="txtbox" class="form-control"><?php echo $row[3] ?></textarea>
            </p>
            <p>
              <label for="pwd">비밀번호</label>
              <input type="password" maxlength="255" id="pwd" name="pwd" class="form-control">
            <p>
            <p class="text-center">         
              <input type="submit" value="글입력 완료" class="btn submit">
              <input type="reset" value="입력 취소" class="btn cancle">
            </p>            
          </fieldset>
        </form>
      </section>    
    </main>
    <?php include('./php/footer.php'); ?>
    <script>
      // 유효성검사
      function formCheck(){
        //제목체크
        if(document.getElementById('title').value.length<1){
          alert('제목을 입력하세요.');
          document.getElementById('title').focus();
          return false;
        }
        //내용체크
        if(document.getElementById('txtbox').value.trim().length===0){
          alert('내용을 입력하세요.');
          document.getElementById('txtbox').focus();
          return false;
        }
        //패스워드체크
        if(document.getElementById('pwd').value.length<1){
          alert('비밀번호를 입력하세요.');
          document.getElementById('pwd').focus();
          return false;
        }
        return true;
      }
    </script>
  </body>
</html>