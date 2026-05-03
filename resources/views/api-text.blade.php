<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>DGVCL API Page</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }
        header {
            background-color: #007BFF;
            color: white;
            padding: 15px 20px;
            text-align: center;
        }
        main {
            padding: 20px;
        }
        footer {
            background-color: #333;
            color: white;
            text-align: center;
            padding: 10px;
            position: fixed;
            bottom: 0;
            width: 100%;
        }
        .card {
      background: white;
      padding: 15px;
      margin-bottom: 20px;
      max-width: 400px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
      border-radius: 6px;
      height: 120px; /* 👉 smaller height */
      overflow: hidden;
    }

    h2 {
      margin-top: 0;
      font-size: 18px;
    }

    p {
      font-size: 14px;
      color: #555;
    }

    .container {
      display: flex;
      flex-wrap: wrap;
      gap: 20px;
    }
    .form-control {
        width: 55%;
        padding: 12px 16px;
        font-size: 16px;
        border: 1px solid #ccc;
        border-radius: 8px;
        outline: none;
        transition: border-color 0.3s;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
    }

    .form-control:focus {
        border-color: #4a90e2;
        box-shadow: 0 0 8px rgba(74, 144, 226, 0.3);
    }
    .btn-primary {
        background-color: #4a90e2;
        color: #fff;
        padding: 15px 24px;
        font-size: 13px;
        font-weight: 600;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        transition: background-color 0.3s ease, box-shadow 0.3s ease;
        box-shadow: 0 4px 12px rgba(74, 144, 226, 0.2);
    }

    .btn-primary:hover {
        background-color: #357bd8;
        box-shadow: 0 6px 16px rgba(74, 144, 226, 0.3);
    }
    .loader {
    display: none;
    position: fixed;
    z-index: 9999;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(255, 255, 255, 0.7); /* translucent white */
}

.loader::after {
    content: "";
    display: block;
    position: absolute;
    left: 50%;
    top: 50%;
    width: 60px;
    height: 60px;
    margin-left: -30px;
    margin-top: -30px;
    border: 6px solid #f3f3f3;
    border-top: 6px solid #3498db;
    border-radius: 50%;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}


    </style>
</head>
<body>

    <header>
        <h1>DGVCL API Test Portal</h1>
    </header>
    <div id="loader" class="loader" style="display: none;"></div>
    <main>
            <div class="container">
                <div class="card">
                    <h2>Consumer Details</h2>
                    <p>Get Details by <span style="color:red">Consumer Number.</span></p>
                    <form id="searchForm">
                    <input type="text" id="consumerNumber" name="consumerNumber" class="form-control" placeholder="Enter Consumer Number">
                    <button type="submit" class="btn-primary">Get Details</button>
                    </form>
                </div>
                <div class="card">
                    <h2>Consumer Details (Mobile)</h2>
                    <p>Get Details by <span style="color:red">Mobile Number.</span></p>
                    <form id="searchForm2">
                    <input type="text" id="mobileNumber" name="mobileNumber" class="form-control" placeholder="Enter Mobile Number">
                    <button type="submit" class="btn-primary">Get Details</button>
                    </form>
                </div>
                <div class="card">
                    <h2>Consumer Billing History</h2>
                    <p>Get Details by <span style="color:red">Consumer Number.</span></p>
                    <form id="searchForm3">
                    <input type="text" id="consumerNumber3" name="consumerNumber3" class="form-control" placeholder="Enter Consumer Number">
                    <button type="submit" class="btn-primary">Get Details</button>
                    </form>
                </div>
                <div class="card">
                    <h2>Area Outage Dgvcl</h2>
                    <p>Get Details by <span style="color:red">Consumer Number.</span></p>
                    <form id="searchForm4">
                    <input type="text" id="consumerNumber4" name="consumerNumber4" class="form-control" placeholder="Enter Consumer Number">
                    <button type="submit" class="btn-primary">Get Details</button>
                    </form>
                </div>
                <div class="card">
                    <h2>Consumer Call Recoding</h2>
                    <p>Get Details by <span style="color:red">Mobile Number.</span></p>
                    <form id="searchForm5">
                    <input type="text" id="consumerNumber5" name="consumerNumber5" class="form-control" placeholder="Enter Mobile Number">
                    <button type="submit" class="btn-primary">Get Details</button>
                    </form>
                </div>
                <div class="card">
                    <h2>Get Smart Meter Data</h2>
                    <p>Get Details by <span style="color:red">Consumer ID.</span></p>
                    <form id="searchForm6">
                    <input type="text" id="consumerNumber6" name="consumerNumber6" class="form-control" placeholder="Enter 06200029014 Consumer ID">
                    <button type="submit" class="btn-primary">Get Details</button>
                    </form>
                </div>
            </div>
        API Result: <div id="result"><pre></pre></div>
        <audio id="myAudioAA" controls autoplay>
            <source src="{{ url('proxy-audio/20250428-014909_09898838712-all.mp3') }}" type="audio/mpeg">
        </audio>
    </main>
    <footer>
        &copy; <?php echo date("Y"); ?> DGVCL. All rights reserved.
    </footer>
    <script src="https://complaint.dgvcl.com/vendor/jquery/jquery.min.js"></script>
