function validateForm() {
  const username = document.getElementById("username").value.trim();
  const email = document.getElementById("email").value.trim();
  const password = document.getElementById("password").value;
  const confirmPassword = document.getElementById("confirm-password").value;

  // ==========================Username: at least 3 characters======================
  if (username.length < 3) {
    alert("Username must be at least 3 characters long.");
    return false;
  }

 //=========================== Username should not start with a digit==============
    if (/^\d/.test(username)) {
        alert("⚠️ Username should not start with a digit.");
        return false;
    }

  //================================ Email: basic format validation=================
  const emailPattern = /^[^ ]+@[^ ]+\.[a-z]{2,3}$/;
  if (!email.match(emailPattern)) {
    alert("Please enter a valid email address.");
    return false;
  }

  

  // =======================Password: minimum 6 characters, at least one number and one special character=========
  const passwordPattern = /^(?=.*[0-9])(?=.*[!@#$%^&*])[a-zA-Z0-9!@#$%^&*]{6,}$/;
  if (!password.match(passwordPattern)) {
    alert("Password must be at least 6 characters long, and include at least one number and one special character.");
    return false;
    
  }

  // =======================================Confirm Password Match====================================
  if (password !== confirmPassword) {
    alert("Passwords do not match.");
    return false;
  }

// // ========================jason=============================================
//    const Data={
// "Username":username,
// "Password":password,
// "Email":email
// }
//   // Show JSON data on the page
//   const outputDiv = document.getElementById('output');
//   outputDiv.textContent = JSON.stringify(Data, null, 2); // formatted JSON



// // print on console
// console.log(Data);
//  alert("!!Registration Successfull!!");
//     return false;



  return true;
}
