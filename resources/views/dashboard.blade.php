
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f3f4f6;
            margin: 0;
        }

        .navbar {
            background: #1e40af;
            color: white;
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar h2 {
            margin: 0;
        }

        .logout-btn {
            background: white;
            color: #1e40af;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
        }

        .main {
            max-width: 1000px;
            margin: 50px auto;
            padding: 20px;
        }

        .welcome-card {
            background: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }

        .welcome-card h1 {
            color: #1f2937;
        }

        .welcome-card p {
            color: #6b7280;
            font-size: 17px;
        }
    </style>
</head>

<body>

    <div class="navbar">
        <h2>My Dashboard</h2>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout-btn">Logout</button>
        </form>
    </div>

    <div class="main">
        <div class="welcome-card">
            <h1>Welcome, {{ Auth::user()->name }}!</h1>

            <p>You have successfully logged in to your account.</p>

            <p>Welcome to your dashboard.</p>
        </div>
    </div>

</body>
</html>
