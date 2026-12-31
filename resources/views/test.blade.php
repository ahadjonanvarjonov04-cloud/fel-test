<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Noto'g'ri fe'llar testi</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 1.5rem 1rem;
            background: linear-gradient(160deg, #0f1e4a, #2b4acb) fixed;
            color: #14203f;
            font-family: Inter, system-ui, sans-serif;
        }

        .qobiq {
            width: 100%;
            max-width: 32rem;
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            margin-bottom: 1rem;
            color: #fff;
        }

        header strong {
            font-size: 1.2rem;
        }

        header span {
            color: #c3ceff;
            font-size: .9rem;
        }

        main {
            background: #fff;
            border-radius: 1rem;
            padding: 2rem 1.25rem;
            box-shadow: 0 24px 60px #050b2466;
            text-align: center;
        }

        h1 {
            margin: 1.75rem 0 .25rem;
            font-size: 3.25rem;
            letter-spacing: -.02em;
        }

        .kichik {
            margin: 0 0 1rem;
            color: #66708f;
            font-size: .95rem;
        }

        progress {
            appearance: none;
            display: block;
            width: 100%;
            height: .4rem;
            border: 0;
            border-radius: 1rem;
            overflow: hidden;
            background: #e6e9f5;
        }

        progress::-webkit-progress-bar {
            background: #e6e9f5;
        }

        progress::-webkit-progress-value {
            background: #2b4acb;
        }

        progress::-moz-progress-bar {
            background: #2b4acb;
        }

        .xabar {
            margin-bottom: 1.25rem;
            padding: .8rem 1rem;
            border-radius: .6rem;
            font-weight: 600;
            text-align: left;
            border-left: 4px solid;
        }

        .togri {
            background: #e8f7ed;
            color: #166534;
        }

        .xato {
            background: #fdecec;
            color: #9f1d1d;
        }

        form {
            counter-reset: variant;
        }

        button {
            width: 100%;
            margin-top: .65rem;
            padding: .95rem 1rem;
            font: inherit;
            font-weight: 500;
            color: inherit;
            background: #fff;
            border: 1.5px solid #dfe3f1;
            border-radius: .65rem;
            cursor: pointer;
            text-align: left;
        }

        button[name=javob]::before {
            counter-increment: variant;
            content: counter(variant, upper-alpha);
            display: inline-block;
            width: 1.8rem;
            line-height: 1.8rem;
            margin-right: .8rem;
            border-radius: .4rem;
            background: #eef1fb;
            color: #2b4acb;
            text-align: center;
            font-weight: 700;
        }

        button:hover,
        button:focus-visible {
            border-color: #2b4acb;
            background: #f4f6ff;
        }

        button.asosiy,
        button.asosiy:hover {
            text-align: center;
            background: #2b4acb;
            border-color: #2b4acb;
            color: #fff;
        }

        ul {
            list-style: none;
            padding: 0;
            text-align: left;
        }

        li {
            display: flex;
            justify-content: space-between;
            gap: 1rem;
            padding: .7rem 0;
            border-bottom: 1px solid #edf0f7;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 1rem 0;
            font-size: .85rem;
            text-align: left;
            font-weight: 700;
        }

        th {
            padding: .6rem .35rem;
            background: #2b4acb;
            color: #fff;
        }

        td {
            padding: .5rem .35rem;
        }

        tr:nth-child(odd) td {
            background: #eef1f7;
        }

        .base {
            color: #2f6fde;
        }

        .past {
            color: #1f9d6b;
        }

        .uz {
            color: #b85f00;
        }

        .natija {
            padding: .5rem;
        }

        .natija .qobiq {
            max-width: 56rem;
        }

        .natija header {
            margin-bottom: .4rem;
        }

        .natija main {
            padding: .6rem .75rem;
        }

        .natija .xabar {
            margin: 0 0 .3rem;
            padding: .25rem .6rem;
            font-size: .8rem;
        }

        .natija h1 {
            margin: 0;
            font-size: 1.6rem;
        }

        .natija .kichik {
            margin: 0;
            font-size: .8rem;
        }

        .natija ul {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: .25rem;
            margin: .4rem 0;
        }

        .natija li {
            gap: .35rem;
            padding: .15rem .5rem;
            border: 0;
            border-radius: .4rem;
            background: #fdecec;
            font-size: .75rem;
        }

        .jadvallar {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: .75rem;
        }

        .natija table {
            margin: .3rem 0;
            font-size: .75rem;
            line-height: 1.1;
        }

        .natija th,
        .natija td {
            padding: .18rem .3rem;
        }

        .natija input {
            width: .75rem;
            height: .75rem;
            margin: 0;
            vertical-align: middle;
        }

        .natija button {
            margin-top: .3rem;
            padding: .45rem;
        }

        /* to'liq ekran */
        .natija {
            padding: 1vh 1vw;
        }

        .natija .qobiq {
            max-width: none;
        }

        .natija header {
            margin-bottom: .6vh;
        }

        .natija main {
            min-height: 93vh;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 1vh 1.5vw;
        }

        .natija .xabar {
            font-size: 1.7vh;
            padding: .4vh 1vw;
        }

        .natija h1 {
            font-size: 4vh;
        }

        .natija h1 + .kichik {
            font-size: 1.8vh;
        }

        .natija li {
            font-size: 1.7vh;
        }

        .jadvallar {
            gap: 2vw;
        }

        .natija table {
            font-size: 2vh;
            line-height: 1.2;
        }

        .natija th,
        .natija td {
            padding: .55vh .6vw;
        }

        .natija input {
            width: 1.8vh;
            height: 1.8vh;
        }

        .natija button {
            font-size: 2.2vh;
            padding: 1vh;
        }
    </style>
