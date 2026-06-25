<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Products</title>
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
            background: #fff7ed;
            border: 1px solid #fed7aa;
            border-radius: 999px;
            color: #9a3412;
            font-size: 14px;
            font-weight: 700;
            padding: 8px 14px;
        }
        .grid {
            display: grid;
            gap: 18px;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        }
        .product-card {
            background: #ffffff;
            border: 1px solid #d9e2ec;
            border-radius: 8px;
            box-shadow: 0 12px 30px rgba(15, 23, 42, 0.07);
            display: flex;
            flex-direction: column;
            min-height: 100%;
            overflow: hidden;
        }
        .image-wrap {
            align-items: center;
            background: #ffffff;
            border-bottom: 1px solid #eef2f7;
            display: flex;
            height: 210px;
            justify-content: center;
            padding: 18px;
        }
        .image-wrap img {
            max-height: 100%;
            max-width: 100%;
            object-fit: contain;
        }
        .content {
            display: flex;
            flex: 1;
            flex-direction: column;
            gap: 12px;
            padding: 18px;
        }
        h2 {
            font-size: 17px;
            line-height: 1.35;
            margin: 0;
        }
        .category {
            align-self: flex-start;
            background: #eef4ff;
            border: 1px solid #c8d9f5;
            border-radius: 999px;
            color: #24508f;
            font-size: 12px;
            font-weight: 700;
            padding: 5px 9px;
            text-transform: capitalize;
        }
        .description {
            color: #64748b;
            display: -webkit-box;
            font-size: 14px;
            line-height: 1.5;
            margin: 0;
            overflow: hidden;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 3;
        }
        .bottom {
            align-items: center;
            display: flex;
            justify-content: space-between;
            margin-top: auto;
        }
        .price {
            color: #0f766e;
            font-size: 22px;
            font-weight: 800;
        }
        .rating {
            color: #52627a;
            font-size: 14px;
            font-weight: 700;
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
                <h1>Products</h1>
                <p class="subtitle">Product cards loaded from Fake Store API.</p>
            </div>
            <div class="count-pill">{{ count($collection) }} products</div>
        </header>

        <section class="grid">
            @foreach($collection as $product)
                <article class="product-card">
                    <div class="image-wrap">
                        <img src="{{ $product['image'] }}" alt="{{ $product['title'] }}">
                    </div>

                    <div class="content">
                        <span class="category">{{ $product['category'] }}</span>
                        <h2>{{ $product['title'] }}</h2>
                        <p class="description">{{ $product['description'] }}</p>

                        <div class="bottom">
                            <span class="price">${{ number_format($product['price'], 2) }}</span>
                            <span class="rating">{{ $product['rating']['rate'] }} / 5</span>
                        </div>
                    </div>
                </article>
            @endforeach
        </section>
    </main>
</body>
</html>
