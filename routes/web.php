<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// fe'l => [ma'nosi, V2, V3]
$fellar = [
    "be" => ["bo'lmoq", "was/were", "been"],
    "beat" => ["urmoq", "beat", "beaten"],
    "become" => ["(biror narsa) bo'lib qolmoq", "became", "become"],
    "begin" => ["boshlamoq", "began", "begun"],
    "bend" => ["egmoq", "bent", "bent"],
    "bet" => ["pul tikmoq", "bet", "bet"],
    "bite" => ["tishlamoq", "bit", "bitten"],
    "bleed" => ["qonamoq", "bled", "bled"],
    "blow" => ["puflamoq", "blew", "blown"],
    "break" => ["sindirmoq", "broke", "broken"],
    "bring" => ["olib kelmoq", "brought", "brought"],
    "build" => ["qurmoq", "built", "built"],
    "burn" => ["yonmoq", "burnt/burned", "burnt/burned"],
    "burst" => ["yorilmoq", "burst", "burst"],
    "buy" => ["sotib olmoq", "bought", "bought"],
    "catch" => ["tutmoq", "caught", "caught"],
    "choose" => ["tanlamoq", "chose", "chosen"],
    "come" => ["kelmoq", "came", "come"],
    "cost" => ["(narxi) turmoq", "cost", "cost"],
    "creep" => ["emaklab yurmoq", "crept", "crept"],
    "cut" => ["kesmoq", "cut", "cut"],
    "deal" => ["shug'ullanmoq", "dealt", "dealt"],
    "dig" => ["qazimoq", "dug", "dug"],
    "do" => ["qilmoq", "did", "done"],
    "draw" => ["chizmoq", "drew", "drawn"],
    "dream" => ["orzu qilmoq", "dreamt/dreamed", "dreamt/dreamed"],
    "drink" => ["ichmoq", "drank", "drunk"],
    "drive" => ["(mashina) haydamoq", "drove", "driven"],
    "eat" => ["yemoq", "ate", "eaten"],
    "fall" => ["yiqilmoq", "fell", "fallen"],
    "feed" => ["ovqatlantirmoq", "fed", "fed"],
    "feel" => ["his qilmoq", "felt", "felt"],
    "fight" => ["kurashmoq", "fought", "fought"],
    "find" => ["topmoq", "found", "found"],
    "fly" => ["uchmoq", "flew", "flown"],
    "forbid" => ["taqiqlamoq", "forbade", "forbidden"],
    "forget" => ["unutmoq", "forgot", "forgotten"],
    "forgive" => ["kechirmoq", "forgave", "forgiven"],
    "freeze" => ["muzlamoq", "froze", "frozen"],
    "get" => ["olmoq", "got", "got/gotten"],
    "give" => ["bermoq", "gave", "given"],
    "go" => ["bormoq", "went", "gone"],
    "grind" => ["maydalamoq", "ground", "ground"],
    "grow" => ["o'smoq", "grew", "grown"],
    "hang" => ["osmoq", "hung", "hung"],
    "have" => ["ega bo'lmoq", "had", "had"],
    "hear" => ["eshitmoq", "heard", "heard"],
    "hide" => ["yashirmoq", "hid", "hidden"],
    "hit" => ["urmoq", "hit", "hit"],
    "hold" => ["ushlab turmoq", "held", "held"],
    "hurt" => ["og'ritmoq", "hurt", "hurt"],
    "keep" => ["saqlamoq", "kept", "kept"],
    "kneel" => ["tiz cho'kmoq", "knelt/kneeled", "knelt/kneeled"],
    "know" => ["bilmoq", "knew", "known"],
    "lay" => ["qo'ymoq", "laid", "laid"],
    "lead" => ["boshqarib bormoq", "led", "led"],
    "lean" => ["suyanmoq", "leant/leaned", "leant/leaned"],
    "leap" => ["sakramoq", "leapt/leaped", "leapt/leaped"],
    "learn" => ["o'rganmoq", "learnt/learned", "learnt/learned"],
    "leave" => ["tark etmoq", "left", "left"],
    "lend" => ["qarz bermoq", "lent", "lent"],
    "let" => ["ruxsat bermoq", "let", "let"],
    "lie" => ["yotmoq", "lay", "lain"],
    "light" => ["yoqmoq", "lit/lighted", "lit/lighted"],
    "lose" => ["yo'qotmoq", "lost", "lost"],
    "make" => ["yasamoq", "made", "made"],
    "mean" => ["anglatmoq", "meant", "meant"],
    "meet" => ["uchrashmoq", "met", "met"],
    "pay" => ["to'lamoq", "paid", "paid"],
    "put" => ["qo'ymoq", "put", "put"],
    "quit" => ["tashlamoq", "quit", "quit"],
    "read" => ["o'qimoq", "read", "read"],
    "ride" => ["(ot, velosiped) minmoq", "rode", "ridden"],
    "ring" => ["jiringlamoq", "rang", "rung"],
    "rise" => ["ko'tarilmoq", "rose", "risen"],
    "run" => ["yugurmoq", "ran", "run"],
    "say" => ["aytmoq", "said", "said"],
    "see" => ["ko'rmoq", "saw", "seen"],
    "seek" => ["izlamoq", "sought", "sought"],
    "sell" => ["sotmoq", "sold", "sold"],
    "send" => ["jo'natmoq", "sent", "sent"],
    "set" => ["o'rnatmoq", "set", "set"],
    "sew" => ["tikmoq", "sewed", "sewn/sewed"],
    "shake" => ["silkitmoq", "shook", "shaken"],
    "shine" => ["porlamoq", "shone", "shone"],
    "shoot" => ["otmoq", "shot", "shot"],
    "show" => ["ko'rsatmoq", "showed", "shown"],
    "shrink" => ["kichraymoq", "shrank", "shrunk"],
    "shut" => ["yopmoq", "shut", "shut"],
    "sing" => ["kuylamoq", "sang", "sung"],
    "sink" => ["cho'kmoq", "sank", "sunk"],
    "sit" => ["o'tirmoq", "sat", "sat"],
    "sleep" => ["uxlamoq", "slept", "slept"],
    "slide" => ["sirpanmoq", "slid", "slid"],
    "smell" => ["hidlamoq", "smelt/smelled", "smelt/smelled"],
    "speak" => ["gapirmoq", "spoke", "spoken"],
    "spell" => ["harflab yozmoq", "spelt/spelled", "spelt/spelled"],
    "spend" => ["sarflamoq", "spent", "spent"],
    "spill" => ["to'kmoq", "spilt/spilled", "spilt/spilled"],
    "spit" => ["tupurmoq", "spat/spit", "spat/spit"],
    "split" => ["bo'lmoq (ajratmoq)", "split", "split"],
    "spoil" => ["buzmoq", "spoilt/spoiled", "spoilt/spoiled"],
    "spread" => ["yoymoq", "spread", "spread"],
    "spring" => ["otilib chiqmoq", "sprang", "sprung"],
    "stand" => ["turmoq", "stood", "stood"],
    "steal" => ["o'g'irlamoq", "stole", "stolen"],
    "stick" => ["yopishtirmoq", "stuck", "stuck"],
    "sting" => ["chaqmoq", "stung", "stung"],
    "stink" => ["sasimoq", "stank", "stunk"],
    "strike" => ["zarba bermoq", "struck", "struck"],
    "swear" => ["qasam ichmoq", "swore", "sworn"],
    "sweep" => ["supurmoq", "swept", "swept"],
    "swell" => ["shishmoq", "swelled", "swollen/swelled"],
    "swim" => ["suzmoq", "swam", "swum"],
    "swing" => ["tebranmoq", "swung", "swung"],
    "take" => ["olmoq", "took", "taken"],
    "teach" => ["o'qitmoq", "taught", "taught"],
    "tear" => ["yirtmoq", "tore", "torn"],
    "tell" => ["aytib bermoq", "told", "told"],
    "think" => ["o'ylamoq", "thought", "thought"],
    "throw" => ["uloqtirmoq", "threw", "thrown"],
    "understand" => ["tushunmoq", "understood", "understood"],
    "wake" => ["uyg'onmoq", "woke", "woken"],
    "wear" => ["kiymoq", "wore", "worn"],
    "weave" => ["to'qimoq", "wove", "woven"],
    "weep" => ["yig'lamoq", "wept", "wept"],
    "win" => ["yutmoq", "won", "won"],
    "wind" => ["o'ramoq", "wound", "wound"],
    "write" => ["yozmoq", "wrote", "written"],
    "arise" => ["paydo bo'lmoq", "arose", "arisen"],
    "awake" => ["uyg'onmoq", "awoke", "awoken"],
    "bear" => ["chidamoq (tug'moq)", "bore", "borne/born"],
    "befall" => ["boshiga tushmoq", "befell", "befallen"],
    "behold" => ["ko'rmoq (kitobiy)", "beheld", "beheld"],
    "beset" => ["qamrab olmoq", "beset", "beset"],
    "bid" => ["narx taklif qilmoq", "bid", "bid"],
    "bind" => ["bog'lamoq", "bound", "bound"],
    "breed" => ["ko'paytirmoq", "bred", "bred"],
    "broadcast" => ["efirga uzatmoq", "broadcast", "broadcast"],
    "cast" => ["otmoq", "cast", "cast"],
    "cling" => ["yopishib olmoq", "clung", "clung"],
    "dive" => ["sho'ng'imoq", "dived/dove", "dived"],
    "dwell" => ["yashamoq", "dwelt/dwelled", "dwelt/dwelled"],
    "fit" => ["mos kelmoq", "fit/fitted", "fit/fitted"],
    "flee" => ["qochmoq", "fled", "fled"],
    "fling" => ["irg'itmoq", "flung", "flung"],
    "forecast" => ["bashorat qilmoq", "forecast", "forecast"],
    "foresee" => ["oldindan ko'rmoq", "foresaw", "foreseen"],
    "foretell" => ["oldindan aytmoq", "foretold", "foretold"],
    "forsake" => ["tashlab ketmoq", "forsook", "forsaken"],
    "input" => ["ma'lumot kiritmoq", "input/inputted", "input/inputted"],
    "knit" => ["to'qimoq", "knit/knitted", "knit/knitted"],
    "mislead" => ["adashtirmoq", "misled", "misled"],
    "mistake" => ["adashmoq", "mistook", "mistaken"],
    "misunderstand" => ["noto'g'ri tushunmoq", "misunderstood", "misunderstood"],
    "mow" => ["o't o'rmoq", "mowed", "mown/mowed"],
    "offset" => ["qoplamoq", "offset", "offset"],
    "overcome" => ["yengib o'tmoq", "overcame", "overcome"],
    "overdo" => ["oshirib yubormoq", "overdid", "overdone"],
    "overhear" => ["eshitib qolmoq", "overheard", "overheard"],
    "overtake" => ["quvib o'tmoq", "overtook", "overtaken"],
    "overthrow" => ["ag'darmoq", "overthrew", "overthrown"],
    "plead" => ["yolvormoq", "pleaded/pled", "pleaded/pled"],
    "prove" => ["isbotlamoq", "proved", "proven/proved"],
    "rebuild" => ["qayta qurmoq", "rebuilt", "rebuilt"],
    "redo" => ["qayta qilmoq", "redid", "redone"],
    "repay" => ["qarzni qaytarmoq", "repaid", "repaid"],
    "rewrite" => ["qayta yozmoq", "rewrote", "rewritten"],
    "rid" => ["qutqarmoq", "rid", "rid"],
    "saw" => ["arralamoq", "sawed", "sawn/sawed"],
    "shave" => ["soqol olmoq", "shaved", "shaved/shaven"],
    "shear" => ["jun qirqmoq", "sheared", "shorn/sheared"],
    "shed" => ["to'kmoq", "shed", "shed"],
    "sling" => ["uloqtirmoq", "slung", "slung"],
    "slink" => ["sekin qochib ketmoq", "slunk", "slunk"],
    "slit" => ["tilmoq", "slit", "slit"],
    "sow" => ["urug' sepmoq", "sowed", "sown/sowed"],
    "speed" => ["tez yurmoq", "sped/speeded", "sped/speeded"],
    "stride" => ["katta qadam tashlamoq", "strode", "stridden"],
    "string" => ["ipga tizmoq", "strung", "strung"],
    "strive" => ["intilmoq", "strove/strived", "striven/strived"],
    "thrive" => ["gullab-yashnamoq", "thrived/throve", "thrived/thriven"],
    "thrust" => ["itarib tiqmoq", "thrust", "thrust"],
    "tread" => ["bosib yurmoq", "trod", "trodden/trod"],
    "undergo" => ["boshdan kechirmoq", "underwent", "undergone"],
    "undertake" => ["zimmaga olmoq", "undertook", "undertaken"],
    "undo" => ["bekor qilmoq", "undid", "undone"],
    "upset" => ["xafa qilmoq", "upset", "upset"],
    "uphold" => ["qo'llab-quvvatlamoq", "upheld", "upheld"],
    "wed" => ["uylanmoq", "wed/wedded", "wed/wedded"],
    "wet" => ["ho'llamoq", "wet/wetted", "wet/wetted"],
    "withdraw" => ["qaytarib olmoq", "withdrew", "withdrawn"],
    "withhold" => ["ushlab qolmoq", "withheld", "withheld"],
    "withstand" => ["bardosh bermoq", "withstood", "withstood"],
    "wring" => ["siqmoq", "wrung", "wrung"],
];

