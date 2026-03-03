<?php
if (isset($_POST["submit"])) {
    $_SESSION['FRAME'] = $_POST['FRAME'];
    $_SESSION['WHEELS'] = $_POST['WHEELS'];
    $_SESSION['DRIVETRAIN'] = $_POST['DRIVETRAIN'];
    $_SESSION['BRAKES'] = $_POST['BRAKES'];
    $_SESSION['ACCESSORIES'] = $_POST['ACCESSORIES'];

    
    Frame();
    Wheels();
    Drivetrain();
    Brakes();
    Accessories();
    TOTAL();
}

function Frame(): void
{
    switch ($_SESSION['FRAME']) {
        case 'Road Bike':
            $_SESSION['frame-cost'] = '30000';
            break;
        case 'Mountain BIke':
            $_SESSION['frame-cost'] = '20000';
            break;
        case 'Gravel Bike':
            $_SESSION['frame-cost'] = '25000';
            break;
        case 'BMX BIke':
            $_SESSION['frame-cost'] = '12000';
            break;
        case 'Fixie Bike':
            $_SESSION['frame-cost'] = '15000';
            break;

        default:
            $_SESSION['frame-cost'] = 0;
            break;
    }
}
function Wheels(): void
{
    switch ($_SESSION['WHEELS']) {
        case 'Carbon Clincher':
            $_SESSION['wheels-cost'] = '25000';
            break;
        case 'Aluminum Alloy':
            $_SESSION['wheels-cost'] = '8500';
            break;
        case 'Mountain Pro':
            $_SESSION['wheels-cost'] = '12000';
            break;
        case 'Gravel Tubeless':
            $_SESSION['wheels-cost'] = '18000';
            break;
        case 'Fixed Gear':
            $_SESSION['wheels-cost'] = '6000';
            break;
        default:
            $_SESSION['wheels-cost'] = 0;
            break;
    }
}
function Drivetrain(): void
{
    switch ($_SESSION['DRIVETRAIN']) {
        case 'Shimano XT':
            $_SESSION['drivetrain-cost'] = '16000';
            break;
        case 'SRAM Eagle':
            $_SESSION['drivetrain-cost'] = '22000';
            break;
        case 'Shimano Deore M6100':
            $_SESSION['drivetrain-cost'] = '28000';
            break;
        case 'A7 LTWOO ELITE':
            $_SESSION['drivetrain-cost'] = '12000';
            break;
        case 'SHIMANO DEORE M5100':
            $_SESSION['drivetrain-cost'] = '5000';
            break;
        default:
            $_SESSION['drivetrain-cost'] = 0;
            break;
    }
}
function Brakes(): void
{
    switch ($_SESSION['BRAKES']) {
        case 'Hydraulic Disc':
            $_SESSION['brakes-cost'] = '8000';
            break;
        case 'Mechanical Disc':
            $_SESSION['brakes-cost'] = '3500';
            break;
        case 'Rim Brake':
            $_SESSION['brakes-cost'] = '2000';
            break;
        case 'Cantilever':
            $_SESSION['brakes-cost'] = '2500';
            break;
        case 'Coaster Brake':
            $_SESSION['brakes-cost'] = '1500';
            break;
        default:
            $_SESSION['brakes-cost'] = 0;
            break;
    }
}
function Accessories(): void
{
    switch ($_SESSION['ACCESSORIES']) {
        case 'Full Carbon Kit':
            $_SESSION['accessories-cost'] = '15000';
            break;
        case 'Pedals & Grips':
            $_SESSION['accessories-cost'] = '5000';
            break;
        case 'Saddle & Seat':
            $_SESSION['accessories-cost'] = '7500';
            break;
        case 'Light System':
            $_SESSION['accessories-cost'] = '4000';
            break;
        case 'Basic Bundle':
            $_SESSION['accessories-cost'] = '2500';
            break;
        default:
            $_SESSION['accessories-cost'] = 0;
            break;
    }
}

