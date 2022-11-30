
function debounce(func, wait, immediate) {
  var timeout;

  return function executedFunction() {
    var context = this;
    var args = arguments;
    var later = function () {
      timeout = null;
      if (!immediate) func.apply(context, args);
    };
    var callNow = immediate && !timeout;
    clearTimeout(timeout);
    timeout = setTimeout(later, wait);
    if (callNow) func.apply(context, args);
  };
};

const passworFieldStatusChange = (color, text, element1, element2, element3) => {
  document.getElementById(element1).style.borderColor = color;
  document.getElementById(element1).style.outlineColor = color;
  document.getElementById(element2).style.borderColor = color;
  document.getElementById(element2).style.outlineColor = color;
  document.getElementById(element3).style.color = color;
  document.getElementById(element3).textContent = text;
  document.getElementById(element3).style.fontSize = "14px"
}

const fieldStatusChange = (color, text, element1, element2) => {
  document.getElementById(element1).style.borderColor = color;
  document.getElementById(element1).style.outlineColor = color;
  document.getElementById(element2).style.color = color;
  document.getElementById(element2).textContent = text;
  document.getElementById(element2).style.fontSize = "14px"
}

const usernameCheck = debounce((str) => {
  let xhttp = new XMLHttpRequest();
  xhttp.onreadystatechange = function () {
    if (this.readyState == 4 && this.status == 200) {
      switch (this.responseText) {
        case "success":
          fieldStatusChange("green", "", "username", "username-status");
          break;
        case "err_regex":
          fieldStatusChange("red", "Username can only contain letters, numbers, and underscore", "username", "username-status");
          break;
        case "err_length":
          fieldStatusChange("red", "Username must be between 1-255 characters", "username", "username-status");
          break;
        case "err_empty":
          fieldStatusChange("red", "Username cannot be empty", "username", "username-status");
          break;
        case "err_username_taken":
          fieldStatusChange("red", "Username is already taken", "username", "username-status");
          break;
      }
    }
  };
  xhttp.open("POST", "/auth/script/usernamecheck.php", true);
  xhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
  xhttp.send("username=" + str);
}, 500);

const nameCheck = debounce((str) => {
  let xhttp = new XMLHttpRequest();
  xhttp.onreadystatechange = function () {
    if (this.readyState == 4 && this.status == 200) {
      switch (this.responseText) {
        case "success":
          fieldStatusChange("green", "", "name", "name-status");
          break;
        case "err_length":
          fieldStatusChange("red", "Name must be between 1-255 characters", "name", "name-status");
          break;
        case "err_empty":
          fieldStatusChange("red", "Name cannot be empty", "name", "name-status");
          break;
      }
    }
  };
  xhttp.open("POST", "/auth/script/namecheck.php", true);
  xhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
  xhttp.send("name=" + str);
}, 500);

const emailCheck = debounce((str) => {
  let xhttp = new XMLHttpRequest();
  xhttp.onreadystatechange = function () {
    if (this.readyState == 4 && this.status == 200) {
      switch (this.responseText) {
        case "success":
          fieldStatusChange("green", "", "email", "email-status");
          break;
        case "err_regex":
          fieldStatusChange("red", "Invalid email", "email", "email-status");
          break;
        case "err_length":
          fieldStatusChange("red", "Email must be between 1-255 characters", "email", "email-status");
          break;
        case "err_empty":
          fieldStatusChange("red", "Email cannot be empty", "email", "email-status");
          break;
        case "err_email_used":
          fieldStatusChange("red", "Email is already used", "email", "email-status");
          break;
      }
    }
  };
  xhttp.open("POST", "/auth/script/emailcheck.php", true);
  xhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
  xhttp.send("email=" + str);
}, 500);

const passwordCheck = debounce((str) => {
  let xhttp = new XMLHttpRequest();
  xhttp.onreadystatechange = function () {
    if (this.readyState == 4 && this.status == 200) {
      switch (this.responseText) {
        case "success":
          fieldStatusChange("black", "", "password", "password-status");
          break;
        case "err_length":
          fieldStatusChange("red", "Password must be between 8-255 characters", "password", "password-status");
          break;
        case "err_empty":
          fieldStatusChange("red", "Password cannot be empty", "password", "password-status");
          break;
      }
    }
  };
  xhttp.open("POST", "/auth/script/passwordcheck.php", true);
  xhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
  xhttp.send("password=" + str);
}, 500);

const confirmPasswordCheck = debounce((str) => {
  let xhttp = new XMLHttpRequest();
  xhttp.onreadystatechange = function () {
    if (this.readyState == 4 && this.status == 200) {
      switch (this.responseText) {
        case "success":
          fieldStatusChange("black", "", "confirm-password", "confirm-password-status");
          break;
        case "err_length":
          fieldStatusChange("red", "Confirm password must be between 8-255 characters", "confirm-password", "confirm-password-status");
          break;
        case "err_empty":
          fieldStatusChange("red", "Confirm password cannot be empty", "confirm-password", "confirm-password-status");
          break;
      }
    }
  };
  xhttp.open("POST", "/auth/script/passwordcheck.php", true);
  xhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
  xhttp.send("password=" + str);
}, 500);

const registerForm = document.getElementById('register-form');
registerForm.addEventListener('submit', (e) => {
  e.preventDefault();
  const FD = new FormData(registerForm);
  let xhttp = new XMLHttpRequest();
  xhttp.onreadystatechange = function () {
    if (this.readyState == 4 && this.status == 200) {
      let response = this.responseText.trim();
      switch (response) {
        case "success":
          passworFieldStatusChange("green", "Registration Successful!", "password", "password-status", "confirm-password", "confirm-password-status");
          setTimeout(() => {
            window.location.href = "/";
          }, 1000);
          break;
        case "err_password_mismatch":
          passworFieldStatusChange("red", "Passwords do not match", "confirm-password", "password", "confirm-password-status");
          break;
        default:
          usernameCheck(FD.get('username'));
          nameCheck(FD.get('name'));
          emailCheck(FD.get('email'));
          passwordCheck(FD.get('password'));
          confirmPasswordCheck(FD.get('confirm_password'));
          break;
      }
    }
  };
  xhttp.open("POST", "/auth/script/registervalidation.php", true);
  xhttp.send(FD);
});

