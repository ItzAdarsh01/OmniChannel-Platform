<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Feeder Outage Details</title>
    <style>
        body {
            font-size: 25px;
            font-family: Arial, sans-serif;
            margin: 30px;
            background-color: #f8f9fa;
        }
        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background-color: #fff;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #343a40;
            color: #fff;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        tr:hover {
            background-color: #ddd;
        }
        .no-data {
            text-align: center;
            padding: 20px;
            color: #777;
        }
        #scrollContainer {
            max-height: 800px; /* Adjust as needed */
            overflow-y: hidden; /* Hide overflow initially, we'll manage content dynamically */
            border: 1px solid #ccc;
        }

        #outageTable thead th {
            position: sticky;
            top: 0;
            background-color: #343a40; /* same as header */
            color: white;
            z-index: 10;
        }
    </style>
</head>
<body>

<h1>All Feeder Outage Details</h1>
<div style="padding: 10px; width: fit-content; font-family: Arial, sans-serif;">
    <ul style="list-style: none; padding: 0; margin: 5px 0 0 0; display: flex; flex-wrap: wrap; gap: 30px;">
        <li style="display: inline-flex; align-items: center;">
            <span style="width: 15px; height: 20px; background-color: #ffcccc; margin-right: 5px;"></span><b>Maintenance({{$counts['Maintenance']}})</b>
        </li>
        <li style="display: inline-flex; align-items: center;">
            <span style="width: 15px; height: 20px; background-color: #fff3cd; margin-right: 5px;"></span><b>Fault({{$counts['Fault']}})</b>
        </li>
        <li style="display: inline-flex; align-items: center;">
            <span style="width: 15px; height: 20px; background-color: #0bb7d6; margin-right: 5px;"></span><b>Safety Reason({{$counts['Safety_Reason']}})</b>
        </li>
        <li style="display: inline-flex; align-items: center;">
            <span style="width: 15px; height: 20px; background-color: #75db8d; margin-right: 5px;"></span><b>Tree Cutting({{$counts['Tree_Cutting']}})</b>
        </li>
        <li style="display: inline-flex; align-items: center;">
            <span style="width: 15px; height: 20px; background-color: #aa65d4; margin-right: 5px;"></span><b>Cable Work({{$counts['Cable_Work']}})</b>
        </li>
        <li style="display: inline-flex; align-items: center;">
            <span style="width: 15px; height: 20px; background-color: #d5841a; margin-right: 5px;"></span><b>Shutdown({{$counts['Shutdown']}})</b>
        </li>
        <li style="display: inline-flex; align-items: center;">
            <span style="width: 15px; height: 20px; background-color: #e2e3e5; margin-right: 5px;"></span><b>Other / Unknown({{$counts['Other/Unknown']}})</b>
        </li>
    </ul>
</div>

<div id="scrollContainer">
    <table id="outageTable">
        <thead>
            <tr>
                <th>SS Name</th>
                <th>Feeder Code</th>
                <th>Feeder Name</th>
                <th>Subdivision</th>
                <th>PSD Date</th>
                <th>From Time</th>
                <th>To Time</th>
                <th>Total Time</th>
                <th>Reason</th>
                <th>IVR Reason</th>
                <th>Outage Type</th>
            </tr>
        </thead>
        <tbody id="outageTableBody">
            {{-- Data will be inserted here by JavaScript --}}
        </tbody>
    </table>
</div>

{{-- Store outage data as a JSON object for JavaScript to access --}}
<script id="outageData" type="application/json">
    {!! json_encode($outages) !!}
</script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const outageData = JSON.parse(document.getElementById('outageData').textContent);
        const outageTableBody = document.getElementById('outageTableBody');
        const chunkSize = 5; // Number of rows to display at once
        let currentIndex = 0;

        function getRowColor(ivrReason) {
            const lowerIvrReason = ivrReason.toLowerCase();
            if (lowerIvrReason.includes('maintenance')) {
                return '#ffcccc'; // Light Red
            } else if (lowerIvrReason.includes('fault')) {
                return '#fff3cd'; // Light Yellow
            } else if (lowerIvrReason.includes('safety') || lowerIvrReason.includes('load')) {
                return '#0bb7d6'; // Light Blue
            } else if (lowerIvrReason.includes('tree')) {
                return '#75db8d'; // Light Green
            } else if (lowerIvrReason.includes('cable')) {
                return '#aa65d4'; // Purple
            } else if (lowerIvrReason.includes('shutdown')) {
                return '#d5841a'; // Orange
            } else {
                return '#e2e3e5'; // default gray for unknown
            }
        }

        function calculateTotalTime(fromTime, toTime) 
        {
                if (!fromTime || !toTime) return '';

                const from = new Date(`1970-01-01T${fromTime}`);
                const to = new Date(`1970-01-01T${toTime}`);

                // Handle cases where toTime is past midnight (next day)
                if (to < from) {
                    to.setDate(to.getDate() + 1);
                }

                const diffMs = to - from;
                const hours = String(Math.floor(diffMs / 3600000)).padStart(2, '0');
                const minutes = String(Math.floor((diffMs % 3600000) / 60000)).padStart(2, '0');
                const seconds = String(Math.floor((diffMs % 60000) / 1000)).padStart(2, '0');

                return `${hours}:${minutes}:${seconds}`;
         }


        function displayNextChunk() {
            outageTableBody.innerHTML = ''; // Clear previous rows

            if (outageData.length === 0) {
                outageTableBody.innerHTML = '<tr><td colspan="10" class="no-data">No outage data available</td></tr>';
                setTimeout(() => {
                    window.location.reload(); // Reload if no data
                }, 2000); // Wait 2 seconds before reloading
                return;
            }

            const chunk = outageData.slice(currentIndex, currentIndex + chunkSize);

            if (chunk.length === 0) {
                // All data has been displayed, reload the page to fetch new data
                setTimeout(() => {
                    window.location.reload();
                }, 100); // Wait 0.1 seconds before reloading
                return;
            }

            chunk.forEach(outage => {
                const row = document.createElement('tr');
                const rowColor = getRowColor(outage.IVRReason || '');
                row.style.backgroundColor = rowColor;

                row.innerHTML = `
                    <td>${outage.SSName || ''}</td>
                    <td>${outage.FeederCode || ''}</td>
                    <td>${outage.FeederName || ''}</td>
                    <td>${outage.SDOName || ''}</td>
                    <td>${outage.PSDDate || ''}</td>
                    <td>${outage.FromTime || ''}</td>
                    <td>${outage.ToTime || ''}</td>
                    <td>${calculateTotalTime(outage.FromTime, outage.ToTime)}</td>
                    <td>${outage.Reason || ''}</td>
                    <td>${outage.IVRReason || ''}</td>
                    <td>${outage.OutageType || ''}</td>
                `;
                outageTableBody.appendChild(row);
            });

            currentIndex += chunkSize;

            // Determine the delay before showing the next chunk or reloading
            const delayBetweenChunks = 10000; // 10 seconds to display each chunk
            setTimeout(displayNextChunk, delayBetweenChunks);
        }

        displayNextChunk();
    });
</script>

</body>
</html>