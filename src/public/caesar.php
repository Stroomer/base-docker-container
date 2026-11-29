<?php
include_once __DIR__ . '/constants.php';

function cipher(string $str, int $shift): string
{
    $output = "";
    $length = strlen(ALPHABET);
    $shift  = (($shift % $length) + $length) % $length; // ook negatieve shifts
    $str    = strtolower($str); // plaintext is altijd lowercase

    for ($i = 0; $i < strlen($str); $i++) {
        $char  = $str[$i];
        $index = strpos(ALPHABET, $char);

        if($index === false) $output .= $char;
        else $output .= ALPHABET[($index + $shift) % $length];
    }

    return strtoupper($output); // ciphertext is altijd uppercase
}

function show(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

$message = $_POST['message'] ?? '';
$shift   = (int) ($_POST['shift'] ?? 3);
$result  = cipher($message, $shift);

?>
<style>
    .caesar label { display: block; margin-top: 1rem; font-weight: 600; }
    .caesar textarea, .caesar input[type=number] { width: 100%; padding: .5rem; font: inherit; box-sizing: border-box; }
    .caesar .result { display: block; margin-top: .5rem; padding: 1rem; min-height: 1.5em; background: #f3f3f3; border-radius: 4px; white-space: pre-wrap; word-break: break-word; }
</style>

<section class="caesar">
    <h1>Caesar cipher</h1>

    <form id="caesar-form" method="post">
        <label for="message">Plain text</label>
        <textarea id="message" name="message" rows="4"><?= show($message) ?></textarea>

        <label for="shift">Shift</label>
        <input id="shift" name="shift" type="number" value="<?= $shift ?>">

        <label for="result">Cipher text</label>
        <output class="result" id="result" for="message shift"><?= show($result) ?></output>
    </form>
</section>

<script>
    (() => {
        const form    = document.getElementById('caesar-form');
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
