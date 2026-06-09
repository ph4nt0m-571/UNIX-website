<?php
	$page='Quiz';
	$path='./../';
	require ($path.'assets/inc/header.php');
?>

    <body>

        <!-- get nav file -->
        <?php
            require($path.'assets/inc/nav.php');
        ?>

    <div class="body-copy">

    <form action="grade_quiz.php" method="post">

        <!-- Question 1 -->
        <p>1. What is the primary purpose of UNIX?</p>
        <input type="radio" name="q1" value="a"> A. Gaming<br>
        <input type="radio" name="q1" value="b"> B. Multitasking and multi-user support<br>
        <input type="radio" name="q1" value="c"> C. Video editing<br>

        <!-- Question 2 -->
        <p>2. Who were the key contributors to the development of UNIX?</p>
        <input type="checkbox" name="q2[]" value="a"> A. Steve Jobs<br>
        <input type="checkbox" name="q2[]" value="b"> B. Dennis Ritchie<br>
        <input type="checkbox" name="q2[]" value="c"> C. Bill Gates<br>

        <!-- Question 3 -->
        <p>3. What were the significant milestones in UNIX evolution?</p>
        <input type="radio" name="q3" value="a"> A. UNIX V6<br>
        <input type="radio" name="q3" value="b"> B. BSD UNIX<br>
        <input type="radio" name="q3" value="c"> C. System III and System V<br>

        <!-- Question 4 -->
        <p>4. Which UNIX command is used for searching within files?</p>
        <input type="radio" name="q4" value="a"> A. ls<br>
        <input type="radio" name="q4" value="b"> B. cd<br>
        <input type="radio" name="q4" value="c"> C. grep<br>

        <!-- Question 5 -->
        <p>5. What is the significance of the UNIX file system hierarchy?</p>
        <input type="radio" name="q5" value="a"> A. It defines the order of file creation<br>
        <input type="radio" name="q5" value="b"> B. It organizes files in a tree-like structure<br>
        <input type="radio" name="q5" value="c"> C. It controls user permissions<br>

        <br><br>
        <input type="submit" value="Submit Quiz">
        </form>

    </div>

        </div> <!-- end of page-content div -->

        <!-- get footer file -->
        <?php
            require($path.'assets/inc/footer.php');
        ?>
    
    </body>

</html>