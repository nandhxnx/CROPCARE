<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>CropCare+ | Crop Suggestions</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: #f2fdf4;
      text-align: center;
      padding: 30px;
    }
    form {
      background: #fff;
      padding: 20px;
      border-radius: 12px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.2);
      display: inline-block;
    }
    input, button {
      margin: 10px;
      padding: 10px;
      font-size: 1rem;
    }
    button {
      background: #2e8b57;
      color: white;
      border: none;
      border-radius: 6px;
      cursor: pointer;
    }
    button:hover {
      background: #256d46;
    }
    #result {
      margin-top: 20px;
      font-size: 1.2rem;
      color: #2e8b57;
    }
  </style>
</head>
<body>

  <h2>🌱 Crop Suggestions Based on Soil NPK</h2>

  <form id="cropForm">
    <label>Nitrogen (N): </label>
    <input type="number" id="N" required><br>

    <label>Phosphorus (P): </label>
    <input type="number" id="P" required><br>

    <label>Potassium (K): </label>
    <input type="number" id="K" required><br>

    <button type="submit">Get Suggestions</button>
  </form>

  <div id="result"></div>

  <script>
    document.getElementById("cropForm").addEventListener("submit", function(e){
      e.preventDefault();
      let N = parseInt(document.getElementById("N").value);
      let P = parseInt(document.getElementById("P").value);
      let K = parseInt(document.getElementById("K").value);

      let crops = [];

      if (N > 50 && P > 40 && K > 40) {
        crops = ["Wheat 🌾", "Maize 🌽", "Sugarcane 🍬"];
      } else if (N < 30 && P > 20 && K > 20) {
        crops = ["Groundnut 🥜", "Pulses 🌱"];
      } else if (N > 40 && P < 30 && K > 40) {
        crops = ["Rice 🌾", "Banana 🍌"];
      } else {
        crops = ["Vegetables 🥕🍅 (Tomato, Brinjal, etc.)"];
      }

      document.getElementById("result").innerHTML = 
        "<h3>✅ Suitable Crops:</h3><ul>" + crops.map(c => "<li>" + c + "</li>").join("") + "</ul>";
    });
  </script>

</body>
</html>
