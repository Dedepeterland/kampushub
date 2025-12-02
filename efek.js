// SCROLL REVEAL
function revealOnScroll() {
  const reveals = document.querySelectorAll('.reveal');
  for (let el of reveals) {
    const windowHeight = window.innerHeight;
    const elementTop = el.getBoundingClientRect().top;
    if (elementTop < windowHeight - 80) {
      el.classList.add('visible');
    }
  }
}

window.addEventListener("scroll", revealOnScroll);
window.addEventListener("load", revealOnScroll);


// RIPPLE EFFECT on BUTTONS
document.addEventListener("click", function(e) {
  let btn = e.target.closest(".btn");
  if (!btn) return;

  let ripple = document.createElement("span");
  ripple.classList.add("ripple");
  btn.appendChild(ripple);

  let x = e.clientX - btn.getBoundingClientRect().left;
  let y = e.clientY - btn.getBoundingClientRect().top;

  ripple.style.left = `${x}px`;
  ripple.style.top = `${y}px`;

  setTimeout(() => {
    ripple.remove();
  }, 600);
});


// DARK MODE TOGGLE
function toggleDarkMode() {
  document.body.classList.toggle("dark");
  localStorage.setItem("darkmode", document.body.classList.contains("dark"));
}

if (localStorage.getItem("darkmode") === "true") {
  document.body.classList.add("dark");
}
