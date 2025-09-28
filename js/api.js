/**
 * JavaScript for API page
 *
 * @author  TM Storey <tmstorey@utas.edu.au>
 */

const input = document.querySelector("#input");
const output = document.querySelector("#output");
const text_element = document.querySelector("#text");
const font_element = document.querySelector("#font");
const reset_btn = document.querySelector("#reset");

let sentCall = false;

/**
 * Calls API and fills the response into the #output <pre> element.
 *
 * @return void
 */
async function callApi() {
  const text = encodeURIComponent(text_element.value);
  const font = encodeURIComponent(font_element.value);
  const url = `/asciified.php?text=${text}&font=${font}`;
  sentCall = true;
  const response = await fetch(url);
  if (response.ok) {
    const result = await response.text();
    if (result == "") {
      result = "No ASCII characters found.";
    }
    output.innerHTML = result;
  }
}

input.addEventListener("submit", callApi);

/**
 * Resets the #input <textarea> and #output <pre> elements.
 *
 * @return void
 */
function resetForm() {
  text_element.value = "";
  sentCall = false;
  setFont();
}

reset_btn.addEventListener("click", resetForm);

/**
 * Fills the #output <pre> element with the font name rendered in itself. Does
 * not overwrite the result of any API call, unless the form has been reset.
 *
 * @return void
 */
function setFont() {
  if (output.innerHTML == "" || sentCall == false) {
    const working = document.querySelector("#working");
    const font = "#" + font_element.value.replace(/\s/g, "").replace(/^3/, "Three");
    const template = document.querySelector(font).content;
    working.appendChild(document.importNode(template, true));
    let pre = working.getElementsByTagName("pre")[0];
    output.innerHTML = pre.innerHTML;
    pre.remove();
  }
}

font_element.addEventListener("change", setFont);
setFont();
