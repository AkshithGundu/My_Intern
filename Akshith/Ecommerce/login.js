document.getElementById('loginForm').addEventListener('submit', function (e) {
  e.preventDefault();

  const username = document.getElementById('username').value.trim();
  const password = document.getElementById('password').value;
  const errorMsg = document.getElementById('errorMsg');

  const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  const mobileRegex = /^[0-9]{10}$/;

  if (!emailRegex.test(username) && !mobileRegex.test(username)) {
    errorMsg.textContent = "Enter a valid Mobile number or Email ID.";
    return;
  }

  if (password.length < 8 || !/[a-zA-Z]/.test(password) || !/[0-9]/.test(password)) {
    errorMsg.textContent = "Password must be at least 8 characters with letters and numbers.";
    return;
  }

  // Clear error and proceed (for demo purposes)
  errorMsg.textContent = "";
  alert("Login Successful!");
  window.location.href = "/index.html";
});