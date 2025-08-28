document.addEventListener('DOMContentLoaded',()=>{
  const regForm=document.querySelector('#registerForm');
  if(regForm){
    regForm.addEventListener('submit', (e)=>{
      const pwd=regForm.querySelector('#password');
      const cpwd=regForm.querySelector('#confirm_password');
      if(pwd && cpwd && pwd.value!==cpwd.value){
        e.preventDefault();
        alert('Passwords do not match.');
        cpwd.focus();
      }
    });
  }
});