<script>
    
    document.getElementById('searchForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const consumerNumber = document.getElementById('consumerNumber').value.trim();
    if (!consumerNumber) {
        alert('Please enter Consumer Number');
        return;
        document.getElementById('loader').style.display = 'none';
    }
    document.getElementById('loader').style.display = 'block';
    // Adjust the API URL and parameters as per your backend
    const apiUrl = 'https://complaint.dgvcl.com/api-test';
    fetch(apiUrl, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
           // 'Authorization': 'Bearer your-token-if-needed'
        },
        body: JSON.stringify({
            consumer_number: consumerNumber,
            apiType:'cdc',
        })
    })
    .then(response => response.json())
    .then(data => {
        document.getElementById('loader').style.display = 'none';
        document.querySelector('#result pre').textContent = JSON.stringify(data, null, 2);
    })
    .catch(error => {
        console.error('Error:', error);
        document.getElementById('result').innerHTML = `<p class="text-danger">Something went wrong.</p>`;
    });
});
////////Mobile
document.getElementById('searchForm2').addEventListener('submit', function(e) {
    e.preventDefault();
    const mobileNumber = document.getElementById('mobileNumber').value.trim();
    if (!mobileNumber) {
        alert('Please enter Mobile Number');
        return;
        document.getElementById('loader').style.display = 'none';
    }
    document.getElementById('loader').style.display = 'block';
    // Adjust the API URL and parameters as per your backend
    const apiUrl = 'https://complaint.dgvcl.com/api-test';
    fetch(apiUrl, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Authorization': 'Bearer your-token-if-needed'
        },
        body: JSON.stringify({
            consumer_number: mobileNumber,
            apiType:'cdcm',
        })
    })
    .then(response => response.json())
    .then(data => {
        document.querySelector('#result pre').textContent = JSON.stringify(data.data, null, 2);
        document.getElementById('loader').style.display = 'none';
    })
    .catch(error => {
        console.error('Error:', error);
        document.getElementById('loader').style.display = 'none';
        document.getElementById('result').innerHTML = `<p class="text-danger">Something went wrong.</p>`;
    });
});
///// Billing
document.getElementById('searchForm3').addEventListener('submit', function(e) {
    e.preventDefault();
    const consumerNumber = document.getElementById('consumerNumber3').value.trim();
    if (!consumerNumber) {
        alert('Please enter Consumer Number');
        return;
        document.getElementById('loader').style.display = 'none';
    }
    document.getElementById('loader').style.display = 'block';
    // Adjust the API URL and parameters as per your backend
    const apiUrl = 'https://complaint.dgvcl.com/api-test';
    fetch(apiUrl, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Authorization': 'Bearer your-token-if-needed'
        },
        body: JSON.stringify({
            consumer_number: consumerNumber,
            apiType:'cdcb',
        })
    })
    .then(response => response.json())
    .then(data => {
        document.querySelector('#result pre').textContent = JSON.stringify(data, null, 2);
        document.getElementById('loader').style.display = 'none';
    })
    .catch(error => {
        console.error('Error:', error);
        document.getElementById('loader').style.display = 'none';
        document.getElementById('result').innerHTML = `<p class="text-danger">Something went wrong.</p>`;
    });
});
//////////Otage Area
document.getElementById('searchForm4').addEventListener('submit', function(e) {
    e.preventDefault();
    const consumerNumber = document.getElementById('consumerNumber4').value.trim();
    if (!consumerNumber) {
        alert('Please enter Consumer Number');
        return;
        document.getElementById('loader').style.display = 'none';
    }
    document.getElementById('loader').style.display = 'block';
    // Adjust the API URL and parameters as per your backend
    const apiUrl = 'https://complaint.dgvcl.com/api-test';
    fetch(apiUrl, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            //'Authorization': 'Bearer your-token-if-needed'
        },
        body: JSON.stringify({
            consumer_number: consumerNumber,
            apiType:'cdco',
        })
    })
    .then(response => response.json())
    .then(data => {
        document.querySelector('#result pre').textContent = JSON.stringify(data, null, 2);
        document.getElementById('loader').style.display = 'none';
    })
    .catch(error => {
        console.error('Error:', error);
        document.getElementById('loader').style.display = 'none';
        document.getElementById('result').innerHTML = `<p class="text-danger">Something went wrong.</p>`;
    });
});
////////Call Recoding Mobile
document.getElementById('searchForm5').addEventListener('submit', function(e) {
    e.preventDefault();
    const mobileNumber = document.getElementById('consumerNumber5').value.trim();
    if (!mobileNumber) {
        alert('Please enter Mobile Number');
        return;
        document.getElementById('loader').style.display = 'none';
    }
    document.getElementById('loader').style.display = 'block';
    // Adjust the API URL and parameters as per your backend
    const apiUrl = 'https://complaint.dgvcl.com/api-test';
    fetch(apiUrl, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Authorization': 'Bearer your-token-if-needed'
        },
        body: JSON.stringify({
            consumer_number: mobileNumber,
            apiType:'crbym',
        })
    })
    .then(response => response.json())
    .then(data => {
        document.querySelector('#result pre').textContent = JSON.stringify(data.data, null, 2);
        document.getElementById('loader').style.display = 'none';
    })
    .catch(error => {
        console.error('Error:', error);
        document.getElementById('loader').style.display = 'none';
        document.getElementById('result').innerHTML = `<p class="text-danger">Something went wrong.</p>`;
    });
});
document.getElementById('searchForm6').addEventListener('submit', function(e) {
    e.preventDefault();
    const mobileNumber = document.getElementById('consumerNumber6').value.trim();
    if (!mobileNumber) {
        alert('Please enter consumer id');
        return;
        document.getElementById('loader').style.display = 'none';
    }
    document.getElementById('loader').style.display = 'block';
    // Adjust the API URL and parameters as per your backend
    const apiUrl = 'https://dgvclcrm.cyfuture.cloud/api/smtt';
    fetch(apiUrl, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Authorization': 'Bearer your-token-if-needed'
        },
        body: JSON.stringify({
            consumer_number: mobileNumber,
            apiType:'crbym',
        })
    })
    .then(response => response.json())
    .then(data => {
        const resultContainer = document.querySelector('#result pre');
        const loader = document.getElementById('loader');

        loader.style.display = 'none';

        if (data.status === 'success') {
            // If API returned success
            // resultContainer.textContent = JSON.stringify(data.data, null, 2);
            // resultContainer.style.color = 'green';

            if (data.data) 
            {
                resultContainer.textContent = JSON.stringify(data.data, null, 2);
                resultContainer.style.color = 'green';
            } else 
            {
                resultContainer.textContent = 'No records found for this consumer Number.';
                resultContainer.style.color = 'red';
            }
        } 
        else {
            // If API returned failed
            resultContainer.textContent = `Error: ${data.error || 'Unknown error'}`;
            resultContainer.style.color = 'red';
        }
    })
    .catch(error => {
        // Handle fetch/network error
        document.getElementById('loader').style.display = 'none';
        document.querySelector('#result pre').textContent = 'An error occurred: ' + error.message;
    });

});
</script>
</body>
</html>
