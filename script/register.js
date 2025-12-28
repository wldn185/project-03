// 유효성 검사방법 3가지 패턴
// 1. html5에서 사용하는 required속성을 사용하는 방법
// 2. 자바스크립트를 활용하여 값을 체크하는 방법
// 3. php문법을 활용하여 php문서 안에서 체크하는 방법
function formCheck(){
  // 변수선언
  let ch_btn = document.getElementById('ch_btn'); //체크박스 변수
  let id = document.getElementById('mb_id'); //아이디
  let pw = document.getElementById('mb_password');
  let pw2 = document.getElementById('mb_password2');
  let name = document.getElementById('mb_name');
  let tel = document.getElementById('mb_tel');
  let email = document.getElementById('mb_email');

  // 1. 약관동의
  if(ch_btn.checked==false){ //체크안한 경우
    alert('약관에 동의하셔야 합니다.');
    return false;
  }
  // 2. 아이디
  // 2-1. 아이디를 아무것도 쓰지 않았을 때
  if(id.value.length<1){
    alert('아이디를 입력하지 않았습니다.');
    id.focus();
    return false;
  }
  // 2-2. 아이디 6~20자 이내에 입력 하지 않았을 경우
  if(id.value.length<6||id.value.length>20){ //6자보다 작고 20자보다 클때 경고문
    alert('아이디는 6~20자 이내로 입력하세요.');
    id.focus();
    return false;
  }

  // 3. 비밀번호
  // 3-1. 비밀번호 아예 쓰지 않을 때
  if(pw.value.length<1){
    alert('비밀번호를 입력하지 않았습니다.');
    pw.focus();
    return false;
  }
  // // 3-2. 비밀번호 글자수 체크
  // if(pw.value.length<8||pw.value.length>20){ //8자보다 작고 20자보다 클때 경고문
  //   alert('비밀번호는 8자~20자 사이 작성해야합니다.');
  //   pw.focus();
  //   retrun false;
  // }
  // 3-3. 비밀번호 조건 체크
  const regex = /^(?=.*[a-zA-Z])(?=.*[0-9])(?=.*[!@#$%^&*?_]).{8,16}$/;
  if(!regex.test(pw.value)){
    alert('비밀번호 8자리 이상이며, 영문 소문자, 대문자, 숫자, 특수문자를 포함해야합니다.');
    return false;
  }
  // 3-4. 비밀번호 확인 체크
  if(pw2.value.length<1){
    alert('비밀번호 확인을 입력하지 않았습니다.');
    pw2.focus();
    return false;
  }
  if(pw.value!=pw2.value){
    alert('비밀번호와 비밀번호 확인이 일치하지 않습니다. 다시 확인하세요.');
    pw2.focus();
    return false;
  }

  // 4. 이름 작성 여부
  if(name.value.length<1){
    alert('이름을 작성하지 않았습니다.');
    name.focus();
    return false;
  }

  // 5. 전화번호
  // 5-1. 전화번호 작성여부(tel)
  if(tel.value.length<1){
    alert('전화번호를 입력하지 않았습니다.');
    tel.focus();
    return false;
  }
  // 5-2. 전화번호 개수 체크
  if(tel.value.length<11){
    alert('전화번호는 11자리입니다. 다시 입력해주세요.')
    tel.focus();
    return false;
  }

  // email작성여부(email)
  if(email.value.length<11){
    alert('이메일 주소를 입력하지 않았습니다.');
    email.focus();
    return false;
  }

}