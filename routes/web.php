<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// base => [past, o'zbekcha]
$fellar = [
    'be' => ['was / were', "bo'lmoq"],
    'have' => ['had', "ega bo'lmoq"],
    'do' => ['did', 'qilmoq'],
    'go' => ['went', 'bormoq'],
    'get up' => ['got up', 'turmoq'],
    'make' => ['made', 'tayyorlamoq'],
    'take' => ['took', 'olmoq'],
    'see' => ['saw', "ko'rmoq"],
    'come' => ['came', 'kelmoq'],
    'eat' => ['ate', 'yemoq'],
    'drink' => ['drank', 'ichmoq'],
    'buy' => ['bought', 'sotib olmoq'],
    'meet' => ['met', 'uchrashmoq'],
    'lose' => ['lost', "yo'qotmoq"],
    'break' => ['broke', 'sindirmoq'],
    'forget' => ['forgot', 'unutmoq'],
    'speak' => ['spoke', 'gapirmoq'],
    'feel' => ['felt', 'his qilmoq'],
    'run' => ['ran', 'yugurmoq'],
    'leave' => ['left', 'ketmoq'],
    'give' => ['gave', 'bermoq'],
    'sleep' => ['slept', 'uxlamoq'],
    'read' => ['read /red/', "o'qimoq"],
    'write' => ['wrote', 'yozmoq'],
    'say' => ['said /sed/', 'aytmoq'],
    'put' => ['put', "qo'ymoq"],
    'swim' => ['swam', 'suzmoq'],
    'fly' => ['flew', 'uchmoq'],
    'know' => ['knew', 'bilmoq'],
    'think' => ['thought', "o'ylamoq"],
];

Route::get('/', function () use ($fellar) {
    $test = session('test');

    if (!$test) {
        $test = ['savollar' => collect(array_keys($fellar))->shuffle()->take(10)->all(), 'i' => 0, 'ball' => 0, 'xatolar' => []];
        session(['test' => $test]);
    }

    $fel = $test['savollar'][$test['i']] ?? null;
    $mano = null;
    $variantlar = [];

    if ($fel) {
        [$togri, $mano] = $fellar[$fel];
        $variantlar = collect($fellar)->pluck(0)->reject(fn($v) => $v === $togri)
            ->shuffle()->take(3)->push($togri)->shuffle()->all();
    }

    return view('test', compact('test', 'fel', 'mano', 'variantlar', 'fellar'));
});

Route::post('/javob', function (Request $request) use ($fellar) {
    $test = session('test');
    $fel = $test['savollar'][$test['i'] ?? 0] ?? null;

    if (!$fel) {
        return redirect('/');
    }

    $togri = $fellar[$fel][0];

    if ($request->input('javob') === $togri) {
        $test['ball']++;
        $xabar = "To'g'ri!";
    } else {
        $test['xatolar'][] = "$fel: $togri";
        $xabar = "Xato. To'g'ri javob: $togri";
    }

    $test['i']++;
    session(['test' => $test]);

    return redirect('/')->with('xabar', $xabar);
});

Route::post('/qayta', function () {
    session()->forget('test');

    return redirect('/');
});