document.querySelector("form").addEventListener("submit", function (e) {
  const phone = document.getElementById("phone").value;
  const aadhar = document.getElementById("Addhar card no").value;
  const email = document.getElementById("email").value;

  const phoneRegex = /^\d{10}$/;
  const aadharRegex = /^\d{12}$/;
  const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

  let errors = [];

  if (!phoneRegex.test(phone)) {
    errors.push("Phone number must be 10 digits.");
  }

  if (!aadharRegex.test(aadhar)) {
    errors.push("Aadhar number must be 12 digits.");
  }

  if (!emailRegex.test(email)) {
    errors.push("Invalid email address.");
  }

  if (errors.length > 0) {
    e.preventDefault();
    alert(errors.join("\n"));
  }

  return true;
});

document.addEventListener("DOMContentLoaded", () => {

  const headerAuthLink = document.querySelector(".auth-link");//Header Login/logout link

  function updateHeaderAuth() {
    if (!headerAuthLink) return;

    if (sessionStorage.getItem("isLoggedIn") === "true") {
      //Logged in->show Logout
      headerAuthLink.textContent = "Logout";
      headerAuthLink.href = "#";
      headerAuthLink.onclick = (e) => {
        e.preventDefault();
        sessionStorage.removeItem("isLoggedIn");
        window.location.reload();//reload page to update header
        window.location.href = "index.html";

      };

    } else {
      //loggedout ->show Login

      headerAuthLink.textContent = "Login";
      headerAuthLink.href = "login.html";
      headerAuthLink.onclick = null; // reset click behavior


    }

  }

  // Run on page load
  updateHeaderAuth();


});







