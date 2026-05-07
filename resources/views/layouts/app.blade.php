<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PM System</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(120deg, #0f2027, #203a43, #2c5364);
            min-height: 100vh;
            font-family: 'Segoe UI', sans-serif;
        }

        .glass {
            background: rgba(255,255,255,0.08);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border-radius: 16px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.3);
            border: 1px solid rgba(255,255,255,0.15);
        }

        .sidebar {
            height: 100vh;
            padding: 25px;
            color: white;
        }

        .sidebar h3 {
            text-align: center;
            font-weight: bold;
            margin-bottom: 40px;
            letter-spacing: 2px;
        }

        .sidebar a {
            color: #e0e0e0;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 15px;
            border-radius: 10px;
            margin-bottom: 10px;
            transition: 0.3s;
        }

        .sidebar a:hover {
            background: rgba(255,255,255,0.15);
            transform: translateX(5px);
        }

        .navbar-glass {
            padding: 15px 25px;
            margin-bottom: 20px;
            color: white;
        }

        .navbar-glass h5 {
            margin: 0;
            font-weight: 600;
        }

        .content-box {
            padding: 25px;
            color: white;
        }

        .table {
            color: white;
        }

        .table th {
            background: rgba(255,255,255,0.15);
            border: none;
        }

        .table td {
            border-color: rgba(255,255,255,0.1);
        }

        .badge-glass {
            background: rgba(0, 255, 170, 0.25);
            color: #00ffb3;
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: 600;
        }

        .btn-glass {
            background: rgba(255,255,255,0.15);
            color: white;
            border: none;
            border-radius: 10px;
            padding: 8px 14px;
            transition: 0.3s;
        }

        .btn-glass:hover {
            background: rgba(255,255,255,0.3);
            transform: translateY(-2px);
        }

        .card-stat {
            padding: 20px;
            border-radius: 16px;
            color: white;
            text-align: center;
        }

        .blue { background: linear-gradient(135deg, #2193b0, #6dd5ed); }
        .green { background: linear-gradient(135deg, #11998e, #38ef7d); }
        .orange { background: linear-gradient(135deg, #f7971e, #ffd200); color:#222; }

    </style>
</head>

<body>

<div class="container-fluid">
    <div class="row">

        <!-- Sidebar -->
        <div class="col-2 sidebar glass">
            <h3>PM SYS</h3>

            <a href="/"><i class="bi bi-speedometer2"></i> Dashboard</a>
            <a href="/projects"><i class="bi bi-folder2-open"></i> Projects</a>
            <a href="/tasks"><i class="bi bi-list-task"></i> Tasks</a>
        </div>

        <!-- Main -->
        <div class="col-10 p-4">

            <!-- Navbar -->
            <div class="glass navbar-glass d-flex justify-content-between align-items-center">
                <h5>Project Management System</h5>
                <div>
                    <i class="bi bi-person-circle fs-4"></i>
                </div>
            </div>

            <!-- Content -->
            <div class="glass content-box">
                @yield('content')
            </div>

        </div>

    </div>
</div>

</body>
</html>