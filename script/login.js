$(document).ready(function(){
  let key = getCookie('idChk'); //쿠키이름저장
  if(key!=""){ //만약 key변수에 값이 있다면
    $('#mb_id').val(key); //id값을 저장
  }
  if($('#mb_id').val()!=""){ //만약 id값이 있다면
    $('#id_check').attr('checked',true); //체크박스에 체크를 해둔다
  }
  $('#id_check').change(function(){ //체크박스의 상태가 변경되면 아래내용 실행
    if($('#id_check').is(':checked')){ //체크박스에 체크가 된 경우라면
      setCookie('idChk', $('#mb_id').val(), 7); //쿠키를 생성하고
    }else{ //그렇지 않으면
      deleteCookie('idChk'); //쿠키를 삭제한다.
    }
  });
  $('#mb_id').keyup(function(){ //아이디 입력창에 키를 눌렀을 경우
    if($('#id_check').is(':checked')){ //체크박스에 체크가 된 경우라면
      setCookie('idChk', $('#mb_id').val(), 7); //쿠키를 생성한다
    }
  });
});

