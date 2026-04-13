<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $title ?? 'Admin Panel' }}</title>
        <style>
            body {
                margin: 0;
                font-family: Arial, sans-serif;
                background: #f4f4f4;
                color: #222;
            }

            main {
                max-width: 1000px;
                margin: 32px auto;
                padding: 0 16px;
            }

            .panel {
                background: #fff;
                border: 1px solid #d7d7d7;
                padding: 20px;
            }

            h1 {
                margin: 0 0 12px;
                font-size: 28px;
            }

            p {
                margin: 0 0 12px;
            }

            .notice {
                margin-bottom: 16px;
                padding: 12px;
                border: 1px solid #b7d6b7;
                background: #edf8ed;
            }

            .errors {
                margin-bottom: 16px;
                padding: 12px;
                border: 1px solid #d8a6a6;
                background: #fff0f0;
            }

            label {
                display: block;
                margin-bottom: 6px;
                font-weight: bold;
            }

            input {
                width: 100%;
                max-width: 320px;
                margin-bottom: 12px;
                padding: 8px;
                border: 1px solid #bfbfbf;
                box-sizing: border-box;
            }

            button {
                padding: 8px 12px;
                border: 1px solid #888;
                background: #efefef;
                cursor: pointer;
            }

            table {
                width: 100%;
                border-collapse: collapse;
                margin-top: 16px;
                background: #fff;
            }

            th,
            td {
                padding: 10px;
                border: 1px solid #d7d7d7;
                text-align: left;
                vertical-align: top;
            }

            .toolbar {
                display: flex;
                justify-content: space-between;
                gap: 12px;
                align-items: center;
                margin-bottom: 16px;
            }

            .toolbar form {
                margin: 0;
            }

            .muted {
                color: #666;
            }

            @media (max-width: 720px) {
                .toolbar {
                    display: block;
                }

                table,
                thead,
                tbody,
                th,
                td,
                tr {
                    display: block;
                }

                thead {
                    display: none;
                }

                tr {
                    margin-bottom: 12px;
                    border: 1px solid #d7d7d7;
                }

                td {
                    border: none;
                    border-bottom: 1px solid #ededed;
                }
            }
        </style>
    </head>
    <body>
        <main>
            @if (session('status'))
                <div class="notice">{{ session('status') }}</div>
            @endif

            @if ($errors->any())
                <div class="errors">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            @yield('content')
        </main>
    </body>
</html>
