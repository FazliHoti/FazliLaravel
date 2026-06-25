<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Crypto Prices</title>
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
        .market-pill {
            background: #e8f7ef;
            border: 1px solid #b7e4c7;
            border-radius: 999px;
            color: #17633a;
            font-size: 14px;
            font-weight: 700;
            padding: 8px 14px;
        }
        .table-wrap {
            background: #ffffff;
            border: 1px solid #d9e2ec;
            border-radius: 8px;
            box-shadow: 0 18px 45px rgba(15, 23, 42, 0.08);
            overflow-x: auto;
        }
        table {
            border-collapse: collapse;
            min-width: 760px;
            width: 100%;
        }
        th {
            background: #172033;
            color: #ffffff;
            font-size: 13px;
            letter-spacing: 0;
            padding: 14px 16px;
            text-align: left;
            text-transform: uppercase;
        }
        td {
            border-top: 1px solid #e6edf5;
            padding: 14px 16px;
        }
        tbody tr {
            transition: background 0.16s ease, transform 0.16s ease;
        }
        tbody tr:hover {
            background: #f8fbff;
        }
        .symbol {
            background: #eef4ff;
            border: 1px solid #c8d9f5;
            border-radius: 999px;
            color: #24508f;
            display: inline-block;
            font-size: 13px;
            font-weight: 700;
            min-width: 58px;
            padding: 5px 9px;
            text-align: center;
        }
        .price {
            color: #12263f;
            font-variant-numeric: tabular-nums;
            font-weight: 700;
        }
        .rank {
            color: #52627a;
            font-weight: 700;
            text-align: center;
        }
        th:last-child {
            text-align: center;
        }
        .crypto-name {
            background: none;
            border: 0;
            color: #0f766e;
            cursor: pointer;
            font: inherit;
            font-weight: 700;
            padding: 0;
            text-align: left;
        }
        .crypto-name:hover,
        .crypto-name:focus {
            color: #134e4a;
            text-decoration: underline;
        }
        .crypto-name:focus {
            outline: 3px solid #99f6e4;
            outline-offset: 3px;
        }
        .modal {
            align-items: center;
            background: rgba(15, 23, 42, 0.62);
            display: none;
            inset: 0;
            justify-content: center;
            padding: 18px;
            position: fixed;
            z-index: 10;
        }
        .modal.is-open {
            display: flex;
        }
        .modal-content {
            background: #fff;
            border: 1px solid #d9e2ec;
            border-radius: 8px;
            box-shadow: 0 24px 70px rgba(15, 23, 42, 0.26);
            max-height: 90vh;
            max-width: 560px;
            overflow-y: auto;
            padding: 26px;
            position: relative;
            width: calc(100% - 32px);
        }
        .modal-close {
            align-items: center;
            background: #f1f5f9;
            border: 1px solid #d9e2ec;
            border-radius: 999px;
            color: #475569;
            cursor: pointer;
            display: flex;
            font-size: 26px;
            height: 38px;
            justify-content: center;
            line-height: 1;
            position: absolute;
            right: 12px;
            top: 10px;
            width: 38px;
        }
        .modal-close:hover {
            background: #e2e8f0;
            color: #0f172a;
        }
        .modal-content h2 {
            font-size: 26px;
            line-height: 1.2;
            margin: 0 42px 14px 0;
        }
        .crypto-values {
            border-top: 1px solid #e6edf5;
            margin-top: 16px;
            padding-top: 8px;
        }
        .crypto-values div {
            display: flex;
            gap: 16px;
            justify-content: space-between;
            padding: 10px 0;
        }
        .crypto-values div + div {
            border-top: 1px solid #eef2f7;
        }
        .crypto-values strong {
            color: #64748b;
            font-size: 14px;
            font-weight: 700;
        }
        .crypto-values span {
            color: #172033;
            font-variant-numeric: tabular-nums;
            font-weight: 700;
            text-align: right;
        }
        @media (max-width: 700px) {
            .page {
                padding: 22px 12px;
            }
            h1 {
                font-size: 28px;
            }
            th,
            td {
                padding: 12px;
            }
            .modal-content {
                padding: 22px 18px;
                width: 100%;
            }
            .crypto-values div {
                align-items: flex-start;
                flex-direction: column;
                gap: 4px;
            }
            .crypto-values span {
                text-align: left;
                word-break: break-word;
            }
        }
    </style>
