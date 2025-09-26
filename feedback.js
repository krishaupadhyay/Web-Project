document.addEventListener("DOMContentLoaded", function () {
  const form = document.querySelector("form");
  const output = document.getElementById("output");

  form.addEventListener("submit", function (e) {
    // e.preventDefault(); // prevent page reload

    const name = document.getElementById("name").value.trim();
    const email = document.getElementById("email").value.trim();
    const feedback = document.getElementById("feedback").value.trim();
    const rating = document.getElementById("rating").value;

    // === Validation ===
    if (name.length < 3) {
      alert("Name must be at least 3 characters long.");
      return;
    }

    const emailPattern = /^[^ ]+@[^ ]+\.[a-z]{2,3}$/;
    if (!email.match(emailPattern)) {
      alert("Please enter a valid email address.");
      return;
    }

    if (feedback.length === 0) {
      alert("Please provide your feedback.");
      return;
    }

    if (rating === "") {
      alert("Please select a rating.");
      return;
    }

    // // === Create JSON Object ===
    // const data = {
    //   Name: name,
    //   Email: email,
    //   Feedback: feedback,
    //   Rating: rating
    // };

    // // === Show JSON Output on Page ===
    // output.textContent = JSON.stringify(data, null, 2);

    // // === Print on Console ===
    // console.log(data);

    alert("✅ Feedback submitted successfully!");
    return true;
  });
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