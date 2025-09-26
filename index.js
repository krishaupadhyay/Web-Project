document.addEventListener("DOMContentLoaded", () => {
  const fancyLinks = document.querySelector(".fancy-links");
  const headerAuthLink = document.querySelector(".auth-link");

  console.log("fancyLinks found:", !!fancyLinks);
  console.log("headerAuthLink found:", !!headerAuthLink);

  let extraLinks = [
    { href: "8-hostel.html", text: "🏨 8 Hostels" },
    { href: "form.html", text: "📝 Admission Form" },
    
  ];

  function addExtraLinks() {
    if (!fancyLinks) return;
    extraLinks.forEach(link => {
      if (!fancyLinks.querySelector(`a[href="${link.href}"]`)) {
        const a = document.createElement("a");
        a.href = link.href;
        a.textContent = link.text;
        fancyLinks.appendChild(a);
        console.log(a.textContent);
           console.log("hii");
      }
    });
    console.log("Final fancyLinks content:", fancyLinks.innerHTML);

  }

  function removeExtraLinks() {
    if (!fancyLinks) return;
    extraLinks.forEach(link => {
      const els = fancyLinks.querySelectorAll(`a[href="${link.href}"]`);
      els.forEach(el => el.remove());
    });
  }

  function updateHeaderAuth() {
    if (!headerAuthLink) return;

    if (sessionStorage.getItem("isLoggedIn") === "true") {
      headerAuthLink.textContent = "Logout";
      headerAuthLink.href = "log.php";

      headerAuthLink.replaceWith(headerAuthLink.cloneNode(true));
      const newHeaderLink = document.querySelector(".auth-link");

      newHeaderLink.addEventListener("click", (e) => {
        e.preventDefault();
        if (confirm("Are you sure you want to logout?")) {
          sessionStorage.removeItem("isLoggedIn");
          window.location.href = "log.php";
        }
      });

    } else {
      headerAuthLink.textContent = "Login";
      headerAuthLink.href = "login.html";
      headerAuthLink.onclick = null;
    }
  }

  updateHeaderAuth();

  if (sessionStorage.getItem("isLoggedIn") === "true") {
    addExtraLinks();
    console.log(extraLinks);
    
  } else {
    removeExtraLinks();
  }
});
