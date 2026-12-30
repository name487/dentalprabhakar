@props(['title'])
{{-- dompdf has no flexbox or CSS variables, and only DejaVu Sans includes the ₹ and ℞ signs. --}}
<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>{{ $title }}</title>
  <style>
    @page { margin: 36px 42px; }
    body { font: 12px/1.4 'DejaVu Sans', sans-serif; color: #1A2A2B; margin: 0; }
    h2 { color: #0D6A6F; font-size: 19px; margin: 0; }
    .small { font-size: 10px; color: #4A5F61; }
    .ph { display: table; width: 100%; border-bottom: 2px solid #0D6A6F; padding-bottom: 10px; }
    .ph > div { display: table-cell; vertical-align: top; }
    .pm { padding: 8px 0; border-bottom: 1px solid #DDE5E5; margin-bottom: 6px; }
    .pm span { display: inline-block; margin-right: 14px; }
    .pre { white-space: pre-line; }
    .rxs { font-size: 26px; color: #0D6A6F; margin: 8px 0 2px; }
    table { width: 100%; border-collapse: collapse; }
    tr { page-break-inside: avoid; }
    th, td { text-align: left; padding: 6px; border-bottom: 1px solid #DDE5E5; font-size: 11px; }
    th { font-size: 9px; text-transform: uppercase; color: #4A5F61; }
    ul { margin: 4px 0; padding-left: 18px; }
    .totals { display: table; width: 260px; margin-left: auto; }
    .totals > div { display: table-row; }
    .totals span { display: table-cell; padding: 3px 6px; }
    .totals span + span { text-align: right; }
    .totals .grand span { font-size: 14px; font-weight: bold; }
    .sig { margin-top: 48px; text-align: right; }
  </style>
</head>
<body>{{ $slot }}</body>
</html>