</head>
<body>
    <main class="page">
        <header class="page-header">
            <div>
                <h1>Crypto Prices</h1>
                <p class="subtitle">Click a cryptocurrency name to view market details.</p>
            </div>
            <div class="market-pill">Live market data</div>
        </header>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Symbol</th>
                        <th>Price</th>
                        <th>Rank</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($collection as $index => $crypto)
                    <tr>
                        <td>
                            <button class="crypto-name" type="button" data-index="{{ $index }}">
                                {{ $crypto['name'] }}
                            </button>
                        </td>
                        <td><span class="symbol">{{ $crypto['symbol'] }}</span></td>
                        <td class="price">${{ number_format($crypto['quotes']['USD']['price'], 2) }}</td>
                        <td class="rank">{{ $crypto['rank'] }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </main>

    <div class="modal" id="cryptoModal">
        <div class="modal-content">
            <button class="modal-close" type="button" id="closeModal">&times;</button>
            <h2 id="modalName"></h2>
            <div class="crypto-values" id="modalValues"></div>
        </div>
    </div>

    <script>
        const cryptos = @json($collection);
        const modal = document.getElementById('cryptoModal');
        const modalName = document.getElementById('modalName');
        const modalValues = document.getElementById('modalValues');
        const closeModal = document.getElementById('closeModal');

        const formatNumber = (value) => {
            if (value === null || value === undefined) {
                return 'N/A';
            }

            return Number(value).toLocaleString('en-US');
        };

        const formatMoney = (value) => {
            if (value === null || value === undefined) {
                return 'N/A';
            }

            return '$' + Number(value).toLocaleString('en-US');
        };

        const formatPercent = (value) => {
            if (value === null || value === undefined) {
                return 'N/A';
            }

            return Number(value).toFixed(2) + '%';
        };

        const addValue = (label, value) => {
            const row = document.createElement('div');
            const title = document.createElement('strong');
            const content = document.createElement('span');

            title.textContent = label + ':';
            content.textContent = value;

            row.appendChild(title);
            row.appendChild(content);
            modalValues.appendChild(row);
        };

        document.querySelectorAll('.crypto-name').forEach((button) => {
            button.addEventListener('click', () => {
                const crypto = cryptos[button.dataset.index];
                const usd = crypto.quotes.USD;

                modalName.textContent = crypto.name;
                modalValues.innerHTML = '';

                addValue('ID', crypto.id);
                addValue('Symbol', crypto.symbol);
                addValue('Rank', crypto.rank);
                addValue('Price', formatMoney(usd.price));
                addValue('Total supply', formatNumber(crypto.total_supply));
                addValue('Max supply', formatNumber(crypto.max_supply));
                addValue('Market cap', formatMoney(usd.market_cap));
                addValue('Volume 24h', formatMoney(usd.volume_24h));
                addValue('Volume change 24h', formatPercent(usd.volume_24h_change_24h));
                addValue('Market cap change 24h', formatPercent(usd.market_cap_change_24h));
                addValue('Percent change 15m', formatPercent(usd.percent_change_15m));
                addValue('Percent change 1h', formatPercent(usd.percent_change_1h));
                addValue('Percent change 24h', formatPercent(usd.percent_change_24h));
                addValue('Percent change 7d', formatPercent(usd.percent_change_7d));
                addValue('Percent change 30d', formatPercent(usd.percent_change_30d));
                addValue('ATH price', formatMoney(usd.ath_price));
                addValue('ATH date', usd.ath_date);
                addValue('First data at', crypto.first_data_at);
                addValue('Last updated', crypto.last_updated);
                modal.classList.add('is-open');
            });
        });

        closeModal.addEventListener('click', () => {
            modal.classList.remove('is-open');
        });

        modal.addEventListener('click', (event) => {
            if (event.target === modal) {
                modal.classList.remove('is-open');
            }
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                modal.classList.remove('is-open');
            }
        });
    </script>
</body>
</html>
