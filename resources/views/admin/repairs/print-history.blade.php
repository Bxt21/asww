<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Repair History Report</title>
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
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        
        thead {
            background-color: #333;
            color: white;
        }
        
        th, td {
            padding: 12px;
            text-align: left;
            border: 1px solid #ddd;
        }
        
        th {
            font-weight: bold;
            font-size: 14px;
        }
        
        td {
            font-size: 13px;
        }
        
        tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        
        tbody tr:hover {
            background-color: #f0f0f0;
        }
        
        .status-badge {
            padding: 4px 8px;
            border-radius: 3px;
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
        }
        
        .status-completed {
            background-color: #d4edda;
            color: #155724;
        }
        
        .status-in-progress {
            background-color: #d1ecf1;
            color: #0c5460;
        }
        
        .status-declined {
            background-color: #f8d7da;
            color: #721c24;
        }
        
        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 2px solid #333;
            text-align: center;
            color: #666;
            font-size: 12px;
        }
        
        @media print {
            body {
                padding: 20px;
            }
            
            .no-print {
                display: none;
            }
            
            tbody tr:hover {
                background-color: transparent;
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
        
        .summary {
            margin-bottom: 20px;
            padding: 15px;
            background-color: #f0f0f0;
            border-left: 4px solid #333;
        }
        
        .summary strong {
            font-size: 16px;
        }
    </style>
</head>
<body>
    <button class="print-button no-print" onclick="window.print()">🖨️ Print</button>
    
    <div class="header">
        <h1>REPAIR HISTORY REPORT</h1>
        <p>All Completed Repairs</p>
        <p style="margin-top: 10px;">Generated on: {{ now()->format('F d, Y - h:i A') }}</p>
    </div>
    
    <div class="summary">
        <strong>Total Completed Repairs: {{ $repairs->count() }}</strong>
    </div>
    
    <table>
        <thead>
            <tr>
                <th style="width: 5%;">#</th>
                <th style="width: 15%;">Date</th>
                <th style="width: 20%;">User Name</th>
                <th style="width: 10%;">Department</th>
                <th style="width: 12%;">Repair Type</th>
                <th style="width: 10%;">Status</th>
                <th style="width: 28%;">Diagnosis Summary</th>
            </tr>
        </thead>
        <tbody>
            @forelse($repairs as $index => $repair)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $repair->complaint_date_time->format('M d, Y') }}</td>
                    <td>{{ $repair->user->full_name ?: $repair->user->name }}</td>
                    <td>{{ $repair->user->department ?: 'N/A' }}</td>
                    <td style="text-transform: capitalize;">{{ $repair->repair_type ?: 'N/A' }}</td>
                    <td>
                        @if($repair->diagnosis_status === 'completed')
                            <span class="status-badge status-completed">Completed</span>
                        @elseif($repair->diagnosis_status === 'in_progress')
                            <span class="status-badge status-in-progress">In Progress</span>
                        @else
                            <span class="status-badge status-declined">Declined</span>
                        @endif
                    </td>
                    <td>{{ Str::limit($repair->diagnosis ?: 'No diagnosis', 80) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center; padding: 40px; color: #999;">
                        No completed repairs found.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
    
    <div class="footer">
        <p>This is a computer-generated report.</p>
        <p>Printed by: {{ auth()->user()->full_name ?: auth()->user()->name }} (Admin)</p>
    </div>
    
    <script>
        // Auto-print on load (optional)
        // window.onload = function() { window.print(); }
    </script>
</body>
</html>