function TOTAL()
{
    $_SESSION['TOTAL'] = $_SESSION['frame-cost'] + $_SESSION['wheels-cost'] + $_SESSION['drivetrain-cost'] + $_SESSION['brakes-cost'] + $_SESSION['accessories-cost'];
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JAN MICHAEL M. DOMINGO</title>
</head>

<body>
    <center>
        <div style="background-color: red; margin:20px; padding: 10px;">

            <!-- My title -->
            <h1>🚴 BONEN SHOP</h1>
            <br>

            <table border="1px" style="background-color: white;">
                <thead>
                    <th>Frame</th>
                    <th>Wheels</th>
                    <th>Drivetrain</th>
                    <th>Brakes</th>
                    <th>Accessories</th>
                </thead>

                <tbody>
                    <form method="post">
                        <?php

                        $FRAME = array('Road Bike', 'Mountain Bike', 'Gravel BIke', 'BMX Bike', 'Fixie Bike');
                        $WHEELS = array('Carbon Clincher', 'Aluminum Alloy', 'Mountain Pro', 'Gravel Tubeless', 'Fixed Gear');
                        $DRIVETRAIN = array('Shimano XT', 'SRAM Eagle', 'Shimano Deore M6100', 'A7 Ltwoo Elite', 'Shimano Deore M5100');
                        $BRAKES = array('Hydraulic Disc', 'Mechanical Disc', 'Rim Brake', 'Cantilever', 'Coaster Brake');
                        $ACCESSORIES = array('Full Carbon Kit', 'Pedals & Grips', 'Saddle & Seat', 'Light System', 'Basic Bundle');


                        for ($i = 0; $i <= 4; $i++) {
                            echo '<tr>';

                            echo '<td><input type="radio" name="FRAME" id="frame-' . $FRAME[$i] . '" value="' . $FRAME[$i] . '"> <label for="frame-' . $FRAME[$i] . '">' . $FRAME[$i] . '</label></td>';
                            //frame

                            echo '<td><input type="radio" name="WHEELS" id="wheels-' . $WHEELS[$i] . '" value="' . $WHEELS[$i] . '"> <label for="wheels-' . $WHEELS[$i] . '">' . $WHEELS[$i] . '</label></td>';
                            //wheels

                            echo '<td><input type="radio" name="DRIVETRAIN" id="drivetrain-' . $DRIVETRAIN[$i] . '" value="' . $DRIVETRAIN[$i] . '"> <label for="drivetrain-' . $DRIVETRAIN[$i] . '">' . $DRIVETRAIN[$i] . '</label></td>';
                            //drivetrain

                            echo '<td><input type="radio" name="BRAKES" id="brakes-' . $BRAKES[$i] . '" value="' . $BRAKES[$i] . '"> <label for="brakes-' . $BRAKES[$i] . '">' . $BRAKES[$i] . '</label></td>';
                            //brakes

                            echo '<td><input type="radio" name="ACCESSORIES" id="accessories-' . $ACCESSORIES[$i] . '" value="' . $ACCESSORIES[$i] . '"> <label for="accessories-' . $ACCESSORIES[$i] . '">' . $ACCESSORIES[$i] . '</label></td>';
                            //accessories

                            echo '</tr>';
                        }
                        ?>

                </tbody>
            </table>
            <br>
            <!-- Submit  -->
            <input type="submit" name="submit" value="Calculate Total">
            </form>

            <hr>

            <!-- Labels -->
            <label for="frame">FRAME:</label>
            <input type="text" id="frame" value="<?= $_SESSION['FRAME'] . ' - ₱ ' . $_SESSION['frame-cost'] ?>" disabled>
            <br>

            <label for="wheels">WHEELS:</label>
            <input type="text" id="wheels" value="<?= $_SESSION['WHEELS'] . ' - ₱ ' . $_SESSION['wheels-cost'] ?>" disabled>
            <br>

            <label for="drivetrain">DRIVETRAIN:</label>
            <input type="text" id="drivetrain" value="<?= $_SESSION['DRIVETRAIN'] . ' - ₱ ' . $_SESSION['drivetrain-cost'] ?>" disabled>
            <br>

            <label for="brakes">BRAKES:</label>
            <input type="text" id="brakes" value="<?= $_SESSION['BRAKES'] . ' - ₱ ' . $_SESSION['brakes-cost'] ?>" disabled>
            <br>
            <label for="accessories">ACCESSORIES:</label>
            <input type="text" id="accessories" value="<?= $_SESSION['ACCESSORIES'] . ' - ₱ ' . $_SESSION['accessories-cost'] ?>" disabled>
            <br>


            <hr>

            <label for="total">TOTAL BIKE COST:</label>
            <input type="text" id="total" value="<?= '₱ ' . $_SESSION['TOTAL'] ?>" disabled>



            <style>
                * {
                    margin: 0;
                    padding: 0;
                    box-sizing: border-box;
                }

                body {
                    background: linear-gradient(135deg, #1a1a1a 0%, #0d0d0d 100%);
                    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                    min-height: 100vh;
                    padding: 20px;
                }

                center > div {
                    background: #1f1f1f !important;
                    border: 1px solid #333333;
                    border-radius: 12px;
                    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.5);
                    max-width: 1200px;
                    margin: 20px auto !important;
                    padding: 40px !important;
                }

                h1 {
                    color: #e0e0e0;
                    font-weight: 700;
                    letter-spacing: 2px;
                    text-shadow: none;
                    margin-bottom: 20px;
                    font-size: 42px;
                }

                table {
                    width: 100%;
                    background: #2a2a2a !important;
                    border: 1px solid #404040 !important;
                    border-radius: 8px;
                    overflow: hidden;
                    box-shadow: none;
                    border-collapse: collapse;
                }

                thead th {
                    background: linear-gradient(135deg, #2a2a2a 0%, #1a1a1a 100%);
                    color: #ffffff;
                    padding: 18px 12px;
                    border-bottom: 2px solid #444444;
                    font-weight: 600;
                    letter-spacing: 0.5px;
                    text-align: left;
                    text-transform: uppercase;
                    font-size: 14px;
                }

                tbody td {
                    padding: 16px 12px;
                    border: 1px solid #333333 !important;
                    background: #242424;
                    color: #d0d0d0;
                }

                tbody tr:hover td {
                    background: #2f2f2f;
                    transition: background 0.3s ease;
                }

                tbody tr:nth-child(odd) td {
                    background: #1f1f1f;
                }

                tbody tr:nth-child(odd):hover td {
                    background: #2f2f2f;
                }

                input[type="radio"] {
                    accent-color: #888888;
                    cursor: pointer;
                    margin-right: 8px;
                    width: 18px;
                    height: 18px;
                }

                label {
                    color: #d0d0d0;
                    cursor: pointer;
                    font-weight: 500;
                }

                input[type="text"] {
                    background: #2a2a2a !important;
                    border: 2px solid #404040 !important;
                    color: #b0b0b0;
                    padding: 12px 15px;
                    border-radius: 6px;
                    font-weight: 600;
                    box-shadow: none;
                    width: 100%;
                    max-width: 500px;
                    margin-left: 10px;
                    font-size: 14px;
                    transition: all 0.3s ease;
                }

                input[type="text"]:focus {
                    outline: none;
                    border-color: #888888;
                    box-shadow: 0 0 0 3px rgba(136, 136, 136, 0.1);
                }

                input[type="submit"] {
                    background: linear-gradient(135deg, #404040 0%, #2a2a2a 100%);
                    border: 1px solid #555555;
                    color: #ffffff;
                    padding: 14px 40px;
                    border-radius: 6px;
                    cursor: pointer;
                    font-weight: 700;
                    letter-spacing: 1px;
                    transition: all 0.3s ease;
                    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.5);
                    margin-top: 20px;
                    font-size: 15px;
                    text-transform: uppercase;
                }

                input[type="submit"]:hover {
                    background: linear-gradient(135deg, #555555 0%, #3a3a3a 100%);
                    box-shadow: 0 6px 25px rgba(255, 255, 255, 0.1);
                    transform: translateY(-2px);
                }

                input[type="submit"]:active {
                    transform: translateY(0);
                    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.5);
                }

                hr {
                    border: none;
                    border-top: 2px solid #333333;
                    margin: 30px 0;
                }

                .form-group {
                    margin-top: 12px;
                    display: flex;
                    align-items: center;
                }

                .form-group label {
                    display: inline-block;
                    min-width: 140px;
                    color: #b0b0b0;
                    font-weight: 600;
                    margin-right: 10px;
                    text-transform: uppercase;
                    font-size: 13px;
                }

                .form-group input[type="text"] {
                    margin-left: 0;
                }
            </style>
        </div>
    </center>
</body>

</html>