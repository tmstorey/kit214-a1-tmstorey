const fill_ip = document.querySelector("#fill-ip");
const ip = document.querySelector("#ip")

fill_ip.parentElement.classList.remove('hidden');

fill_ip.addEventListener("click", (event) => {
  if (fill_ip.checked) {
    ip.value = fill_ip.value;
    ip.disabled = true;
  } else {
    ip.value = "";
    ip.disabled = false;
  }
});
