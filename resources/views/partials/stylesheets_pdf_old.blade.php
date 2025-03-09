<style>
    body {
        font-family: Arial, sans-serif;
        margin: 0;
        padding: 0;
        background-color: #f8f9fa;
    }

    .container {
        /*width: 210mm;*/ /* A4 width */
        /*height: 297mm;*/ /* A4 height */
        margin: 0 auto;
        background-color: white;
        padding: 10mm;
        box-sizing: border-box;
    }

    .header {
        display: flex;
        justify-content: space-between;
        margin-bottom: 20px;
    }

    .header .logo {
        font-size: 24px;
        font-weight: bold;
        color: #333;
    }

    .header .company-details {
        text-align: left;
        font-size: 14px;
        color: #555;
    }

    .invoice-details {
        margin-bottom: 20px;
    }

    .invoice-details table {
        width: 100%;
        border-collapse: collapse;
    }

    .invoice-details th,
    .invoice-details td {
        text-align: left;
        padding: 5px;
    }

    .invoice-details th {
        background-color: #f2f2f2;
        font-weight: bold;
    }

    .items {
        margin-bottom: 20px;
    }

    .items table {
        width: 100%;
        border-collapse: collapse;
        border: 1px solid #ddd;
    }

    .items th,
    .items td {
        border: 1px solid #ddd;
        padding: 10px;
        text-align: left;
    }

    .items th {
        background-color: #f2f2f2;
    }

    .total {
        text-align: right;
        font-weight: bold;
        margin-top: 10px;
    }

    .footer {
        margin-top: 20px;
        text-align: center;
        font-size: 12px;
        color: #777;
    }
</style>

<style type="text/css">
    <style>
    /* Grid system (simplified) */
    .row {
        display: flex;
        flex-wrap: wrap;
        margin-right: -15px;
        margin-left: -15px;
    }

    .col {
        flex: 1 0 0%;
        max-width: 100%;
        padding-right: 15px;
        padding-left: 15px;
    }

    /* Table styles */
    table {
        width: 100%;
        margin-bottom: 1rem;
        color: #212529;
        border-collapse: collapse;
    }

    th, td {
        padding: 0.75rem;
        vertical-align: top;
        border-top: 1px solid #dee2e6;
    }

    thead th {
        vertical-align: bottom;
        border-bottom: 2px solid #dee2e6;
    }

    tbody + tbody {
        border-top: 2px solid #dee2e6;
    }

    /* Utilities */
    .text-center {
        text-align: center !important;
    }

    .text-right {
        text-align: right !important;
    }

    .font-weight-bold {
        font-weight: bold !important;
    }
</style>