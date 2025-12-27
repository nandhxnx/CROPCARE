<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>CropCare+ | Smart Crop Suggestions</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(to right, #f1f8e9, #e8f5e9);
      margin: 0;
      padding: 0;
      color: #333;
      overflow-x: hidden;
    }
    header {
      background: linear-gradient(90deg, #2e7d32, #43a047, #1b5e20);
      color: white;
      padding: 25px;
      text-align: center;
      font-size: 2rem;
      font-weight: bold;
      letter-spacing: 1px;
      text-shadow: 2px 2px 6px rgba(0,0,0,0.4);
      animation: gradientMove 6s infinite alternate;
    }
    @keyframes gradientMove {
      0% { background-position: left; }
      100% { background-position: right; }
    }
    .container {
      padding: 30px;
      max-width: 1000px;
      margin: auto;
    }
    form {
      background: white;
      padding: 20px;
      border-radius: 15px;
      box-shadow: 0 6px 12px rgba(0,0,0,0.15);
      text-align: center;
      transition: transform 0.2s;
    }
    form:hover {
      transform: scale(1.02);
    }
    input {
      margin: 8px;
      padding: 10px;
      font-size: 1rem;
      width: 100px;
      border-radius: 8px;
      border: 1px solid #ccc;
      text-align: center;
    }
    button {
      margin-top: 10px;
      padding: 12px 20px;
      font-size: 1rem;
      border-radius: 8px;
      border: none;
      background: linear-gradient(90deg, #2e7d32, #43a047);
      color: white;
      cursor: pointer;
      font-weight: bold;
      transition: 0.3s;
      box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    }
    button:hover {
      background: linear-gradient(90deg, #1b5e20, #388e3c);
      transform: scale(1.05);
    }
    .card {
      padding: 20px;
      margin: 20px 0;
      border-radius: 15px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      transition: transform 0.3s, box-shadow 0.3s;
    }
    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 16px rgba(0,0,0,0.2);
    }
    .card h3 {
      color: #2e7d32;
      margin-bottom: 12px;
    }
    .nutrient-card { background: #f9fbe7; }    /* light yellow-green */
    .soil-card { background: #e8f5e9; }        /* light green */
    .crop-card { background: #f1f8e9; }        /* pale soft green */
    .chart-card { background: #e3f2fd; }       /* very light blue */
    ul {
      padding-left: 20px;
    }
    .chart-container {
      width: 100%;
      max-width: 500px;
      margin: 20px auto;
    }
    .tips-box {
      background: linear-gradient(135deg, #c8e6c9, #a5d6a7);
      padding: 15px;
      border-radius: 12px;
      margin-top: 20px;
      font-size: 0.95rem;
      color: #1b5e20;
      box-shadow: inset 0 2px 6px rgba(0,0,0,0.1);
    }
  </style>
</head>
<body>

<header>🌱 CropCare+ | Smart Soil & Crop Advisor</header>

<div class="container">
  <form id="cropForm">
    <h2>Enter Your Soil NPK Values</h2>
    <label>N: </label><input type="number" id="N" required>
    <label>P: </label><input type="number" id="P" required>
    <label>K: </label><input type="number" id="K" required><br>
  
    <button type="submit">Analyze Soil</button>
    <button type="button" onclick="generateSensorData()"> Simulate Sensor Data</button>
  </form>

  <div id="dashboard"></div>
</div>

<script>
let npkChart; // store chart instance

document.getElementById("cropForm").addEventListener("submit", function(e){
  e.preventDefault();
  let N = parseInt(document.getElementById("N").value);
  let P = parseInt(document.getElementById("P").value);
  let K = parseInt(document.getElementById("K").value);

  
  let cropSuggestions = `<div class="card crop-card"><h3>🌾 Recommended Crops & Tips</h3>`;
  if (N > 50 && P > 40 && K > 40) {
    cropSuggestions += `<h4>✔ Crops: Wheat, Maize, Sugarcane</h4>
      <ul><li>Maintain irrigation schedule.</li><li>Apply fertilizers in split doses.</li><li>Use crop rotation for soil balance.</li></ul>`;
  } else if (N < 30 && P > 20 && K > 20) {
    cropSuggestions += `<h4>✔ Crops: Pulses, Groundnut</h4>
      <ul><li>Pulses add nitrogen back to soil.</li><li>Use organic manure.</li><li>Great for restoring fertility.</li></ul>`;
  } else if (N > 40 && P < 30 && K > 40) {
    cropSuggestions += `<h4>✔ Crops: Rice, Banana</h4>
      <ul><li>Rice requires high nitrogen and water.</li><li>Banana thrives with potassium.</li><li>Apply biofertilizers for phosphorus.</li></ul>`;
  } else {
    cropSuggestions += `<h4>✔ Crops: Vegetables (Tomato, Brinjal, Carrot)</h4>
      <ul><li>Use compost for balanced nutrition.</li><li>Ensure pest control & mulching.</li><li>Best for small-scale farming.</li></ul>`;
  }
  cropSuggestions += `</div>`;


  let nutrientInfo = `
    <div class="card nutrient-card">
      <h3>🌿 Role of NPK in Plants</h3>
      <ul>
        <li><b>Nitrogen (N):</b> Boosts green leafy growth & chlorophyll.</li>
        <li><b>Phosphorus (P):</b> Builds strong roots & supports flowering.</li>
        <li><b>Potassium (K):</b> Strengthens disease resistance & improves fruit quality.</li>
      </ul>
    </div>
  `;
  let soilCondition = `<div class="card soil-card"><h3>🧪 Soil Health Analysis</h3><ul>`;
  soilCondition += (N < 30) ? "<li>⚠️ Nitrogen is low → Add compost or urea.</li>" : "<li>✅ Nitrogen level is good.</li>";
  soilCondition += (P < 20) ? "<li>⚠️ Phosphorus is low → Add bone meal or rock phosphate.</li>" : "<li>✅ Phosphorus supports root growth well.</li>";
  soilCondition += (K < 20) ? "<li>⚠️ Potassium is low → Add potash or banana peel compost.</li>" : "<li>✅ Potassium ensures better disease resistance.</li>";
  soilCondition += `</ul></div>`;
  let tips = `
    <div class="tips-box">
      💡 <b>Pro Tip:</b> Test your soil every 6 months to monitor changes.  
      🌍 Sustainable farming starts with balanced soil nutrition.  
      🌧️ Avoid over-irrigation as it washes away nutrients.
    </div>
  `;
  let chartSection = `
    <div class="card chart-card">
      <h3>📊 Soil NPK Balance</h3>
      <div class="chart-container">
        <canvas id="npkChart"></canvas>
      </div>
    </div>
  `;
  let resetBtn = `
    <div style="text-align:center; margin-top:20px;">
    
    </div>
  `;

  document.getElementById("dashboard").innerHTML = cropSuggestions + nutrientInfo + soilCondition + chartSection + tips + resetBtn;
  
  if (npkChart) {
    npkChart.destroy();
  }
  npkChart = new Chart(document.getElementById("npkChart"), {
    type: 'bar',
    data: {
      labels: ['Nitrogen (N)', 'Phosphorus (P)', 'Potassium (K)'],
      datasets: [{
        label: 'Soil Nutrient Levels',
        data: [N, P, K],
        backgroundColor: ['#4caf50','#ff9800','#2196f3'],
        borderRadius: 8
      }]
    },
    options: {
      responsive: true,
      animation: { duration: 1200 },
      scales: {
        y: { beginAtZero: true }
      }
    }
  });
});

function generateSensorData() {
  // generate random values for NPK
  let N = Math.floor(Math.random() * 80); // Nitrogen 0–80
  let P = Math.floor(Math.random() * 60); // Phosphorus 0–60
  let K = Math.floor(Math.random() * 70); // Potassium 0–70

  // show them in input boxes
  document.getElementById("N").value = N;
  document.getElementById("P").value = P;
  document.getElementById("K").value = K;

  // instead of dispatching a submit event, call the form submit handler directly
  analyzeSoil(N, P, K);
}

</script>

</body>
</html>
