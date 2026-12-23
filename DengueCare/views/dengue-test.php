<!DOCTYPE html>
<html>

<head>

    <title>Dengue Test - DengueCare</title>

    <link rel="stylesheet" href="../views/dengue-test.css">

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: aliceblue;
        }

        .header {
            background-color: midnightblue;
            color: white;
            text-align: center;
            padding: 20px;
        }

        .container {
            width: 90%;
            max-width: 850px;
            margin: 30px auto;
            padding: 25px;
            background-color: white;
            border-radius: 10px;
        }

        .container h2 {
            text-align: center;
            color: midnightblue;
        }

        .symptoms {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin: 20px 0;
        }

        .symptoms label {
            padding: 12px;
            background-color: aliceblue;
            border-radius: 5px;
        }

        .container h3 {
            color: midnightblue;
        }

        button {
            display: block;
            width: 100%;
            padding: 14px;
            background-color: royalblue;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

        .result {
            margin-top: 25px;
            padding: 18px;
            background-color: aliceblue;
            border-left: 5px solid royalblue;
            border-radius: 5px;
        }

        .notice {
            color: darkred;
            line-height: 1.6;
        }

        .back {
            display: inline-block;
            margin-top: 20px;
            padding: 12px 18px;
            background-color: midnightblue;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }

        .footer {
            background-color: midnightblue;
            color: white;
            text-align: center;
            padding: 15px;
            margin-top: 30px;
        }

        @media(max-width: 600px) {
            .symptoms {
                grid-template-columns: 1fr;
            }
        }

    </style>

</head>

<body>

<div class="header">

    <h1>DengueCare</h1>

    <p>Dengue Symptom Checker</p>

</div>

<div class="container">

    <h2>Select Your Symptoms</h2>

    <form method="POST" action="">

        <h3>Dengue Related Symptoms</h3>

        <div class="symptoms">

            <?php foreach($positiveSymptoms as $symptom) { ?>

                <label>

                    <input
                        type="checkbox"
                        name="symptoms[]"
                        value="<?php echo htmlspecialchars($symptom); ?>"
                        <?php if(in_array($symptom, $selectedSymptoms)) echo "checked"; ?>
                    >

                    <?php echo htmlspecialchars($symptom); ?>

                </label>

            <?php } ?>

        </div>

        <h3>Other Common Symptoms</h3>

        <div class="symptoms">

            <?php foreach($negativeSymptoms as $symptom) { ?>

                <label>

                    <input
                        type="checkbox"
                        name="symptoms[]"
                        value="<?php echo htmlspecialchars($symptom); ?>"
                        <?php if(in_array($symptom, $selectedSymptoms)) echo "checked"; ?>
                    >

                    <?php echo htmlspecialchars($symptom); ?>

                </label>

            <?php } ?>

        </div>

        <button type="submit" name="check">
            Check Symptoms
        </button>

    </form>

    <?php if($status != "" || $message != "") { ?>

        <div class="result">

            <h3>
                Result:
                <?php echo htmlspecialchars($status); ?>
            </h3>

            <p>
                <?php echo htmlspecialchars($message); ?>
            </p>

            <p class="notice">

                This is a demo screening result, not a medical diagnosis.
                Symptoms alone cannot confirm or rule out Dengue.
                Please consult a healthcare professional.

            </p>

        </div>

    <?php } ?>

    <a href="log.php" class="back">
        Back to Dashboard
    </a>

</div>

<div class="footer">

    <p>DengueCare - Dengue Awareness & Prevention Platform</p>

</div>

</body>
</html>
