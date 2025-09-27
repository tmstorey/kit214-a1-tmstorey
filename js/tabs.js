/**
 * JavaScript for tabs on index page
 *
 * @author  TM Storey <tmstorey@utas.edu.au>
 */

const tabs = document.querySelectorAll('.tab');
const tab_content = document.querySelectorAll('.tab-content');
const tab_container = document.querySelector('.tab-container');
let current_tab = 0;
let cycle_interval = null;

/**
 * Activates a tab by adding the .active CSS class to the tab and its content
 *
 * @param int n Index of tab to activate
 *
 * @return void
 */
function activate_tab(n) {
  current_tab = (tabs.length + n) % tabs.length;
  
  tabs.forEach(tb => tb.classList.remove('active'));
  tab_content.forEach(content => content.classList.remove('active'));
  
  const tab = tabs[current_tab];
  const content = tab_content[current_tab];
  
  tab.classList.add('active');
  content.classList.add('active');
}

/**
 * Cycles the active tab in descending DOM order
 *
 * @return void
 */
function cycle() {
  if (!cycle_interval) {
    cycle_interval = setInterval(() => {
      activate_tab(current_tab + 1);
    }, 5000);
  }
}

/**
 * Stops tab cycling
 *
 * @return void
 */
function stop_cycle() {
  clearInterval(cycle_interval);
  cycle_interval = null;
}

// Activate tab on hover
tabs.forEach((tab, n) => {
  tab.addEventListener('mouseenter', () => {
    activate_tab(n);
  });
});

tab_container.addEventListener('mouseenter', stop_cycle);

tab_container.addEventListener('mouseleave', cycle);

activate_tab(0);
cycle();