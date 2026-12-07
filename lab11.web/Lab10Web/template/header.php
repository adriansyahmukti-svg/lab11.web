<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Praktikum 11 - Autentikasi & Manajemen Sesi PHP</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            background: #f1f5f9;
            color: #0f172a;
        }
        .app-shell {
            max-width: 960px;
            margin: 32px auto;
            padding: 0 16px;
        }
        .topbar {
            background: #0f172a;
            color: #ffffff;
            padding: 16px 24px;
            border-radius: 12px 12px 0 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .topbar h1 {
            margin: 0;
            font-size: 1.15rem;
            font-weight: 600;
        }
        .user-pill {
            background: rgba(255, 255, 255, 0.14);
            padding: 5px 12px;
            border-radius: 999px;
            font-size: 0.85rem;
        }
        nav {
            background: #ffffff;
            padding: 12px 24px;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        nav a {
            text-decoration: none;
            color: #334155;
            font-weight: 600;
            font-size: 0.92rem;
            padding: 7px 14px;
            border-radius: 8px;
            transition: all 0.15s ease;
        }
        nav a:hover {
            background: #e0f2fe;
            color: #0369a1;
        }
        .content-box {
            background: #ffffff;
            padding: 28px 24px;
            border-radius: 0 0 12px 12px;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.06);
        }
        h2 {
            margin-top: 0;
            font-size: 1.35rem;
            color: #0f172a;
        }
        form {
            max-width: 420px;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        label {
            font-size: 0.9rem;
            font-weight: 600;
            color: #334155;
        }
        input[type="text"],
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 0.95rem;
        }
        input:focus {
            outline: none;
            border-color: #0284c7;
            box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15);
        }
        button,
        input[type="submit"] {
            margin-top: 6px;
            padding: 10px 16px;
            background: #0284c7;
            color: #ffffff;
            border: none;
            border-radius: 8px;
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
        }
        button:hover,
        input[type="submit"]:hover {
            background: #0369a1;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
        }
        th, td {
            padding: 10px 12px;
            border: 1px solid #e2e8f0;
            text-align: left;
        }
        th {
            background: #f8fafc;
            font-weight: 600;
        }
        a {
            color: #0284c7;
        }
    </style>
</head>
<body>
<div class="app-shell">
    <div class="topbar">
        <h1>Lab10Web — Autentikasi & Sesi PHP</h1>
        <span class="user-pill"><?= Auth::check() ? htmlspecialchars(Auth::user()["nama"], ENT_QUOTES, "UTF-8") : "Belum Login" ?></span>
    </div>
    <?php include __DIR__ . "/sidebar.php"; ?>
    <div class="content-box">