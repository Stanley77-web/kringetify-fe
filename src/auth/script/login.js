const loginForm = document.getElementById('login-form');
loginForm.addEventListener('submit', (e) => {
  e.preventDefault();
  const FD = new FormData(loginForm);
  let xhttp = new XMLHttpRequest();
  xhttp.onreadystatechange = function () {
    if (this.readyState == 4 && this.status == 200) {
      let response = this.responseText.trim();
      switch (response) {
        case "success":
          document.getElementById("login-status").textContent = "";
          document.getElementById("login-status").style.color = "green";
          window.location.href = "/";
          break;
        case "err_empty":
          document.getElementById("login-status").textContent = "Username and password required";
          document.getElementById("login-status").style.color = "red";
          break;
        case "err_login":
          document.getElementById("login-status").textContent = "Incorrect email or password";
          document.getElementById("login-status").style.color = "red";
          break;
      }
    }
  };
  xhttp.open("POST", "auth/script/loginvalidation.php", true);
  xhttp.send(FD);
});