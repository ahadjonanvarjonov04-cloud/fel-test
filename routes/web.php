<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// fe'l => [ma'nosi, V2]
$fellar = [
    "be" => ["bo'lmoq", "was/were"],
    "have" => ["ega bo'lmoq", "had"],
    "do" => ["qilmoq", "did"],
    "go" => ["bormoq", "went"],
    "get up" => ["turmoq", "got up"],
    "make" => ["tayyorlamoq", "made"],
    "take" => ["olmoq", "took"],
    "see" => ["ko'rmoq", "saw"],
    "come" => ["kelmoq", "came"],
    "eat" => ["yemoq", "ate"],
    "drink" => ["ichmoq", "drank"],
    "buy" => ["sotib olmoq", "bought"],
    "meet" => ["uchrashmoq", "met"],
    "lose" => ["yo'qotmoq", "lost"],
    "break" => ["sindirmoq", "broke"],
    "forget" => ["unutmoq", "forgot"],
    "speak" => ["gapirmoq", "spoke"],
    "feel" => ["his qilmoq", "felt"],
    "run" => ["yugurmoq", "ran"],
    "leave" => ["ketmoq", "left"],
    "give" => ["bermoq", "gave"],
    "sleep" => ["uxlamoq", "slept"],
    "read" => ["o'qimoq", "read"],
    "write" => ["yozmoq", "wrote"],
    "say" => ["aytmoq", "said"],
    "put" => ["qo'ymoq", "put"],
    "swim" => ["suzmoq", "swam"],
    "fly" => ["uchmoq", "flew"],
    "know" => ["bilmoq", "knew"],
    "think" => ["o'ylamoq", "thought"],
];

// Test variantlari: 1 ta to'g'ri va 3 ta xato
function variantlar(string $fel, string $v2): array
{
    // "get up" kabi fe'llarda faqat birinchi so'z o'zgaradi
    [$asos, $qoshimcha] = array_pad(explode(' ', $fel, 2), 2, '');
    $q = $qoshimcha ? " $qoshimcha" : '';
    $ed = rtrim($asos, 'e') . 'ed';

    $xato = [$ed . $q, explode(' ', explode('/', $v2)[0])[0] . 'ed' . $q, $asos . 's' . $q, $asos . 'en' . $q, $asos . 'ing' . $q];
    $xato = array_diff(array_unique($xato), [$v2]);

    $natija = [$v2, ...array_slice($xato, 0, 3)];
    shuffle($natija);

    return $natija;
}

// Savol yoki natijani ko'rsatish
Route::get('/', function () use ($fellar) {
    if (!session()->has('uyishi')) {
        $savollar = array_keys($fellar);
        shuffle($savollar);

        session([
            'uyishi' => [
                'savollar' => array_slice($savollar, 0, 10),
                'i' => 0,
                'ball' => 0,
                'xatolar' => [],
            ]
        ]);
    }

    $test = session('uyishi');
    $fel = $test['savollar'][$test['i']] ?? null; // savol qolmasa null

    return view('test', [
        'test' => $test,
        'fel' => $fel,
        'mano' => $fel ? $fellar[$fel][0] : null,
        'variantlar' => $fel ? variantlar($fel, $fellar[$fel][1]) : [],
    ]);
});

// Javobni tekshirish
Route::post('/javob', function (Request $request) use ($fellar) {
    $data = $request->validate(['javob' => 'required|string']);

    $test = session('uyishi');
    $fel = $test['savollar'][$test['i'] ?? 0] ?? null;

    if (!$fel) {
        return redirect('/');
    }

    [, $v2] = $fellar[$fel];

    if ($data['javob'] === $v2) {
        $test['ball']++;
        $xabar = "To'g'ri!";
    } else {
        $test['xatolar'][] = "$fel: $v2";
        $xabar = "Xato. To'g'risi: $fel, $v2";
    }

    $test['i']++;
    session(['uyishi' => $test]);

    return redirect('/')->with('xabar', $xabar);
});

// Qaytadan boshlash
Route::post('/qayta', function () {
    session()->forget('uyishi');

    return redirect('/');
});
