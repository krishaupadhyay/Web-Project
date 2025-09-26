document.addEventListener("DOMContentLoaded", function () {
  const allDetails = document.querySelectorAll("details");

  allDetails.forEach((detail) => {
    detail.addEventListener("click", function () {
      allDetails.forEach((other) => {
        if (other !== detail && other.open) {
          other.removeAttribute("open");
        }
      });
    });
  });
});

document.addEventListener("DOMContentLoaded",()=>{

  const headerAuthLink =document.querySelector(".auth-link");//Header Login/logout link

  function updateHeaderAuth(){
   if(!headerAuthLink) return;

   if(sessionStorage.getItem("isLoggedIn")==="true"){
    //Logged in->show Logout
    headerAuthLink.textContent="Logout";
    headerAuthLink.href="#";
    headerAuthLink.onclick=(e)=>{
  e.preventDefault();
  sessionStorage.removeItem("isLoggedIn");
  window.location.reload();//reload page to update header

};
        
   }else{
//loggedout ->show Login

 headerAuthLink.textContent = "Login";
      headerAuthLink.href = "login.html";
      headerAuthLink.onclick = null; // reset click behavior
     // window.location.href = "index.html";


   }

  }
  
  // Run on page load
  updateHeaderAuth();


});