<?php
include_once __DIR__ . '/constants.php';

function vigenere(string $str, string $key): string
{
    $output = "";
    $str    = strtolower($str); // plaintext altijd lowercase                              
    $key    = strtolower($key); // keyword lowercase, net als ALPHABET
    $run    = true;
    $s      = 0;
    $k      = 0;

    while($run) {
        if($s === strlen($str)) {
            $run = false;
        }else{
            $strChar = $str[$s];                   // huidige char uit plaintext
            $col     = strpos(ALPHABET, $strChar); // kolom in de VIGENERE tabel (a = 0)

            if ($col === false) {
                $output .= $strChar;               // geen letter (spatie, leesteken): overnemen
            } else {
                $keyChar  = $key[$k];                 // haal huidige char op uit keyword
                $row      = strpos(ALPHABET, $keyChar); // rij in de VIGENERE tabel (a = 0)
                $output  .= VIGENERE[$row][$col];     // letter op het kruispunt van rij en kolom
                $k = $k+1 === strlen($key) ? 0 : $k+1; // kies volgende char van keyword
            }
        }
        $s++;
    }
    return strtoupper($output); // ciphertext is altijd uppercase
}

function show(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

$message = $_POST['message'] ?? '';
$keyword = $_POST['keyword'] ?? 'WHITE';
$result  = vigenere($message, $keyword);

?>
<style>
    .vigenere label { display: block; margin-top: 1rem; font-weight: 600; }
    .vigenere textarea, .vigenere input[type=number] { width: 100%; padding: .5rem; font: inherit; box-sizing: border-box; }
    .vigenere .result { display: block; margin-top: .5rem; padding: 1rem; min-height: 1.5em; background: #f3f3f3; border-radius: 4px; white-space: pre-wrap; word-break: break-word; }
</style>

<section class="vigenere">
    <h1>Vigenere cipher</h1>

    <form id="vigenere-form" method="post">
        <label for="message">Plain text</label>
        <textarea id="message" name="message" rows="4"><?= show($message) ?></textarea>

        <label for="keyword">Keyword</label>
        <input id="keyword" name="keyword" type="text" value="<?= show($keyword) ?>">

        <label for="result">Cipher text</label>
        <output class="result" id="result" for="message keyword"><?= show($result) ?></output>
    </form>
</section>

<script>
    (() => {
        const form    = document.getElementById('vigenere-form');
        const message = document.getElementById('message');
        const result  = document.getElementById('result');
        let latest    = 0;

        // Stuur het formulier naar PHP en toon het resultaat uit het antwoord
        async function update() {
            const request  = ++latest;
            const response = await fetch(location.href, { method: 'POST', body: new FormData(form) });
            const html     = await response.text();

            if (request !== latest) return; // er is al een nieuwere aanvraag onderweg

            const page = new DOMParser().parseFromString(html, 'text/html');
            result.textContent = page.getElementById('result').textContent;
        }

        message.addEventListener('input', () => {
            const pos = message.selectionStart;
            message.value = message.value.toLowerCase();
            message.setSelectionRange(pos, pos);
        });

        form.addEventListener('input', update);
        form.addEventListener('submit', (event) => event.preventDefault());
    })();
</script>
