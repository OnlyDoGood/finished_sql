// select both form boxes
const loginForm = document.getElementById('login-form');
const registerForm = document.getElementById('register-form');

//select the links inside each form 
const toRegisterLink = loginForm.querySelector('a');
const toLoginLink = registerForm.querySelector('a');

//when register is clicked from the login form
toRegisterLink.addEventListener('click', (e) => {
  e.preventDefault(); //preventlink from reloading the page
  loginForm.classList.remove('active');
  registerForm.classList.add('active');
});

//when login is clciked from the register form
toLoginLink.addEventListener('click', (e) => {
  e.preventDefault();
  registerForm.classList.remove('active');
  loginForm.classList.add('active');
});
