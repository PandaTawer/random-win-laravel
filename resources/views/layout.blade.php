<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }}</title>
    <style>
        :root {
            color-scheme: light;
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            color: #172033;
            background: #f5f7fb;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
        }

        main {
            width: min(920px, calc(100% - 32px));
            margin: 0 auto;
            padding: 48px 0;
        }

        .panel {
            background: #ffffff;
            border: 1px solid #d9e0ea;
            border-radius: 8px;
            padding: 28px;
            box-shadow: 0 12px 28px rgba(23, 32, 51, 0.08);
        }

        h1 {
            margin: 0 0 8px;
            font-size: 32px;
            line-height: 1.15;
        }

        p {
            line-height: 1.6;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 700;
        }

        input {
            width: 100%;
            border: 1px solid #b8c3d5;
            border-radius: 6px;
            padding: 12px 14px;
            font: inherit;
        }

        button, .button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 44px;
            border: 0;
            border-radius: 6px;
            padding: 0 16px;
            background: #165df5;
            color: #ffffff;
            font: inherit;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
        }

        button.secondary {
            background: #e8edf5;
            color: #172033;
        }

        button.danger {
            background: #bf1d34;
        }

        .field {
            margin-top: 18px;
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 24px;
        }

        .notice {
            border-radius: 6px;
            margin-bottom: 18px;
            padding: 12px 14px;
            background: #e8f7ee;
            color: #165a31;
        }

        .errors {
            border-radius: 6px;
            margin-bottom: 18px;
            padding: 12px 14px;
            background: #fff0f2;
            color: #8f1224;
        }

        .meta {
            display: grid;
            gap: 12px;
            margin: 24px 0;
            padding: 18px;
            border-radius: 8px;
            background: #f6f8fc;
        }

        .meta code {
            overflow-wrap: anywhere;
        }

        .result, .history {
            margin-top: 24px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #d9e0ea;
            text-align: left;
        }

        @media (max-width: 640px) {
            main {
                padding: 24px 0;
            }

            .panel {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
<main>
    @yield('content')
</main>
</body>
</html>
