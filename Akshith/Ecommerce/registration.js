
  document.getElementById('registerForm').addEventListener('submit', function (e) {
    e.preventDefault();

    const username = document.getElementById('username').value.trim();
    const email = document.getElementById('email').value.trim();
    const phone = document.getElementById('phone').value.trim();
    const password = document.getElementById('password').value;
    const confirmPassword = document.getElementById('confirmPassword').value;
    const errorMsg = document.getElementById('errorMsg');

    const emailRegex = /^[^\\s@]+@[^\\s@]+\\.[^\\s@]+$/;
    const phoneRegex = /^[0-9]{10}$/;
    const passwordRegex = /^(?=.*[a-zA-Z])(?=.*\\d)(?=.*[!@#$%^&*])[A-Za-z\\d!@#$%^&*]{8,}$/;

    if (!username || !email || !phone || !password || !confirmPassword) {
      errorMsg.textContent = "All fields are required.";
      return;
    }

    if (!emailRegex.test(email)) {
      errorMsg.textContent = "Enter a valid email address.";
      return;
    }

    if (!phoneRegex.test(phone)) {
      errorMsg.textContent = "Enter a valid 10-digit phone number.";
      return;
    }

    if (!passwordRegex.test(password)) {
      errorMsg.textContent = "Password must be at least 8 characters long and include letters, numbers, and special characters.";
      return;
    }

    if (password !== confirmPassword) {
      errorMsg.textContent = "Passwords do not match.";
      return;
    }

    // All good
    errorMsg.textContent = "success";
    alert("Registration Successful! (This is a demo)");
    window.location.href ="https://www.googgle.com";
  });
