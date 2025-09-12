<style>
    body {
        font-family: Arial, sans-serif;
        font-size: 10px;
        margin: 0;
        padding: 0;
        /*background-color: #f9f9f9;*/
    }

    .invoice-container {
        width: 100%;
        margin: 10px auto;
        background: #fff;
        border-radius: 8px;
        /*box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);*/
        padding: 10px;
    }

    .top {
        text-align: center;
        font-size: 18px;
        font-weight: bold;
        color: #333;
    }

    .toptext {
        text-align: center;
        font-size: 10px;
        font-style: italic;
        color: #333;
    }

    .header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }
    .header .logo {
        font-size: 24px;
        font-weight: bold;
        color: #333;
    }
    .header .invoice-details {
        text-align: center;
        padding: 10px;
    }
    .section {
        margin-bottom: 5px;
    }
    .section h2 {
        font-size: 14px;
        color: #555;
        /*line-height: 1.8;*/
    }
    .section h3 {
        font-size: 10px;
        color: #555;
        line-height: 0.2px;
    }
    .table_th_col1 {
        width: 35%;
        border-collapse: collapse;
        word-wrap: break-word;
    }
    .table_th_col2 {
        width: auto;
        border-collapse: collapse;
        word-wrap: break-word;
    }
    .table_th_col3 {
        width: 35%;
        border-collapse: collapse;
        word-wrap: break-word;
    }
    .details-table {
        width: 100%;
        border-collapse: collapse;
    }
    .details-table th, .details-table td {
        padding: 8px;
        text-align: left;
        border-bottom: 1px solid #ddd;
    }
    .details-table th {
        background-color: #f2f2f2;
    }
    .summary {
        text-align: right;
        margin-top: 20px;
    }
    .summary .total {
        font-size: 12px;
        font-weight: bold;
        color: #333;
    }
    .footer {
        position: fixed;
        bottom: -0px;
        left: 0;
        width: 100%;
        text-align: left;
        font-size: 10px;
        color: gray;
    }
    .logo-absolute {
        position: absolute;
        top: 0.5px;
        /*bottom: 20px;*/
        left: 20px;
        height: 60px;
        width: 60px;
        border-radius: 50%;
    }
    br:after {
        /*border: 1px none black;
        border-bottom-style: dashed;*/
        content: "";
        padding: 0 6px 0;
    }
</style>