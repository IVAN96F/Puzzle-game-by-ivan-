<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Puzzle App</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;500;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Outfit', sans-serif;
            background: #f4f6f9;
            margin: 0;
            display: flex;
            height: 100vh;
        }

        .sidebar {
            width: 250px;
            background: #2c3e50;
            color: white;
            display: flex;
            flex-direction: column;
        }

        .sidebar h2 {
            text-align: center;
            padding: 20px;
            margin: 0;
            background: #1a252f;
        }

        .nav-item {
            padding: 15px 20px;
            cursor: pointer;
            transition: 0.3s;
            border-left: 4px solid transparent;
        }

        .nav-item:hover,
        .nav-item.active {
            background: #34495e;
            border-left-color: #00b894;
        }

        .main {
            flex: 1;
            padding: 30px;
            overflow-y: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .card-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }

        .card h3 {
            margin: 0;
            font-size: 0.9rem;
            color: #7f8c8d;
        }

        .card .value {
            font-size: 2rem;
            font-weight: 700;
            color: #2c3e50;
        }

        .section-title {
            margin-bottom: 15px;
            font-weight: 700;
            color: #2d3436;
            margin-top: 20px;
        }

        /* Tables */
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }

        th,
        td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        th {
            background: #f8f9fa;
            font-weight: 600;
            color: #2c3e50;
        }

        tr:last-child td {
            border-bottom: none;
        }

        /* Images */
        .img-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
        }

        .img-card {
            width: 120px;
            height: 120px;
            position: relative;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .img-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .del-btn {
            position: absolute;
            top: 5px;
            right: 5px;
            background: red;
            color: white;
            border: none;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
        }

        .btn {
            padding: 10px 20px;
            background: #00b894;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
        }

        .btn-danger {
            background: #ff7675;
            font-size: 0.8rem;
            padding: 5px 10px;
        }
    </style>
</head>

<body>

    <div class="sidebar">
        <h2>Puzzle Admin</h2>
        <div class="nav-item active" onclick="show('dashboard')">Dashboard</div>
        <div class="nav-item" onclick="show('users')">Users</div>
        <div class="nav-item" onclick="show('images')">Images</div>
        <a href="/" class="nav-item"
            style="margin-top:auto; background:#c0392b; text-decoration:none; color:white;">Exit to Game</a>
    </div>

    <div class="main">
        <div class="header">
            <h1>Dashboard Output</h1>
            <div style="display:flex; gap:10px; align-items:center;">
                <a href="/" class="btn btn-danger" style="text-decoration:none;">&larr; BACK TO GAME</a>
                <div style="font-weight:bold; color:green;">System Stable</div>
            </div>
        </div>

        @if(session('success'))
            <div style="background:#d4edda; color:#155724; padding:15px; border-radius:8px; margin-bottom:20px;">
                {{ session('success') }}
            </div>
        @endif

        <!-- STATS -->
        <div id="view-dashboard">
            <div class="card-grid">
                .card>h3{Total Games} + .value{{{ $totalGames }}}
                <div class="card">
                    <h3>Total Games Played</h3>
                    <div class="value">{{ $totalGames }}</div>
                </div>
                <div class="card">
                    <h3>Active Users</h3>
                    <div class="value">{{ $totalUsers }}</div>
                </div>
                <div class="card">
                    <h3>Images Available</h3>
                    <div class="value">{{ count($images) }}</div>
                </div>
            </div>

            <h2 class="section-title">Recent Activity</h2>
            <p style="opacity:0.6;">(Connect to Logs later)</p>
        </div>

        <!-- USERS -->
        <div id="view-users" style="display:none;">
            <h2 class="section-title">User Management</h2>
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Games Won</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $u)
                        <tr>
                            <td>{{ $u->name }}</td>
                            <td>{{ $u->games }}</td>
                            <td><a href="/admin/delete-user/{{ $u->name }}" class="btn btn-danger"
                                    onclick="return confirm('Delete this user?')">Delete</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- IMAGES -->
        <div id="view-images" style="display:none;">
            <h2 class="section-title">Image Management</h2>

            <form action="/admin/upload" method="POST" enctype="multipart/form-data"
                style="margin-bottom:20px; background:white; padding:20px; border-radius:12px;">
                @csrf
                <label>Upload New Image:</label><br>
                <input type="file" name="image" required style="margin:10px 0;">
                <button type="submit" class="btn">Upload</button>
            </form>

            <div class="img-grid">
                @foreach($images as $img)
                    <div class="img-card">
                        <img src="{{ $img }}">
                        <a href="/admin/delete-image?url={{ urlencode($img) }}" class="del-btn"
                            onclick="return confirm('Delete?')">x</a>
                    </div>
                @endforeach
            </div>
        </div>

    </div>

    <script>
        function show(id) {
            document.querySelectorAll('.main > div[id^="view-"]').forEach(d => d.style.display = 'none');
            document.getElementById('view-' + id).style.display = 'block';

            document.querySelectorAll('.nav-item').forEach(d => d.classList.remove('active'));
            event.target.classList.add('active');
        }
    </script>

</body>

</html>