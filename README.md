# Regular Expression String Validator (PHP)

## Project overview
A small interactive PHP web application that accepts binary strings and checks whether they match the regular expression `^(0|1)*01$` (equivalently `(0|1)*01`). The accepted language is all non-empty binary strings that end in `01`.

## Automata implementation
The application performs two checks:
1. PHP `preg_match('/^(0|1)*01$/', $input)` evaluates the regular expression.
2. `simulateDFA()` processes each character through the equivalent DFA and accepts only if the final state is `q2`.

The application validates the alphabet first, so symbols other than `0` and `1` are reported as invalid input.

## Requirements
- PHP 7.4+ (PHP 8+ recommended)
- XAMPP, WAMP, MAMP, or another PHP-enabled web server

## Run using XAMPP
1. Install and open XAMPP.
2. Start **Apache**.
3. Copy the `regex_string_validator` folder into `C:\xampp\htdocs\`.
4. Open `http://localhost/regex_string_validator/` in a browser.
5. Enter a binary string and click **Validate string**.

## Sample tests
| Input | Expected result | Reason |
|---|---|---|
| `01` | ACCEPTED | Ends in 01 |
| `101` | ACCEPTED | Ends in 01 |
| `0001` | ACCEPTED | Ends in 01 |
| `1101` | ACCEPTED | Ends in 01 |
| `10` | REJECTED | Does not end in 01 |
| `111` | REJECTED | Does not end in 01 |
| `010` | REJECTED | Does not end in 01 |
| `102` | INVALID INPUT | Contains a symbol outside {0,1} |

## Files
- `index.php` — application interface and PHP processing
- `style.css` — responsive user interface
- `README.md` — setup and project notes
- `state_diagram.png` — DFA state-transition diagram

## Screenshot requirement
Run the application locally and capture screenshots of (1) the initial page, (2) an accepted input such as `1101`, and (3) a rejected input such as `111`. Insert these real application screenshots into the project documentation before submitting.
