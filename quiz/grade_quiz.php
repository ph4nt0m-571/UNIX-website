<!DOCTYPE html>
<html lang="en">

<body>

    <!-- get nav file -->
    <?php
        $page = 'Quiz';
        $path = './';
        require($path . 'assets/inc/header.php');
        require($path . 'assets/inc/nav.php');
    ?>

    <div class="page-content">

        <!-- Page information -->
        <h1 class="heading">Quiz Result</h1>

        <div class="body-copy">

            <?php
                // Define the correct answers
                $correctAnswers = [
                    'q1' => 'b',
                    'q2' => ['b', 'c'],
                    'q3' => 'c',
                    'q4' => 'c',    
                    'q5' => 'b',
                ];

                // Initialize the score
                $score = 0;

                // Check each question's answer
                foreach ($correctAnswers as $question => $correctAnswer) {
                    if (isset($_POST[$question])) {
                        // Check if the answer is correct
                        if (is_array($correctAnswer)) {
                            // For multiple-choice questions
                            $userAnswer = $_POST[$question];
                            sort($userAnswer);
                            sort($correctAnswer);
                            if ($userAnswer === $correctAnswer) {
                                $score++;
                            }
                        } else {
                            // For single-choice questions
                            if ($_POST[$question] === $correctAnswer) {
                                $score++;
                            }
                        }
                    }
                }

                // Display the score
                echo "<h2>Your Quiz Score: $score / " . count($correctAnswers) . "</h2>";
            ?>

        </div>

    </div> <!-- end of page-content div -->

    <!-- get footer file -->
    <?php
        require($path . 'assets/inc/footer.php');
    ?>

</body>

</html>
