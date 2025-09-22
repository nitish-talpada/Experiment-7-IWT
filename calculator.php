<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Calculator</title>
    <link rel="stylesheet" href="styles.css" />
</head>
<body class="page-skills">
    <div class="wrap">
        <div class="nav-container">
            <table class="nav-table" role="presentation">
                <tr>
                    <td>
                        <a class="nav-link active" href="index.html">Home</a>
                    </td>
                    <td>
                        <a class="nav-link" href="about.html">About Us</a>
                    </td>
                    <td>
                        <a class="nav-link" href="education.html">Education</a>
                    </td>
                    <td>
                        <a class="nav-link" href="skills.html">Skills</a>
                    </td>
                    <td>
                        <a class="nav-link" href="lists.html">Lists</a>
                    </td>
                    <td>
                        <a class="nav-link" href="formats.html">Formatting</a>
                    </td>
                    <td>
                        <a class="nav-link" href="tables.html">Tables</a>
                    </td>
                    <td>
                        <a class="nav-link" href="media.html">Media</a>
                    </td>
                    <td>
                        <a class="nav-link" href="review.html">Review</a>
                    </td>
                    <td>
                        <a class="nav-link" href="login.html">Login</a>
                    </td>
                    <td>
                        <a class="nav-link" href="signup.html">Sign Up</a>
                    </td>
                    <td>
                        <a class="nav-link" href="contact.html">Contact</a>
                    </td>
                    <td>
                        <a class="nav-link" href="tablegenerator.html">Table Generator</a>
                    </td>
                    <td>
                        <a class="nav-link" href="simpleinterestcalculator.html">Simple Interest Calculator</a>
                    </td>
                    <td>
                        <a class="nav-link" href="calculator.php">Calculator Using PHP</a>
                    </td>
                </tr>
            </table>
        </div>
        <div class="card">  
            <h1>Simple PHP Calculator using GET and POST</h1>
            
            <h2>Using POST Method</h2>
            <form method="post" action="calculator.php">
                <label for="num1_post">Number 1:</label>
                <input type="number" id="num1_post" name="num1" required><br><br>
                
                <label for="num2_post">Number 2:</label>
                <input type="number" id="num2_post" name="num2" required><br><br>
                
                <label for="op_post">Operation:</label>
                <select id="op_post" name="op" required>
                    <option value="add">Addition (+)</option>
                    <option value="sub">Subtraction (-)</option>
                    <option value="mul">Multiplication (*)</option>
                </select><br><br>
                
                <button type="submit">Calculate (POST)</button>
            </form>
            
            <h2>Using GET Method</h2>
            <form method="get" action="calculator.php">
                <label for="num1_get">Number 1:</label>
                <input type="number" id="num1_get" name="num1" required><br><br>
                
                <label for="num2_get">Number 2:</label>
                <input type="number" id="num2_get" name="num2" required><br><br>
                
                <label for="op_get">Operation:</label>
                <select id="op_get" name="op" required>
                    <option value="add">Addition (+)</option>
                    <option value="sub">Subtraction (-)</option>
                    <option value="mul">Multiplication (*)</option>
                </select><br><br>
                
                <button type="submit">Calculate (GET)</button>
            </form>
            
            <?php
            if ($_SERVER['REQUEST_METHOD'] === 'POST' || $_SERVER['REQUEST_METHOD'] === 'GET') {
                $data = ($_SERVER['REQUEST_METHOD'] === 'POST') ? $_POST : $_GET;
                
                if (isset($data['num1']) && isset($data['num2']) && isset($data['op'])) {
                    $num1 = floatval($data['num1']);
                    $num2 = floatval($data['num2']);
                    $op = $data['op'];
                    $result = null;
                    $method = $_SERVER['REQUEST_METHOD'];
                    
                    switch ($op) {
                        case 'add':
                            $result = $num1 + $num2;
                            break;
                        case 'sub':
                            $result = $num1 - $num2;
                            break;
                        case 'mul':
                            $result = $num1 * $num2;
                            break;
                        default:
                            echo "<p style='color: red;'>Invalid operation selected.</p>";
                            return;
                    }
                    
                    if ($result !== null) {
                        echo "<h3>Result ($method method):</h3>";
                        echo "<p>$num1 $op $num2 = $result</p>";
                    }
                }
            }
            ?>
        </div>  
    </div> 
</body>
</html>