</head>
<body class="{{ $fel ? '' : 'natija' }}">
    <div class="qobiq">
        <header><strong>Irregular Verbs</strong><span>Noto'g'ri fe'llar testi</span></header>
        <main>
            @if (session('xabar'))
                <div class="xabar {{ str_starts_with(session('xabar'), 'Xato') ? 'xato' : 'togri' }}">{{
                    session('xabar') }}</div>
            @endif

            @if ($fel)
                <p class="kichik">{{ $test['i'] + 1 }}-savol, jami {{ count($test['savollar']) }} ta</p>
                <progress value="{{ $test['i'] }}" max="{{ count($test['savollar']) }}"></progress>
                <h1>{{ $fel }}</h1>
                <p class="kichik">{{ $mano }}</p>

                <form method="POST" action="/javob">
                    @csrf
                    @foreach ($variantlar as $variant)
                        <button type="submit" name="javob" value="{{ $variant }}">{{ $variant }}</button>
                    @endforeach
                </form>
            @else
                <h1>{{ $test['ball'] }} / {{ count($test['savollar']) }}</h1>
                <p class="kichik">to'g'ri javob, {{ count($test['xatolar']) }} ta xato</p>

                @if (count($test['xatolar']))
                    <ul>
                        @foreach ($test['xatolar'] as $xato)
                            <li><strong>{{ explode(': ', $xato)[0] }}</strong><span>{{ explode(': ', $xato)[1]
                                }}</span></li>
                        @endforeach
                    </ul>
                @else
                    <p>Barcha javoblar to'g'ri.</p>
                @endif

                <div class="jadvallar">
                    @foreach (array_chunk($fellar, 15, true) as $qism)
                        <table>
                            <tr><th>#</th><th>base</th><th>past</th><th>o'zbekcha</th><th>✓</th></tr>
                            @foreach ($qism as $base => [$past, $uz])
                                <tr>
                                    <td>{{ $loop->parent->index * 15 + $loop->iteration }}</td>
                                    <td class="base">{{ $base }}</td>
                                    <td class="past">{{ $past }}</td>
                                    <td class="uz">{{ $uz }}</td>
                                    <td><input type="checkbox"></td>
                                </tr>
                            @endforeach
                        </table>
                    @endforeach
                </div>

                <form method="POST" action="/qayta">
                    @csrf
                    <button type="submit" class="asosiy">Qayta boshlash</button>
                </form>
            @endif
        </main>
    </div>
</body>
</html>