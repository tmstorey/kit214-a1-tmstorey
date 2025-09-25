const fill_ip = document.querySelector("#fill-ip");
const ip = document.querySelector("#ip");

fill_ip.parentElement.classList.remove('hidden');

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

password.addEventListener("change", (event) => {
  if (password.value == "") {
    password_meter.value = -1;
    return;
  }
  if (zxcvbn) {
    let result = zxcvbn(password.value, user_inputs=[username.value, "Assignment", "ONE"]);
    password_meter.value = result.score;
  }
});
