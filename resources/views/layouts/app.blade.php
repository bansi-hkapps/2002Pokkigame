<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pokiigame Clone</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: url('{{ asset('images/grid_frame.svg') }}') repeat center center fixed;
            background-size: cover;
            font-family: 'Poppins', sans-serif;
        }
        .main-div {
            max-width: 400px;
            margin: auto;
            background-color: rgba(255,255,255,0.95);
            padding: 20px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        .game-card {
            border-radius: 12px;
            box-shadow: 0 3px 8px rgba(0,0,0,0.08);
            transition: transform 0.2s ease;
        }
        .game-card:hover {
            transform: translateY(-4px);
        }
        .game-card img {
            border-radius: 12px 12px 0 0;
            height: 176px;
            object-fit: cover;
            width: 100%;
        }
        .btn-earn {
            background-color: #007bff;
            color: white;
            font-weight: 500;
            border-radius: 30px;
        }
        .category-btn {
            border-radius: 20px;
            border: 1px solid #007bff;
            color: #007bff;
            background: #fff;
            transition: 0.3s;
        }
        .category-btn:hover, .category-btn.active {
            background: #007bff;
            color: white;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="main-div">
            @yield('content')
        </div>
    </div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    @yield('scripts')
    
</body>
</html>
