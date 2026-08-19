<!doctype html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>فاکتور #{{ $order->tracking_code }}</title>

    <link href="http://cdn.font-store.ir/yekan.css" rel="stylesheet">

    <style>
        :root {
            --bg: #f6f7fb;
            --border: #e5e7eb;
            --text: #111827;
            --muted: #6b7280;
            --accent: #2563eb;
        }

        body {
            margin: 0;
            background: var(--bg);
            font: 14px/1.8 "Vazirmatn", Tahoma, Arial;
            color: var(--text);
        }

        .invoice {
            max-width: 880px;
            margin: 32px auto;
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 12px;
            box-shadow: 0 6px 24px rgba(0, 0, 0, .05);
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            padding: 24px;
            border-bottom: 1px solid var(--border);
        }

        .title {
            font-size: 20px;
            font-weight: 700;
            margin: 0 0 8px;
        }

        .meta {
            color: var(--muted);
            font-size: 13px;
        }

        .badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 999px;
            background: #eef2ff;
            color: #3730a3;
            font-size: 12px;
        }

        .content {
            padding: 24px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid var(--border);
            text-align: right;
        }

        th {
            background: #f9fafb;
            font-weight: 600;
        }

        .summary {
            margin-top: 16px;
            display: flex;
            justify-content: flex-end;
        }

        .summary table {
            width: auto;
            min-width: 320px;
        }

        .summary td {
            border: none;
            padding: 6px 0;
        }

        .summary .label {
            color: var(--muted);
        }

        .total {
            font-size: 16px;
            font-weight: 700;
            color: var(--accent);
        }

        .footer {
            padding: 16px 24px;
            border-top: 1px solid var(--border);
            color: var(--muted);
            font-size: 12px;
        }

        .status-paid {
            background: #ecfdf5;
            color: #065f46;
        }

        body {
            font-family: IRANYekanFN;
        }
    </style>
</head>
<body>

<div class="invoice">
    <div class="header">
        <div>
            <h1 class="title">فاکتور خرید</h1>
            <div class="meta">شناسه سفارش: {{ $order->tracking_code }}</div>
            <div class="meta">تاریخ: {{ verta($order->created_at)->format('Y/m/d H:i') }}</div>
            <div class="meta">کد پیگیری: {{ $payment->tracking_code ?? 'هنوز پرداختی انجام نشده' }}</div>
            <div class="meta">شماره تراکنش: {{ $payment->transaction_id ?? 'هنوز پرداختی انجام نشده' }}</div>
        </div>

        <span class="badge status-paid">پرداخت شما با موفقیت انجام شد.</span>
    </div>

    <div class="content">
        <table>
            <thead>
            <tr>
                <th>#</th>
                <th>عنوان دوره</th>
                <th>قیمت نهایی</th>
            </tr>
            </thead>
            <tbody>
            @foreach($order->items as $i => $item)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $item->course_title }}</td>
                    <td>{{ number_format($item->price) }} تومان</td>
                </tr>

            @endforeach
            </tbody>
        </table>

        <div class="summary">
            <table>
                <tr>
                    <td class="label">جمع جزء:</td>
                    <td>{{ number_format(intdiv($order->subtotal, 10)) }} تومان</td>
                </tr>
                <tr>
                    <td class="label">تخفیف:</td>
                    <td>{{ number_format(intdiv($order->discount, 10)) }} تومان</td>
                </tr>
                <tr>
                    <td class="label total">مبلغ نهایی:</td>
                    <td class="total">{{ number_format(intdiv($order->final_amount, 10)) }} تومان</td>
                </tr>
            </table>
        </div>

        @if($order->description)
            <div style="margin-top:12px;color:var(--muted)">
                توضیحات: {{ $order->description }}
            </div>
        @endif
    </div>

    <div style="background-color: #a2ffca; border: 2px solid #01c050; border-radius: 5px; padding: 5px 10px 5px 0;">
        از اینکه مارا برای آموزش خودانتخاب کردید سپاس‌گذاریم 🌱🌺
    </div>

    <div class="footer">
        این فاکتور به‌صورت خودکار تولید شده است.
    </div>
</div>
</body>
</html>
