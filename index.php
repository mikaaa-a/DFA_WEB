x<?php
// Regular Expression String Validator
// Automata concept: RE matching + equivalent DFA simulation.

$result = null;
$input = '';
$steps = [];
$error = '';

function simulateDFA(string $input): array {
    // DFA for binary strings ending in "01".
    // q0 = start; q1 = most recent useful suffix is "0";
    // q2 = accepting state (input currently ends in "01").
    $state = 'q0';
    $trace = [['state' => $state, 'symbol' => '—', 'next' => $state]];

    for ($i = 0; $i < strlen($input); $i++) {
        $symbol = $input[$i];
        $next = $state;

        if ($state === 'q0') {
            $next = ($symbol === '0') ? 'q1' : 'q0';
        } elseif ($state === 'q1') {
            $next = ($symbol === '0') ? 'q1' : 'q2';
        } elseif ($state === 'q2') {
            $next = ($symbol === '0') ? 'q1' : 'q0';
        }

        $steps[] = null; // local placeholder is not used outside this function
        $trace[] = ['state' => $state, 'symbol' => $symbol, 'next' => $next];
        $state = $next;
    }

    return ['accepted' => ($state === 'q2'), 'final_state' => $state, 'trace' => $trace];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = trim($_POST['user_input'] ?? '');

    if ($input === '') {
        $error = 'Please enter a binary string.';
    } elseif (!preg_match('/^[01]+$/', $input)) {
        $error = 'Invalid input: use only 0 and 1.';
    } else {
        $regexAccepted = preg_match('/^(0|1)*01$/', $input) === 1;
        $dfa = simulateDFA($input);
        $result = $regexAccepted && $dfa['accepted'];
        $steps = $dfa['trace'];
    }
}
function e(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RE String Validator</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="topbar">
    <div class="brand-mark">RE</div>
    <div>
        <div class="brand-name">String Validator</div>
        <div class="brand-subtitle">Automata Theory • Regular Expressions</div>
    </div>
</header>

<main class="container">
    <section class="hero">
        <span class="eyebrow">INTERACTIVE AUTOMATA APPLICATION</span>
        <h1>Does your string end in <span>01</span>?</h1>
        <p>Enter a binary string and let the application validate it using a regular expression and its equivalent DFA.</p>
    </section>

    <section class="panel">
        <div class="panel-heading">
            <div>
                <h2>Test a binary string</h2>
                <p>Accepted alphabet: <code>Σ = {0, 1}</code></p>
            </div>
            <span class="tag">Pattern: (0|1)*01</span>
        </div>

        <form method="POST" action="">
            <label for="user_input">Your input</label>
            <div class="input-row">
                <input id="user_input" name="user_input" type="text"
                       value="<?= e($input) ?>" placeholder="Example: 1101"
                       autocomplete="off" maxlength="100" required>
                <button type="submit">Validate string</button>
            </div>
            <div class="hint">The string must contain only 0s and 1s and must end with 01.</div>
        </form>

        <?php if ($error !== ''): ?>
            <div class="result invalid" role="alert">
                <strong>INVALID INPUT</strong>
                <span><?= e($error) ?></span>
            </div>
        <?php elseif ($result !== null): ?>
            <div class="result <?= $result ? 'accepted' : 'rejected' ?>">
                <strong><?= $result ? 'ACCEPTED' : 'REJECTED' ?></strong>
                <span>
                    <?= $result
                        ? 'The string matches the regular expression (0|1)*01.'
                        : 'The string does not end in 01, so it is not accepted.' ?>
                </span>
                <small>Final DFA state: <?= e($dfa['final_state']) ?></small>
            </div>

            <div class="trace-wrap">
                <h3>DFA processing trace</h3>
                <p>Each character moves the machine from its current state to the next state.</p>
                <div class="trace">
                    <?php foreach (array_slice($steps, 1) as $index => $step): ?>
                        <div class="trace-step">
                            <span class="trace-symbol"><?= e($step['symbol']) ?></span>
                            <span><?= e($step['state']) ?> → <?= e($step['next']) ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </section>

    <section class="examples">
        <div class="section-title">
            <h2>Try these examples</h2>
            <p>Select an example to place it in the input field.</p>
        </div>
        <div class="example-grid">
            <?php
            $examples = [
                ['01', true], ['101', true], ['0001', true],
                ['1101', true], ['10', false], ['111', false],
                ['010', false], ['102', false]
            ];
            foreach ($examples as [$sample, $valid]):
            ?>
                <button class="example <?= $valid ? 'good' : 'bad' ?>" type="button"
                        onclick="document.getElementById('user_input').value='<?= e($sample) ?>'">
                    <code><?= e($sample) ?></code>
                    <span><?= $valid ? 'Accepted' : 'Rejected' ?></span>
                </button>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="explain">
        <h2>How the application works</h2>
        <div class="explain-grid">
            <article><b>01 · Input</b><p>The user enters a string made from the alphabet {0, 1}.</p></article>
            <article><b>02 · Processing</b><p>PHP checks the string with <code>preg_match()</code> and simulates the equivalent DFA.</p></article>
            <article><b>03 · Output</b><p>The application displays ACCEPTED or REJECTED and shows the DFA state transitions.</p></article>
        </div>
    </section>
    <footer>Regular Expression String Validator · PHP Project</footer>
</main>
</body>
</html>
