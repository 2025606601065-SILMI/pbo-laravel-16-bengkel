<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Struk {{ $workOrder->invoice_no }}</title>
    <style>
        body {
            font-family: 'Courier New', Courier, monospace;
            background: #f1f5f9;
            margin: 0;
            padding: 16px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .receipt {
            width: 58mm;
            background: #ffffff;
            padding: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            font-size: 11px;
            line-height: 1.35;
            white-space: pre-wrap;
            word-break: break-word;
        }
        .actions {
            margin-top: 14px;
            display: flex;
            gap: 8px;
        }
        .btn {
            padding: 8px 14px;
            border-radius: 8px;
            border: none;
            font-family: sans-serif;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
        }
        .btn-print { background: #1e293b; color: #fff; }
        .btn-back { background: #e2e8f0; color: #334155; }
        @media print {
            body { background: #fff; padding: 0; }
            .receipt { box-shadow: none; width: 58mm; padding: 0; }
            .actions { display: none; }
        }
    </style>
</head>
<body>
    <div class="receipt">{{ $thermalText }}</div>

    <div class="actions">
        <a href="{{ route('work-orders.show', $workOrder) }}" class="btn btn-back">Kembali</a>
        <button type="button" onclick="window.print()" class="btn btn-print">Print Struk</button>
    </div>
</body>
</html>
