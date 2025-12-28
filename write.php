<?php
  include('./php/dbconn.php'); //db계정과 연결
?>
<!DOCTYPE html>
<html lang="ko">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>공지사항 - 작성</title>
    <?php include('./php/header.php'); ?>
    <style>
      main{
        padding-top:100px;
        width:96%; margin: 0 auto;
      }
      .write_form h2{display:none;}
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
        <h2 class="title">글작성</h2>
      </div>
      <section class="write_form">
        <h2>글작성</h2>
        <form name="글쓰기" method="post" action="./php/dbinput.php" onsubmit="return formCheck();">
          <fieldset>
            <legend>글작성</legend>
            <p>
              <label for="title" style="display:none;">글제목</label>
              <input type="text" maxlength="255" id="title" name="title" class="form-control" placeholder="글제목">
            <p>
            <p>
              <label for="name" style="display:none;">작성자</label>
              <input type="text" maxlength="50" id="name" name="name" class="form-control" placeholder="작성자">
            </p>
            <p>
              <label for="txtbox" style="display:none;">내용</label>
              <textarea cols="50" rows="30" id="txtbox" name="txtbox" class="form-control" placeholder="글작성"></textarea>
            </p>
            <p>
              <label for="pwd" style="display:none;">비밀번호</label>
              <input type="password" maxlength="255" id="pwd" name="pwd" class="form-control" placeholder="비밀번호를 입력하세요">
            </p>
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
      // 유효성검사 (폼체크)
      function formCheck(){
        //제목체크
        if(document.getElementById('title').value.length<1){
          alert('제목을 입력하세요.');
          document.getElementById('title').focus();
          return false;
        }
        //작성자명 체크
        if(document.getElementById('name').value.length<1){
          alert('작성자명을 입력하세요.');
          document.getElementById('name').focus();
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