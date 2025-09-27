/**
 * JavaScript for registration page
 *
 * @author  TM Storey <tmstorey@utas.edu.au>
 */

const fill_ip = document.querySelector("#fill-ip");
const ip = document.querySelector("#ip");

// Show only if JavaScript enabled
fill_ip.parentElement.classList.remove('hidden');

// Fill users IP address into IP field
fill_ip.addEventListener("click", (event) => {
  if (fill_ip.checked) {
    ip.value = fill_ip.value;
    ip.readOnly = true;
  } else {
    ip.value = "";
    ip.readOnly = false;
  }
});

const username = document.querySelector("#username");
const password = document.querySelector("#password");
const password_meter = document.querySelector("#password-meter");
const password_error = document.querySelector("#password-error");

// Show only if JavaScript enabled
password_meter.classList.remove('hidden');

// Use zxcvbn to measure password strength and display in meter
password.addEventListener("input", (event) => {
  if (password.value == "") {
    password_meter.value = -1;
    password_error.innerHTML = "";
    password_error.parentElement.classList.add('hidden');
    return;
  }
  if (zxcvbn) {
    let result = zxcvbn(password.value, user_inputs=[username.value, "Assignment", "ONE"]);
    password_meter.value = result.score;
  }
});

password.addEventListener("change", (event) => {
  if (zxcvbn) {
    let result = zxcvbn(password.value, user_inputs=[username.value, "Assignment", "ONE"]);
    if (password.value != "" && result.score <= 2 && result.feedback.warning){
      password_error.innerHTML = result.feedback.warning;
      password_error.parentElement.classList.remove('hidden');
    } else {
      password_error.innerHTML = "";
      password_error.parentElement.classList.add('hidden');
    }
  }
});
