<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Users</title>
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            background: #f4f7fb;
            color: #172033;
            font-family: Arial, Helvetica, sans-serif;
            margin: 0;
        }
        .page {
            margin: 0 auto;
            max-width: 1180px;
            padding: 32px 20px;
        }
        .nav {
            display: flex;
            gap: 10px;
            margin-bottom: 24px;
        }
        .nav a {
            background: #ffffff;
            border: 1px solid #d9e2ec;
            border-radius: 999px;
            color: #24508f;
            font-size: 14px;
            font-weight: 700;
            padding: 9px 14px;
            text-decoration: none;
        }
        .nav a:hover {
            background: #eef4ff;
        }
        .page-header {
            align-items: end;
            display: flex;
            flex-wrap: wrap;
            gap: 12px 24px;
            justify-content: space-between;
            margin-bottom: 22px;
        }
        h1 {
            font-size: 34px;
            letter-spacing: 0;
            line-height: 1.1;
            margin: 0;
        }
        .subtitle {
            color: #64748b;
            margin: 8px 0 0;
        }
        .count-pill {
            background: #e8f7ef;
            border: 1px solid #b7e4c7;
            border-radius: 999px;
            color: #17633a;
            font-size: 14px;
            font-weight: 700;
            padding: 8px 14px;
        }
        .grid {
            display: grid;
            gap: 16px;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
        }
        .user-card {
            background: #ffffff;
            border: 1px solid #d9e2ec;
            border-radius: 8px;
            box-shadow: 0 12px 30px rgba(15, 23, 42, 0.07);
            padding: 20px;
        }
        .user-top {
            align-items: center;
            display: flex;
            gap: 12px;
            margin-bottom: 16px;
        }
        .avatar {
            align-items: center;
            background: #0f766e;
            border-radius: 999px;
            color: #ffffff;
            display: flex;
            flex: 0 0 auto;
            font-size: 18px;
            font-weight: 700;
            height: 46px;
            justify-content: center;
            width: 46px;
        }
        h2 {
            font-size: 20px;
            line-height: 1.2;
            margin: 0;
        }
        .username {
            color: #64748b;
            margin: 4px 0 0;
        }
        .details {
            display: grid;
            gap: 10px;
        }
        .details div {
            border-top: 1px solid #eef2f7;
            padding-top: 10px;
        }
        .details strong {
            color: #64748b;
            display: block;
            font-size: 13px;
            margin-bottom: 3px;
        }
        .details span,
        .details a {
            color: #172033;
            font-weight: 700;
            text-decoration: none;
            word-break: break-word;
        }
        .details a:hover {
            color: #0f766e;
            text-decoration: underline;
        }
        @media (max-width: 700px) {
            .page {
                padding: 22px 12px;
            }
            h1 {
                font-size: 28px;
            }
        }
    </style>
</head>
<body>
    <main class="page">
        <nav class="nav">
            <a href="{{ route('crypto') }}">Crypto</a>
            <a href="{{ route('users') }}">Users</a>
            <a href="{{ route('products') }}">Products</a>
        </nav>

        <header class="page-header">
            <div>
                <h1>Users</h1>
                <p class="subtitle">User profiles loaded from JSONPlaceholder.</p>
            </div>
            <div class="count-pill">{{ count($collection) }} users</div>
        </header>

        <section class="grid">
            @foreach($collection as $user)
                <article class="user-card">
                    <div class="user-top">
                        <div class="avatar">{{ strtoupper(substr($user['name'], 0, 1)) }}</div>
                        <div>
                            <h2>{{ $user['name'] }}</h2>
                            <p class="username">@ {{ $user['username'] }}</p>
                        </div>
                    </div>

                    <div class="details">
                        <div>
                            <strong>Email</strong>
                            <a href="mailto:{{ $user['email'] }}">{{ $user['email'] }}</a>
                        </div>
                        <div>
                            <strong>Phone</strong>
                            <span>{{ $user['phone'] }}</span>
                        </div>
                        <div>
                            <strong>Website</strong>
                            <a href="https://{{ $user['website'] }}" target="_blank">{{ $user['website'] }}</a>
                        </div>
                        <div>
                            <strong>Company</strong>
                            <span>{{ $user['company']['name'] }}</span>
                        </div>
                        <div>
                            <strong>Address</strong>
                            <span>{{ $user['address']['street'] }}, {{ $user['address']['city'] }}</span>
                        </div>
                    </div>
                </article>
            @endforeach
        </section>
    </main>
</body>
</html>
