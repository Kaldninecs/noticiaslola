
document.addEventListener("DOMContentLoaded", () => {
  const links = document.querySelectorAll(".nav a");
  links.forEach(link => {
    link.addEventListener("click", function(e) {
      const href = this.getAttribute("href");
      if (href.endsWith('.html')) return; // allow navigation
      e.preventDefault();
    });
  });
});
