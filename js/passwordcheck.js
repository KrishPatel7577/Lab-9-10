document.addEventListener("DOMContentLoaded", function () {
  const password = document.getElementById("password");
  const confirmPassword = document.getElementById("confirm_password");
  const message = document.getElementById("passwordMessage");

  function validatePassword() {
    if (password.value && confirmPassword.value) {
      if (password.value !== confirmPassword.value) {
        message.textContent = "Passwords do not match!";
        message.style.color = "red";
        confirmPassword.classList.add("is-invalid");
      } else {
        message.textContent = "Passwords match.";
        message.style.color = "green";
        confirmPassword.classList.remove("is-invalid");
        confirmPassword.classList.add("is-valid");
      }
    } else {
      message.textContent = "";
      confirmPassword.classList.remove("is-invalid");
      confirmPassword.classList.remove("is-valid");
    }
  }

  if (password && confirmPassword) {
    password.addEventListener("keyup", validatePassword);
    confirmPassword.addEventListener("keyup", validatePassword);
  }
});