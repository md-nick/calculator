<?php
session_start();

if (!isset($_SESSION['display'])) {
    $_SESSION['display'] = '0';
    $_SESSION['prev_value'] = null;
    $_SESSION['operator'] = null;
    $_SESSION['new_number'] = true;
}

$display = $_SESSION['display'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pressed = $_POST['btn'] ?? null;

    $input = ($pressed === 'dot') ? '.' : $pressed;
    
    if (is_numeric($input) || $input === '.') {
        if ($_SESSION['new_number']) {
            $display = ($input === '.') ? '0.' : $input;
            $_SESSION['new_number'] = false;
        } else {
            if (strlen($display) < 15 ) {
                if ($input === '.' && str_contains($display, '.')) {
                } else {
                    $display .= $input;
                }
            }
        }
    } elseif (in_array($pressed, ['add', 'sub', 'mul', 'div', 'pow', 'nroot'])) {
        $_SESSION['prev_value'] = (float)$display;
        $_SESSION['operator'] = $pressed;
        $_SESSION['new_number'] = true;
    } elseif ($pressed === 'equal') {
        if ($_SESSION['operator'] && $_SESSION['prev_value'] !== null) {
            $num1 = $_SESSION['prev_value'];
            $num2 = (float)$display;
            $result = 0;

            switch ($_SESSION['operator']) {
                case 'add': $result = $num1 + $num2; break;
                case 'sub': $result = $num1 - $num2; break;
                case 'mul': $result = $num1 * $num2; break;
                case 'div': $result = ($num2 != 0) ? $num1 / $num2 : 'Error'; break;
                case 'pow': $result = pow($num1, $num2); break;
                case 'nroot': $result = pow($num1, 1/$num2); break;
            }
            
            $display = (string)$result;
            $_SESSION['prev_value'] = null;
            $_SESSION['operator'] = null;
            $_SESSION['new_number'] = true;
        }
    } else {
        function clear(&$display) {
            $display = '0';
            $_SESSION['prev_value'] = null;
            $_SESSION['operator'] = null;
            $_SESSION['new_number'] = true;
        }
        function sign_calc(&$display) {
            $value = (float)$display;
            $display = (string)($value * -1);
        }
        function pi_calc(&$display) {
            $display = (string)pi();
            $_SESSION['new_number'] = false;
        }
        function sqrt_calc(&$display) {
            $value = (float)$display;
            $display = ($value >= 0) ? (string)sqrt($value) : 'Error';
            $_SESSION['new_number'] = true;
        }
        function pow2_calc(&$display) {
            $value = (float)$display;
            $display = (string)($value ** 2);
            $_SESSION['new_number'] = true;
        }
        function perc_calc(&$display) {
            $value = (float)$display;
            $display = (string)($value / 100);
            $_SESSION['new_number'] = true;
        }
        function invert_calc(&$display) {
            $value = (float)$display;
            $display = (string)(1 / $value);
            $_SESSION['new_number'] = true;
        }
        function round_calc(&$display) {
            $value = (float)$display;
            $display = (string)(round($value, 2));
            $_SESSION['new_number'] = true;
        }
        switch ($pressed) {
            case 'C': clear($display); break;
            case 'sign': sign_calc($display); break;
            case 'PI': pi_calc($display); break;
            case 'sqrt': sqrt_calc($display); break;
            case 'pow2': pow2_calc($display); break;
            case 'perc': perc_calc($display); break;
            case 'invert': invert_calc($display); break;
            case 'round': round_calc($display); break;
            case 'dice': $display = (string)(rand(1, 6)); break;
        }
    }
    $_SESSION['display'] = $display;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Taschenrechner des Grauens</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="calc-body">
        <div class="display"><?php echo htmlspecialchars($display); ?></div>
        <form method="post">
            <div class="btn-group">
                <button type="submit" name="btn" value="pow2" class="btn btn-special">x²</button>
                <button type="submit" name="btn" value="nroot" class="btn btn-special">&#x02B8;&#8730;x</button>
                <button type="submit" name="btn" value="sqrt" class="btn btn-special">√</button>
                <button type="submit" name="btn" value="perc" class="btn btn-special">%</button>
                <button type="submit" name="btn" value="PI" class="btn btn-special">&#960;</button>

                <button type="submit" name="btn" value="pow" class="btn btn-special">x&#x02B8;</button>
                <button type="submit" name="btn" value="7" class="btn btn-number">7</button>
                <button type="submit" name="btn" value="8" class="btn btn-number">8</button>
                <button type="submit" name="btn" value="9" class="btn btn-number">9</button>
                <button type="submit" name="btn" value="div" class="btn btn-operation">/</button>

                <button type="submit" name="btn" value="invert" class="btn btn-special">&#x215F;x</button>
                <button type="submit" name="btn" value="4" class="btn btn-number">4</button>
                <button type="submit" name="btn" value="5" class="btn btn-number">5</button>
                <button type="submit" name="btn" value="6" class="btn btn-number">6</button>
                <button type="submit" name="btn" value="mul" class="btn btn-operation">x</button>

                <button type="submit" name="btn" value="round" class="btn btn-special">round</button>
                <button type="submit" name="btn" value="1" class="btn btn-number">1</button>
                <button type="submit" name="btn" value="2" class="btn btn-number">2</button>
                <button type="submit" name="btn" value="3" class="btn btn-number">3</button>
                <button type="submit" name="btn" value="sub" class="btn btn-operation">-</button>

                <button type="submit" name="btn" value="dice" class="btn btn-special">dice</button>
                <button type="submit" name="btn" value="sign" class="btn btn-number">+/-</button>
                <button type="submit" name="btn" value="0" class="btn btn-number">0</button>
                <button type="submit" name="btn" value="dot" class="btn btn-number">,</button>
                <button type="submit" name="btn" value="add" class="btn btn-operation">+</button>

                <button type="submit" name="btn" value="C" class="btn btn-clear">C</button>
                <button type="submit" name="btn" value="equal" class="btn btn-special btn-equal">=</button>
                
            </div>
        </form>
    </div>
    <script>
        document.addEventListener('keydown', function(event) {
            const key = event.key;
            let buttonValue = null;

            const keyMap = {
                '0': '0', '1': '1', '2': '2', '3': '3', '4': '4',
                '5': '5', '6': '6', '7': '7', '8': '8', '9': '9',
                '+': 'add', '-': 'sub', '*': 'mul', '/': 'div',
                'Enter': 'equal', '=': 'equal',
                'Delete': 'C', 'Backspace': 'C',
                '.': 'dot', ',': 'dot',
                '%': 'perc',
                'p': 'PI',
                '#': 'sign',
                'w': 'sqrt',
                'q': 'pow2',
                '"': 'pow',
                '§': 'nroot',
                ';': 'round',
                '?': 'dice',
                ':': 'invert'
            };

            if (keyMap[key]) {
                buttonValue = keyMap[key];
            }

            if (buttonValue) {
                event.preventDefault();
                
                const btn = document.querySelector(`button[value="${buttonValue}"]`);
                if (btn) {
                    btn.click();
                }
            }
        });
    </script>
</body>
</html>