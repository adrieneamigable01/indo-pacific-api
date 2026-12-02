
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">

    <title><?= esc($title) ?></title>
</head>

<body style="
    padding: 40px;
    margin: 0;
    font-family: Arial, sans-serif;
    font-size: 14px;
    line-height: 1.5;
">

    <!-- HEADER -->
    <table style="
        width: 100%;
        border-collapse: collapse;
    ">
        <tr>
            <td style="text-align: center;">

                <div style="
                    font-size: 21px;
                    font-weight: bold;
                ">
                    INDO-PACIFIC LENDING CORPORATION
                </div>

                <div style="
                    font-size: 17px;
                    font-weight: bold;
                    margin-top: 5px;
                ">
                    SALARY PAYMENT ACKNOWLEDGEMENT
                </div>

            </td>
        </tr>
    </table>

    <br><br>

    <!-- DATE -->
    <div style="text-align: right;">
        <b>Date:</b> <?= esc($date) ?>
    </div>

    <br><br>

    <!-- ACKNOWLEDGEMENT -->
    <p style="text-align: justify;">

        This document acknowledges the salary amount recorded
        and presented for payment processing by
        <b>INDO-PACIFIC LENDING CORPORATION</b>.

    </p>

    <br><br>

    <!-- SALARY AMOUNT -->
    <table style="
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
    ">

        <tr>
            <td style="
                border: 1px solid #000;
                padding: 15px;
                font-weight: bold;
                font-size: 16px;
                background-color: #e8e8e8;
            ">
                SALARY AMOUNT
            </td>

            <td style="
                border: 1px solid #000;
                padding: 15px;
                text-align: right;
                font-weight: bold;
                font-size: 20px;
            ">
                PHP <?= number_format($salary, 2) ?>
            </td>
        </tr>

    </table>

    <br><br><br>

    <!-- SIGNATURE -->
    <div>
        <b>Processed by:</b>
    </div>

    <br><br><br>

    <table style="
        width: 100%;
        border-collapse: collapse;
    ">
        <tr>

            <td style="
                width: 50%;
                text-align: center;
                vertical-align: top;
            ">

                <b>
                    <?= esc($_SESSION['name'] ?? '') ?>
                </b>

                <br>

                ( BPLC STAFF )

            </td>

            <td style="
                width: 50%;
                text-align: center;
                vertical-align: top;
            ">

                __________________________

                <br>

                ( EMPLOYEE / BORROWER )

            </td>

        </tr>
    </table>

</body>
</html>
