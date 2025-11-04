<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Information</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 50%, #d946ef 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .result-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            width: 100%;
            max-width: 650px;
            overflow: hidden;
        }

        header {
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }

        header h1 {
            font-size: 32px;
            font-weight: bold;
            margin: 0;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
        }

        .content {
            padding: 40px;
        }

        .info-card {
            background: linear-gradient(135deg, #f0f9ff 0%, #e0e7ff 100%);
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 20px;
            border-left: 5px solid #8b5cf6;
        }

        .info-item {
            margin-bottom: 15px;
            font-size: 16px;
            line-height: 1.8;
        }

        .info-item:last-child {
            margin-bottom: 0;
        }

        .info-label {
            font-weight: bold;
            color: #6366f1;
        }

        .info-value {
            color: #1f2937;
        }

        .warning-box {
            background: #fef3c7;
            border: 2px solid #f59e0b;
            border-radius: 12px;
            padding: 18px;
            margin-bottom: 20px;
            color: #92400e;
            font-size: 15px;
            display: flex;
            align-items: center;
        }

        .warning-box::before {
            content: "⚠️";
            font-size: 24px;
            margin-right: 12px;
        }

        .hobbies-container {
            margin-top: 10px;
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .hobby-badge {
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: bold;
            box-shadow: 0 2px 8px rgba(139, 92, 246, 0.3);
        }

        .bio-box {
            background: white;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            padding: 15px;
            margin-top: 10px;
            color: #4b5563;
            line-height: 1.7;
            white-space: pre-wrap;
        }

        .back-button {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            display: block;
            text-align: center;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(139, 92, 246, 0.4);
            margin-top: 30px;
        }

        .back-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(139, 92, 246, 0.5);
        }

        .back-button:active {
            transform: translateY(0);
        }

        @media (max-width: 600px) {
            .content {
                padding: 30px 25px;
            }

            header h1 {
                font-size: 26px;
            }
        }
    </style>
</head>
<body>
    <div class="result-container">
        <header>
            <h1>Your Information</h1>
        </header>

        <div class="content">
            <?php
            $first_name = isset($_POST['first_name']) ? htmlspecialchars(trim($_POST['first_name'])) : '';
            $middle_name = isset($_POST['middle_name']) ? htmlspecialchars(trim($_POST['middle_name'])) : '';
            $last_name = isset($_POST['last_name']) ? htmlspecialchars(trim($_POST['last_name'])) : '';
            $age = isset($_POST['age']) ? htmlspecialchars($_POST['age']) : '';
            $sex = isset($_POST['sex']) ? htmlspecialchars($_POST['sex']) : '';
            $hobbies = isset($_POST['hobbies']) ? $_POST['hobbies'] : array();
            $bio = isset($_POST['bio']) ? htmlspecialchars(trim($_POST['bio'])) : '';

            $full_name = $first_name;
            if (!empty($middle_name)) {
                $full_name .= " " . $middle_name;
            }
            $full_name .= " " . $last_name;
            ?>

            <div class="info-card">
                <div class="info-item">
                    <span class="info-label">Your name is: </span>
                    <span class="info-value"><?php echo $full_name; ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Your age is: </span>
                    <span class="info-value"><?php echo $age; ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Your sex is: </span>
                    <span class="info-value"><?php echo $sex; ?></span>
                </div>
            </div>

          
            <?php if (empty($hobbies)): ?>
                <div class="warning-box">
                    You have not chosen your hobby.
                </div>
            <?php else: ?>
                <div class="info-card">
                    <div class="info-item">
                        <span class="info-label">Your hobbies:</span>
                        <div class="hobbies-container">
                            <?php foreach ($hobbies as $hobby): ?>
                                <span class="hobby-badge"><?php echo htmlspecialchars($hobby); ?></span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            <?php endif; ?>


            <?php if (empty($bio)): ?>
                <div class="warning-box">
                    You have not set your bio.
                </div>
            <?php else: ?>
                <div class="info-card">
                    <div class="info-item">
                        <span class="info-label">Your bio:</span>
                        <div class="bio-box"><?php echo nl2br($bio); ?></div>
                    </div>
                </div>
            <?php endif; ?>

            <a href="index.php" class="back-button">Submit Another Response</a>
        </div>
    </div>
</body>
</html>