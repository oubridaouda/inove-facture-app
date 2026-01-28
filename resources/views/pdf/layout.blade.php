<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>@yield('title')</title>
    <style>
        @page {
            margin: 15mm 20mm 25mm 20mm;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 15px;
            color: #000;
            line-height: 1.4;
            background: #fff;
        }

        /* Header */
        .header {
            border: 2px solid #000;
            border-left: 8px solid #FFD700;
            padding: 15px 20px;
            margin-bottom: 0;
        }

        .header-table {
            width: 100%;
        }

        .logo-cell {
            width: 100px;
            vertical-align: middle;
        }

        .logo-img {
            width: 100px;
            height: 100px;
        }

        .company-cell {
            vertical-align: middle;
            text-align: center;
        }

        .company-name {
            font-size: 42px;
            font-weight: bold;
            margin-bottom: 8px;
            letter-spacing: 1px;
        }

        .company-name .black {
            color: #000;
        }

        .company-name .green {
            color: #4CAF50;
        }

        .contact-line {
            font-size: 14px;
            margin: 3px 0;
        }

        .contact-line a {
            color: #0066CC;
            text-decoration: underline;
        }

        /* Ligne sous header */
        .header-line {
            height: 6px;
            background-color: #000;
            margin-bottom: 40px;
        }

        /* Date et lieu */
        .date-location {
            text-align: right;
            font-style: italic;
            font-size: 15px;
            font-weight: bold;
            margin: 30px 0 20px 0;
        }

        /* Titre document */
        .document-title {
            text-align: center;
            font-size: 18px;
            font-weight: bold;
            margin: 25px 0;
            letter-spacing: 1px;
        }

        /* Sections info */
        .section {
            margin: 18px 0;
            font-size: 15px;
        }

        .section strong {
            font-weight: bold;
        }

        .info-line {
            margin: 18px 0;
            font-size: 15px;
        }

        .client-info {
            margin: 20px 0;
            font-weight: bold;
            font-size: 15px;
        }

        /* Tableau des articles */
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin: 30px 0;
            font-size: 15px;
        }

        .items-table th {
            background-color: #F5F5F5;
            border: 2px solid #000;
            padding: 10px 8px;
            text-align: center;
            font-weight: bold;
            vertical-align: middle;
        }

        .items-table td {
            border: 2px solid #000;
            padding: 10px 8px;
            vertical-align: middle;
        }

        .items-table .center {
            text-align: center;
        }

        .items-table .right {
            text-align: right;
        }

        .items-table .total-row {
            background-color: #F9F9F9;
        }

        .items-table .total-row td {
            font-weight: bold;
        }

        /* Montant en lettres */
        .amount-words {
            margin: 25px 0;
            font-weight: bold;
            line-height: 1.5;
            font-size: 15px;
            text-align: justify;
        }

        /* Signature */
        .signature {
            margin-top: 100px;
            text-align: right;
            font-size: 15px;
        }

        .signature-section {
            margin-top: 100px;
            text-align: right;
            font-size: 15px;
        }

        .signature-title {
            margin-bottom: 100px;
            font-weight: normal;
        }

        .signature-name {
            font-weight: bold;
            font-size: 16px;
        }

        /* Signature double (bordereau) */
        .signature-double {
            width: 100%;
            margin-top: 60px;
        }

        .signature-double td {
            width: 50%;
            font-size: 11pt;
            text-decoration: underline;
        }

        .signature-double .left {
            text-align: left;
        }

        .signature-double .right {
            text-align: right;
        }

        /* Footer */
        .footer {
            position: fixed;
            bottom: -15mm;
            left: 0;
            right: 0;
            padding: 0 0mm;
        }

        .footer-line {
            height: 5px;
            background: #4CAF50;
            margin-bottom: 10px;
        }

        .footer-text {
            text-align: center;
            font-size: 13px;
            font-weight: bold;
        }

        /* Contenu principal */
        .content {
            padding: 0 40px;
        }

        /* Notes */
        .notes-section {
            margin: 15px 0;
            padding: 10px;
            background-color: #f9f9f9;
            border-left: 3px solid #4CAF50;
        }

        .notes-title {
            font-weight: bold;
            margin-bottom: 5px;
        }

        .notes-content {
            font-size: 10pt;
        }
    </style>
    @yield('styles')
</head>
<body>
    <!-- Header -->
    <div style="padding: 20 40px;">
    <div class="header">
        <table class="header-table" cellpadding="0" cellspacing="0">
            <tr>
                <td class="logo-cell">
                    @if($company->logo)
                        <img class="logo-img" src="{{ public_path('storage/' . $company->logo) }}" alt="Logo">
                    @else
                        <div style="width: 70px; height: 100px; border: 3px solid #4CAF50; border-radius: 50%; text-align: center; line-height: 100px; font-size: 32px; font-weight: bold; color: #4CAF50;">ITS</div>
                    @endif
                </td>
                <td class="company-cell">
                    <div class="company-name">
                        <span class="black">Inove </span><span class="green">Tech Service</span>
                    </div>
                    <div class="contact-line">
                        <em>E-Mail:</em> <a href="mailto:{{ $company->email }}">{{ $company->email }}</a> / <em>Contact:</em> {{ $company->phone1 }}@if($company->phone2) / {{ $company->phone2 }}@endif
                    </div>
                </td>
            </tr>
        </table>
    </div>
    <div class="header-line"></div>
    </div>

    <div class="content">
        @yield('content')
    </div>

    <!-- Footer -->
    <div class="footer">
        <div class="footer-line"></div>
        <div class="footer-text">
            N°RCCM: {{ $company->rccm }}&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;IFU: {{ $company->ifu }}
        </div>
    </div>
</body>
</html>
