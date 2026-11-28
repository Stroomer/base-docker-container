<?php
    include 'constants.php';
    include 'caesar-cipher.php';
?>
<!doctype html>
<html lang="nl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Caesar cipher</title>
    <style>
        body { font-family: system-ui, sans-serif; max-width: 40rem; margin: 2rem auto; padding: 0 1rem; }
        label { display: block; margin-top: 1rem; font-weight: 600; }
        textarea, input[type=number] { width: 100%; padding: .5rem; font: inherit; box-sizing: border-box; }
        .modes { margin-top: 1rem; }
        button { margin-top: 1rem; padding: .5rem 1rem; font: inherit; }
        .result { margin-top: 1.5rem; padding: 1rem; background: #f3f3f3; border-radius: 4px; white-space: pre-wrap; word-break: break-word; }
    </style>
</head>
<body>
    <h1>Caesar cipher</h1>

    <form method="post">
        <label for="message">Boodschap</label>
        <textarea id="message" name="message" rows="4" required><?= e($message) ?></textarea>

        <label for="shift">Shift</label>
        <input id="shift" name="shift" type="number" value="<?= $shift ?>" required>

        <div class="modes">
            <label style="display:inline; font-weight:normal">
                <input type="radio" name="mode" value="cipher" <?= $mode !== 'decipher' ? 'checked' : '' ?>> Versleutelen
            </label>
            <label style="display:inline; font-weight:normal; margin-left:1rem">
                <input type="radio" name="mode" value="decipher" <?= $mode === 'decipher' ? 'checked' : '' ?>> Ontsleutelen
            </label>
        </div>

        <button type="submit">Uitvoeren</button>
    </form>

    <?php if ($result !== null): ?>
        <h2>Resultaat</h2>
        <div class="result"><?= e($result) ?></div>
    <?php endif; ?>
</body>
</html>