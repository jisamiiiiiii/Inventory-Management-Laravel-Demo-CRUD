<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory Management System</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
  
            --accent-color: #f59e0b; 
            --glass-bg: rgba(15, 23, 42, 0.65); 
            --glass-border: rgba(255, 255, 255, 0.12);
            --text-dim: #cbd5e1;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            margin: 0;
            padding: 0;
            color: white;
            min-height: 100vh;
            
            background-image: url('https://www.vodjo.com/wp-content/uploads/2025/05/Warehouse-Management-System-WMS.jpg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            background-repeat: no-repeat;

            display: flex;
            justify-content: center;
            align-items: flex-start;
        }

        body::before {
            content: "";
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background: linear-gradient(135deg, rgba(15, 23, 42, 0.4), rgba(30, 27, 75, 0.4));
            z-index: -1;
        }

        .main-container {
            width: 90%;
            max-width: 1150px;
            margin: 60px auto;
            background: var(--glass-bg);

            backdrop-filter: blur(10px); 
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid var(--glass-border);
            border-radius: 32px;
            padding: 45px;
            box-shadow: 0 40px 100px -20px rgba(0, 0, 0, 0.7);
        }

        .btn-primary {
            background: var(--accent-color);
            color: #1e1b4b;
            padding: 12px 28px;
            border-radius: 14px;
            text-decoration: none;
            font-weight: 700;
            font-size: 14px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: inline-flex;
            align-items: center;
            border: none;
            cursor: pointer;
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px -5px rgba(245, 158, 11, 0.4);
            filter: brightness(1.1);
        }

        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 12px;
        }

        th {
            text-align: left;
            padding: 0 20px 10px;
            color: var(--text-dim);
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
        }

        td {
            padding: 22px 20px;
            background: rgba(255, 255, 255, 0.03);
            border-top: 1px solid var(--glass-border);
            border-bottom: 1px solid var(--glass-border);
            transition: all 0.2s;
        }

        tr:hover td {
            background: rgba(255, 255, 255, 0.07);
            transform: scale(1.002);
        }

        td:first-child { border-left: 1px solid var(--glass-border); border-radius: 18px 0 0 18px; }
        td:last-child { border-right: 1px solid var(--glass-border); border-radius: 0 18px 18px 0; }

        input {
            background: rgba(0, 0, 0, 0.25) !important;
            border: 1px solid var(--glass-border) !important;
            border-radius: 14px !important;
            padding: 14px !important;
            color: white !important;
            font-family: inherit;
        }

        input:focus {
            border-color: var(--accent-color) !important;
            background: rgba(0, 0, 0, 0.45) !important;
            box-shadow: 0 0 0 4px rgba(245, 158, 11, 0.1);
        }

        @media print {
            body::before { display: none; }
            body { background: white !important; color: black !important; }
            .main-container { background: white !important; border: none; box-shadow: none; margin: 0; width: 100%; padding: 0;}
            .btn-primary, form, .stats-container, td:last-child, th:last-child { display: none !important; }
        }
    </style>
</head>
<body>
    <div class="main-container">
        @yield('content')
    </div>
</body>
</html>