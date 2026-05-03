<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>API Tester</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      padding: 20px;
    }
    label {
      font-weight: bold;
    }
    textarea, input, select {
      width: 100%;
      margin: 8px 0;
      padding: 10px;
      font-family: monospace;
    }
    .btn {
      background-color: #4CAF50;
      color: white;
      border: none;
      padding: 10px 15px;
      cursor: pointer;
    }
    .btn:hover {
      background-color: #45a049;
    }
    .section {
      margin-bottom: 20px;
    }
    pre {
      background: #f4f4f4;
      padding: 15px;
      overflow: auto;
    }
  </style>
</head>
<body>

  <h2>API Testing Tool</h2>

  <div class="section">
    <label for="method">Request Method:</label>
    <select id="method">
      <option value="GET">GET</option>
      <option value="POST">POST</option>
      <option value="PUT">PUT</option>
      <option value="DELETE">DELETE</option>
    </select>
  </div>

  <div class="section">
    <label for="url">API URL:</label>
    <input type="text" id="url" placeholder="https://example.com/api/endpoint">
  </div>

  <div class="section">
    <label for="headers">Headers (JSON):</label>
    <textarea id="headers" rows="4" placeholder='{"Authorization": "Bearer token"}'></textarea>
  </div>

  <div class="section">
    <label for="body">Request Body (JSON):</label>
    <textarea id="body" rows="6" placeholder='{"key": "value"}'></textarea>
  </div>

  <button class="btn" onclick="sendRequest()">Send Request</button>

  <h3>Response:</h3>
  <pre id="response"></pre>

  <script>
    async function sendRequest() {
      const method = document.getElementById("method").value;
      const url = document.getElementById("url").value;
      const headers = JSON.parse(document.getElementById("headers").value || '{}');
      const body = document.getElementById("body").value;

      try {
        const response = await fetch(url, {
          method: method,
          headers: headers,
          body: ["POST", "PUT", "PATCH"].includes(method) ? body : undefined
        });

        const contentType = response.headers.get("content-type");
        const result = contentType && contentType.includes("application/json")
          ? await response.json()
          : await response.text();

        document.getElementById("response").textContent = typeof result === "string"
          ? result
          : JSON.stringify(result, null, 2);
      } catch (err) {
        document.getElementById("response").textContent = "Error: " + err.message;
      }
    }
  </script>

</body>
</html>
