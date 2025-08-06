document.addEventListener("DOMContentLoaded", () => {
  const links = document.querySelectorAll(".nav a");

  links.forEach(link => {
    link.addEventListener("click", function(e) {
      e.preventDefault(); // Evita el salto brusco
      const targetId = this.getAttribute("href").substring(1); // Quita el #
      const target = document.getElementById(targetId);
      if (target) {
        window.scrollTo({
          top: target.offsetTop - 60, // Ajuste para cabecera fija
          behavior: "smooth"
        });
      }
    });
  });
});