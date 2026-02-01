<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Repair Report - {{ $repair->user->full_name }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: Arial, sans-serif;
            padding: 40px;
            line-height: 1.6;
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #333;
            padding-bottom: 20px;
        }
        
        .header h1 {
            font-size: 24px;
            margin-bottom: 5px;
        }
        
        .header p {
            color: #666;
            font-size: 14px;
        }
        
        .section {
            margin-bottom: 25px;
        }
        
        .section-title {
            background-color: #f0f0f0;
            padding: 10px;
            font-weight: bold;
            font-size: 16px;
            margin-bottom: 15px;
            border-left: 4px solid #333;
        }
        
        .info-row {
            display: flex;
            margin-bottom: 10px;
            padding: 8px 0;
            border-bottom: 1px solid #eee;
        }
        
        .info-label {
            font-weight: bold;
            width: 200px;
            flex-shrink: 0;
        }
        
        .info-value {
            flex: 1;
        }
        
        .text-box {
            border: 1px solid #ddd;
            padding: 15px;
            background-color: #f9f9f9;
            margin-top: 10px;
            white-space: pre-wrap;
        }
        
        .footer {
            margin-top: 50px;
            padding-top: 20px;
            border-top: 2px solid #333;
        }
        
        .signature-line {
            margin-top: 60px;
            border-top: 1px solid #333;
            width: 300px;
            padding-top: 5px;
            text-align: center;
        }
        
        @media print {
            body {
                padding: 20px;
            }
            
            .no-print {
                display: none;
            }
        }
        
        .print-button {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 10px 20px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }
        
        .print-button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <button class="print-button no-print" onclick="window.print()">🖨️ Print</button>
    
    <div class="header">
        <h1>REPAIR REQUEST REPORT</h1>
        <p>Diagnosis and Recommendations</p>
    </div>
    
    <div class="section">
        <div class="section-title">User Information</div>
        <div class="info-row">
            <div class="info-label">Name:</div>
            <div class="info-value">{{ $repair->user->full_name ?: $repair->user->name }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Rank:</div>
            <div class="info-value">{{ $repair->user->rank ?: 'N/A' }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Department:</div>
            <div class="info-value">{{ $repair->user->department ?: 'N/A' }}</div>
        </div>
    </div>
    
    <div class="section">
        <div class="section-title">Repair Details</div>
        <div class="info-row">
            <div class="info-label">Repair Type:</div>
            <div class="info-value" style="text-transform: capitalize;">{{ $repair->repair_type ?: 'N/A' }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Date & Time:</div>
            <div class="info-value">{{ $repair->complaint_date_time->format('F d, Y - h:i A') }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Status:</div>
            <div class="info-value" style="text-transform: capitalize;">{{ str_replace('_', ' ', $repair->diagnosis_status) }}</div>
        </div>
        @if($repair->date_release)
        <div class="info-row">
            <div class="info-label">Date Released:</div>
            <div class="info-value">{{ $repair->date_release->format('F d, Y') }}</div>
        </div>
        @endif
    </div>
    
    <div class="section">
        <div class="section-title">Complaint</div>
        <div class="text-box">{{ $repair->complaint }}</div>
    </div>
    
    <div class="section">
        <div class="section-title">Diagnosis</div>
        <div class="text-box">{{ $repair->diagnosis ?: 'No diagnosis provided yet.' }}</div>
    </div>
    
    <div class="section">
        <div class="section-title">Recommendations</div>
        <div class="text-box">{{ $repair->recommendations ?: 'No recommendations provided yet.' }}</div>
    </div>
    
    <div class="footer">
        <div class="info-row">
            <div class="info-label">Received by:</div>
            <div class="info-value">{{ auth()->user()->full_name ?: auth()->user()->name }} (Admin)</div>
        </div>
        
        <div class="signature-line">
            Admin Signature
        </div>
    </div>
    
    <script>
        // Auto-print on load (optional)
        // window.onload = function() { window.print(); }
    </script>
</body>
</html>
