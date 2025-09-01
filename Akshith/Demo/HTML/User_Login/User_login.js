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
    //Replace the link with the Boat Website link
     //Replace the link with the Boat Website link
      //Replace the link with the Boat Website link
    window.location.href = "https://www.amazon.in/?tag=msndeskabkin-21&ref=pd_sl_myh38910b_e&adgrpid=1324913121555467&hvadid=82807336470514&hvnetw=o&hvqmt=e&hvbmt=be&hvdev=c&hvlocint=&hvlocphy=158174&hvtargid=kwd-82807957656483:loc-90&hydadcr=5620_2377278&mcid=bf83b4991e2f3eb79d07c8f0ac1b5488";
  });