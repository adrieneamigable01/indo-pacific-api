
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
    font-size: 13px;
    line-height: 1.6;
    color: #222;
">

    <!-- HEADER -->
    <table style="
        width: 100%;
        border-collapse: collapse;
        border-bottom: 2px solid #1f3b5b;
        padding-bottom: 15px;
    ">
        <tr>
            <td style="text-align: center; padding-bottom: 15px;">

                <div style="
                    font-size: 21px;
                    font-weight: bold;
                    color: #1f3b5b;
                    letter-spacing: 0.5px;
                ">
                    INDO-PACIFIC LENDING CORPORATION
                </div>

                <div style="
                    font-size: 11px;
                    color: #666;
                    margin-top: 3px;
                ">
                    SALARY CREDIT CONFIRMATION
                </div>

            </td>
        </tr>
    </table>

    <br>

    <!-- DOCUMENT TITLE -->
    <div style="
        text-align: center;
        font-size: 18px;
        font-weight: bold;
        letter-spacing: 1px;
        margin-top: 10px;
    ">
        SALARY CREDIT ACKNOWLEDGEMENT
    </div>

    <div style="
        text-align: center;
        font-size: 11px;
        color: #666;
        margin-top: 4px;
    ">
        OFFICIAL RECORD OF SALARY CREDIT
    </div>

    <br><br>

    <!-- DATE -->
    <table style="width: 100%;">
        <tr>
            <td style="text-align: right;">
                <b>Date Issued:</b> <?= esc($date) ?>
            </td>
        </tr>
    </table>

    <br>

    <!-- ACKNOWLEDGEMENT -->
    <p style="text-align: justify;">
        This is to formally acknowledge and confirm that the salary
        amount indicated below has been credited to the employee's
        designated bank/ATM account by
        <b>INDO-PACIFIC LENDING CORPORATION</b>.
    </p>

    <p style="text-align: justify;">
        The amount stated herein represents the salary credited to
        the employee's account and is acknowledged as received
        through the said account. This document serves as proof
        and reference of the salary credit.
    </p>

    <br>

    <!-- CREDIT DETAILS -->
    <div style="
        font-size: 13px;
        font-weight: bold;
        color: #1f3b5b;
        border-bottom: 1px solid #ccc;
        padding-bottom: 7px;
    ">
        SALARY CREDIT DETAILS
    </div>

    <br>

    <table style="
        width: 100%;
        border-collapse: collapse;
    ">

        <tr>
            <td style="
                width: 40%;
                padding: 12px;
                border: 1px solid #ccc;
                background-color: #f3f5f7;
                font-weight: bold;
            ">
                Credit Description
            </td>

            <td style="
                padding: 12px;
                border: 1px solid #ccc;
            ">
                Salary Credit
            </td>
        </tr>

        <tr>
            <td style="
                padding: 12px;
                border: 1px solid #ccc;
                background-color: #f3f5f7;
                font-weight: bold;
            ">
                Credited Amount
            </td>

            <td style="
                padding: 15px;
                border: 1px solid #ccc;
                font-size: 23px;
                font-weight: bold;
                color: #1f3b5b;
            ">
                PHP <?= number_format($salary, 2) ?>
            </td>
        </tr>

        <tr>
            <td style="
                padding: 12px;
                border: 1px solid #ccc;
                background-color: #f3f5f7;
                font-weight: bold;
            ">
                Month of
            </td>

            <td style="
                padding: 12px;
                border: 1px solid #ccc;
            ">
                <?= !empty($currentMonth)
                ? date('F Y', strtotime($currentMonth . '-01'))
                : '' ?>
            </td>
        </tr>

    </table>

    <br><br>

    <!-- IMPORTANT NOTE -->
    <div style="
        border-left: 3px solid #1f3b5b;
        background-color: #f3f5f7;
        padding: 12px 15px;
        font-size: 11px;
    ">
        <b>IMPORTANT NOTICE</b>
        <br>
        This acknowledgement is issued as confirmation of the
        salary amount credited to the employee's designated account.
        It is not a cash disbursement or cash payment receipt.
    </div>

    <br><br><br>

    <!-- SIGNATURE -->
    <div style="font-weight: bold;">
        AUTHORIZED BY:
    </div>

    <br><br>

    <table style="
        width: 100%;
        border-collapse: collapse;
    ">
        <tr>

            <td style="
                width: 50%;
                text-align: center;
                vertical-align: top;
                padding: 10px;
            ">

                <b>
                    <?= esc($_SESSION['name'] ?? '') ?>
                </b>

                <div style="
                    border-top: 1px solid #000;
                    margin-top: 8px;
                    padding-top: 5px;
                    font-size: 11px;
                ">
                    Authorized Company Representative
                </div>

            </td>

            <td style="
                width: 50%;
                text-align: center;
                vertical-align: top;
                padding: 10px;
            ">

                <b>____________________________</b>

                <div style="
                    border-top: 1px solid #000;
                    margin-top: 8px;
                    padding-top: 5px;
                    font-size: 11px;
                ">
                    Employee / Borrower Acknowledgement
                </div>

            </td>

        </tr>
    </table>

    <br><br>

    <!-- FOOTER -->
    <div style="
        border-top: 1px solid #ccc;
        padding-top: 10px;
        text-align: center;
        font-size: 10px;
        color: #777;
    ">
        INDO-PACIFIC LENDING CORPORATION
        <br>
        This document is issued for salary credit acknowledgement and record purposes.
    </div>

</body>
</html>