// Test variantlari: 1 ta to'g'ri va 3 tagacha xato
function variantlar(string $fel, string $v2, string $v3): array
{
    $a = explode('/', $v2)[0];
    $b = explode('/', $v3)[0];
    $ed = rtrim($fel, 'e') . 'ed';
    $togriShakllar = [...explode('/', $v2), ...explode('/', $v3)];

    $xato = ["$ed, $ed", "$a, {$a}en", "{$a}ed, {$b}ed", "$b, $a", "{$fel}s, {$fel}s", "{$fel}ing, {$fel}ing"];
    $xato = array_filter($xato, function ($x) use ($a, $b, $togriShakllar) {
        [$birinchi] = explode(', ', $x);
        return $x !== "$a, $b" && ($birinchi === $a || $birinchi === $b || !in_array($birinchi, $togriShakllar));
    });

    $natija = ["$v2, $v3", ...array_slice(array_unique($xato), 0, 3)];
    shuffle($natija);

    return $natija;
}

// Savol yoki natijani ko'rsatish
Route::get('/', function () use ($fellar) {
    if (!session()->has('test')) {
        $savollar = array_keys($fellar);
        shuffle($savollar);

        session([
            'test' => [
                'savollar' => array_slice($savollar, 0, 10),
                'i' => 0,
                'ball' => 0,
                'xatolar' => [],
            ]
        ]);
    }

    $test = session('test');
    $fel = $test['savollar'][$test['i']] ?? null; // savol qolmasa null

    return view('test', [
        'test' => $test,
        'fel' => $fel,
        'mano' => $fel ? $fellar[$fel][0] : null,
        'variantlar' => $fel ? variantlar($fel, $fellar[$fel][1], $fellar[$fel][2]) : [],
    ]);
});

// Javobni tekshirish
Route::post('/javob', function (Request $request) use ($fellar) {
    $data = $request->validate(['javob' => 'required|string']);

    $test = session('test');
    $fel = $test['savollar'][$test['i'] ?? 0] ?? null;

    if (!$fel) {
        return redirect('/');
    }

    [, $v2, $v3] = $fellar[$fel];

    if ($data['javob'] === "$v2, $v3") {
        $test['ball']++;
        $xabar = "To'g'ri!";
    } else {
        $test['xatolar'][] = "$fel: $v2, $v3";
        $xabar = "Xato. To'g'risi: $fel, $v2, $v3";
    }

    $test['i']++;
    session(['test' => $test]);

    return redirect('/')->with('xabar', $xabar);
});

// Qaytadan boshlash
Route::post('/qayta', function () {
    session()->forget('test');

    return redirect('/');
});
