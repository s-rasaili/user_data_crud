<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AJAX CRUD Practice - Bootstrap</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@300;400;700&family=Merriweather:wght@400;700&display=swap" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        * {
            font-family: 'Lato', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px 0;
            font-family: 'Lato', sans-serif;
            font-weight: 400;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: 'Merriweather', serif;
            font-weight: 700;
        }

        .main-container {
            max-width: 1400px;
            margin: 0 auto;
        }

        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
        }

        .card-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 10px 10px 0 0;
            font-weight: 600;
            padding: 20px;
        }

        .card-header h4 {
            font-family: 'Merriweather', serif;
            font-weight: 700;
            font-size: 24px;
        }

        .card-body {
            padding: 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            font-family: 'Lato', sans-serif;
            font-weight: 600;
            color: #555;
            margin-bottom: 8px;
        }

        .form-control {
            font-family: 'Lato', sans-serif;
            border: 2px solid #e0e0e0;
            border-radius: 5px;
            padding: 10px 15px;
            transition: border-color 0.3s ease;
        }

        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }

        .btn-submit {
            font-family: 'Lato', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            font-weight: 600;
            padding: 12px 30px;
            width: 100%;
            border-radius: 5px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
            color: white;
        }

        .btn-refresh {
            font-family: 'Lato', sans-serif;
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            border: none;
            color: white;
            font-weight: 600;
            padding: 12px 30px;
            width: 100%;
            margin-bottom: 20px;
            border-radius: 5px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .btn-refresh:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(40, 167, 69, 0.4);
            color: white;
        }

        .btn-edit {
            font-family: 'Lato', sans-serif;
            background: #007bff;
            border: none;
            color: white;
            padding: 5px 12px;
            border-radius: 3px;
            font-size: 13px;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        .btn-edit:hover {
            background: #0056b3;
            color: white;
        }

        .btn-delete {
            font-family: 'Lato', sans-serif;
            background: #dc3545;
            border: none;
            color: white;
            padding: 5px 12px;
            border-radius: 3px;
            font-size: 13px;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        .btn-delete:hover {
            background: #c82333;
            color: white;
        }

        .alert-response {
            margin-top: 20px;
            border-radius: 5px;
            display: none;
            align-items: center;
            text-align: center;
            font-family: 'Lato', sans-serif;
        }

        .alert-response.show {
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .success-checkmark {
            width: 60px;
            height: 60px;
            margin: 0 auto 15px;
            display: none;
        }

        .success-checkmark.show {
            display: block;
        }

        .check-icon {
            width: 60px;
            height: 60px;
            position: relative;
            border-radius: 50%;
            box-sizing: content-box;
            border: 4px solid #28a745;
        }

        .check-icon::before {
            top: 3px;
            left: -2px;
            width: 30px;
            transform-origin: 100% 50%;
            border-radius: 100px 0 0 100px;
        }

        .check-icon::after {
            top: 0;
            left: 30px;
            width: 60px;
            transform-origin: 0 50%;
            border-radius: 0 100px 100px 0;
            animation: rotate-circle 4.25s ease-in;
        }

        .check-icon::before,
        .check-icon::after {
            content: '';
            height: 100px;
            position: absolute;
            background: #fff;
            transform: rotate(-45deg);
        }

        .icon-line {
            height: 5px;
            background-color: #28a745;
            display: block;
            border-radius: 2px;
            position: absolute;
            z-index: 10;
        }

        .icon-line.line-tip {
            top: 35px;
            left: 10px;
            width: 20px;
            transform: rotate(45deg);
            animation: icon-line-tip 0.75s;
        }

        .icon-line.line-long {
            top: 29px;
            right: 6px;
            width: 35px;
            transform: rotate(-45deg);
            animation: icon-line-long 0.75s;
        }

        .icon-circle {
            top: -4px;
            left: -4px;
            z-index: 10;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            position: absolute;
            box-sizing: content-box;
            border: 4px solid rgba(40, 167, 69, 0.5);
        }

        .icon-fix {
            top: 8px;
            width: 5px;
            left: 20px;
            z-index: 1;
            height: 65px;
            position: absolute;
            transform: rotate(-45deg);
            background-color: #fff;
        }

        @keyframes rotate-circle {
            0% { transform: rotate(-45deg); }
            5% { transform: rotate(-45deg); }
            12% { transform: rotate(-405deg); }
            100% { transform: rotate(-405deg); }
        }

        @keyframes icon-line-tip {
            0% { width: 0; left: 1px; top: 19px; }
            54% { width: 0; left: 1px; top: 19px; }
            70% { width: 40px; left: -6px; top: 30px; }
            84% { width: 15px; left: 15px; top: 38px; }
            100% { width: 20px; left: 10px; top: 35px; }
        }

        @keyframes icon-line-long {
            0% { width: 0; right: 46px; top: 54px; }
            65% { width: 0; right: 46px; top: 54px; }
            84% { width: 40px; right: 0px; top: 27px; }
            100% { width: 35px; right: 6px; top: 29px; }
        }

        .success-message {
            font-family: 'Lato', sans-serif;
            color: #155724;
            font-size: 16px;
            font-weight: 600;
        }

        table.table {
            margin-bottom: 0;
            font-family: 'Lato', sans-serif;
        }

        table thead th {
            font-family: 'Merriweather', serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            font-weight: 700;
            cursor: pointer;
            user-select: none;
            padding: 12px 10px;
            font-size: 13px;
            text-transform: uppercase;
        }

        table thead th:hover {
            background: linear-gradient(135deg, #5568d3 0%, #663a91 100%);
        }

        table thead th.sort-asc::after {
            content: " ▲";
            font-size: 10px;
        }

        table thead th.sort-desc::after {
            content: " ▼";
            font-size: 10px;
        }

        table tbody td {
            font-family: 'Lato', sans-serif;
            vertical-align: middle;
            padding: 10px;
            font-size: 14px;
        }

        table tbody tr:hover {
            background-color: #f8f9fa;
        }

        .action-buttons {
            display: flex;
            gap: 5px;
        }

        .table-responsive {
            border-radius: 0 0 10px 10px;
        }

        .no-data {
            font-family: 'Lato', sans-serif;
            text-align: center;
            padding: 30px;
            color: #999;
            font-style: italic;
        }

        .modal-title {
            font-family: 'Merriweather', serif;
            font-weight: 700;
        }

        .modal-body {
            font-family: 'Lato', sans-serif;
        }

        @media (max-width: 768px) {
            .card-body {
                padding: 20px;
            }

            table thead th {
                font-size: 12px;
                padding: 8px 6px;
            }

            table tbody td {
                padding: 8px 6px;
                font-size: 13px;
            }

            .card-header {
                padding: 15px;
                font-size: 18px;
            }
        }

        @media (max-width: 576px) {
            .card-body {
                padding: 15px;
            }

            .card-header {
                padding: 12px;
                font-size: 16px;
            }

            table thead th {
                font-size: 11px;
                padding: 6px 4px;
            }

            table tbody td {
                padding: 6px 4px;
                font-size: 12px;
            }

            .action-buttons {
                flex-direction: column;
                gap: 3px;
            }
        }
        .spinner-border-sm {
                width: 1rem;
                height: 1rem;
                border-width: 0.2em;
        }
        #refreshIcon {
            transition: transform 0.3s ease;
        }

        #refreshIcon.spin {
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .btn-refresh:disabled {
            opacity: 0.65;
            cursor: not-allowed;
        }
    </style>
</head>