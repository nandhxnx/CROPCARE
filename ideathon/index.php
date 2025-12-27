<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>CropCare+ | Smart Soil-Based Crop Recommender</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
      font-family: 'Segoe UI', sans-serif;
    }

    body {
      background: #f2fdf4;
      color: #333;
    }

    header {
      background-color: #2e8b57;
      padding: 1rem 2rem;
      display: flex;
      justify-content: space-between;
      align-items: center;
      color: white;
    }

    header h1 {
      font-size: 1.6rem;
    }

    nav a {
      color: white;
      margin-left: 1rem;
      text-decoration: none;
      font-weight: 500;
    }

    nav a:hover {
      text-decoration: underline;
    }

    /* ✅ Hero section with background image only here */
    .hero {
      background: linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.4)),
                  url('hom.jpg') no-repeat center center;
      background-size: cover;
      height: 70vh;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      color: white;
      text-shadow: 1px 1px 3px black;
      text-align: center;
    }

    .hero h2 {
      font-size: 3rem;
      margin-bottom: 1rem;
    }

    .hero p {
      font-size: 1.2rem;
      margin-bottom: 2rem;
    }

    .hero a {
      background-color: #32cd32;
      padding: 0.8rem 1.5rem;
      color: white;
      border-radius: 8px;
      font-weight: bold;
      text-decoration: none;
    }

    .hero a:hover {
      background-color: #2baf2b;
    }

    .features {
      padding: 3rem 2rem;
      background: #fff;
    }

    .features h3 {
      text-align: center;
      font-size: 2rem;
      color: #006400;
      margin-bottom: 2rem;
    }

    .feature-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 2rem;
      max-width: 1000px;
      margin: auto;
    }

    .card {
      background: #e9ffe9;
      padding: 1.5rem;
      border-radius: 12px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      text-align: center;
    }

    .card h4 {
      color: #2e8b57;
      margin-bottom: 1rem;
    }

    footer {
      background-color: #2e8b57;
      color: white;
      text-align: center;
      padding: 1rem;
      margin-top: 3rem;
    }

    @media (max-width: 600px) {
      .hero h2 {
        font-size: 2rem;
      }

      .hero p {
        font-size: 1rem;
      }
    }
  </style>
</head>
<body>

  <header>
    <h1>🌾 CropCare+</h1>
    <nav>
      <a href="index.php">Home</a>
      <a href="npk-testing.php">NPK Test</a>
      <a href="tips.php">Tips</a>
      <a href="login.php">Login</a>
    </nav>
  </header>

  <!-- ✅ Background image applied only to this hero section -->
  <section class="hero">
    <h2>Smart Crop Suggestions from Soil Data</h2>
    <p>Use real-time NPK sensors to recommend the right crops for your farm</p>
    <a href="npk-testing.php">Test Your Soil</a>
  </section>

  <section class="features">
    <h3>Why Choose CropCare+</h3>
    <div class="feature-grid">
      <div class="card">
        <h4>🌱 Soil NPK Testing</h4>
        <p>Get accurate soil nutrient levels using real-time sensors.</p>
      </div>
      <div class="card">
        <h4>📊 Crop Suggestions</h4>
        <p>Instantly know which crops are best for your soil condition.</p>
      </div>
      <div class="card">
        <h4>💬 Chatbot Help</h4>
        <p>Ask questions about fertilizers, crop diseases and remedies.</p>
      </div>
      <div class="card">
        <h4>🧪 Failure Alerts</h4>
        <p>Get warnings when your soil NPK is unsuitable for any crop.</p>
      </div>
    </div>
  </section>

  <footer>
    &copy; 2025 CropCare+ | All Rights Reserved
  </footer>
<script>
(function(){if(!window.chatbase||window.chatbase("getState")!=="initialized"){window.chatbase=(...arguments)=>{if(!window.chatbase.q){window.chatbase.q=[]}window.chatbase.q.push(arguments)};window.chatbase=new Proxy(window.chatbase,{get(target,prop){if(prop==="q"){return target.q}return(...args)=>target(prop,...args)}})}const onLoad=function(){const script=document.createElement("script");script.src="https://www.chatbase.co/embed.min.js";script.id="-zpdmsHW9OyVGwVHE1EeY";script.domain="www.chatbase.co";document.body.appendChild(script)};if(document.readyState==="complete"){onLoad()}else{window.addEventListener("load",onLoad)}})();
</script>


</body>
</html>
