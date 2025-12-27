
 
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>CropCare Login</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Segoe UI', sans-serif;
    }

    body {
      background: linear-gradient(135deg, #e0ffe0, #ccffcc);
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }

    .container {
      background: rgba(255, 255, 255, 0.15);
      backdrop-filter: blur(10px);
      border-radius: 15px;
      padding: 40px 30px;
      width: 350px;
      box-shadow: 0 0 30px rgba(0,0,0,0.2);
      text-align: center;
      animation: floatIn 0.8s ease-in-out;
    }

    @keyframes floatIn {
      from {
        transform: translateY(-30px);
        opacity: 0;
      }
      to {
        transform: translateY(0);
        opacity: 1;
      }
    }

    .container h2 {
      margin-bottom: 20px;
      color: #2e7d32;
    }

    input[type="text"],
    input[type="email"],
    input[type="password"] {
      width: 100%;
      padding: 10px;
      margin-bottom: 15px;
      border: none;
      border-radius: 5px;
      background-color: #f1fff1;
    }

    button {
      width: 100%;
      padding: 10px;
      background-color: #32CD32;
      color: white;
      border: none;
      border-radius: 25px;
      font-weight: bold;
      cursor: pointer;
      transition: background 0.3s;
    }

    button:hover {
      background-color: #228B22;
    }

    .toggle {
      margin-top: 15px;
      color: #006400;
      font-size: 0.9rem;
      cursor: pointer;
    }

    .toggle:hover {
      text-decoration: underline;
    }

    .hidden {
      display: none;
    }
  </style>
</head>
<body>


  <div class="container" id="formBox">
    <h2 id="formTitle">Login to CropCare+</h2>
    <form id="loginForm">
      <input type="text" placeholder="Username" required />
      <input type="password" placeholder="Password" required />
      <button type="submit">Login</button>
    </form>

    <form id="registerForm" class="hidden">
      <input type="text" placeholder="Full Name" required />
      <input type="email" placeholder="Email" required />
      <input type="text" placeholder="Username" required />
      <input type="password" placeholder="Password" required />
      <button type="submit">Register</button>
    </form>

    <div class="toggle" onclick="toggleForm()">Don't have an account? Register here</div>
  </div>

  <script>
    const loginForm = document.getElementById("loginForm");
    const registerForm = document.getElementById("registerForm");
    const formTitle = document.getElementById("formTitle");
    const toggleText = document.querySelector(".toggle");

    function toggleForm() {
      loginForm.classList.toggle("hidden");
      registerForm.classList.toggle("hidden");

      if (loginForm.classList.contains("hidden")) {
        formTitle.textContent = "Register on CropCare";
        toggleText.textContent = "Already have an account? Login here";
      } else {
        formTitle.textContent = "Login to CropCare";
        toggleText.textContent = "Don't have an account? Register here";
      }
    }
  </script>

</body>
</html>
