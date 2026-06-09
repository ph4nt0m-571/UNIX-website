<!-- desktop nav -->
<div class="top-nav">
    <!-- logomark in top left corner -->
    <a href="../home/index.php"><img src="../assets/img/unixWizard.svg" id="logomark"></a>

    <!-- open button for mobile nav -->
    <span id="openbtn" onclick="openNav()">&#9776;</span>

    <!-- list of nav links for desktop nav, including dropdown on the about section -->
    <div class="nav-links"> 

        <!-- dropdown stuff -->
        <div class="dropdown">
            <a class="drop-button">About</a>
            <div class="dropdown-content">
                <a href="../about/index.php">About Us</a>
                <a href="../references/index.php">References</a>
                <a href="../quiz/index.php">Quiz</a>
                <a href="https://people.rit.edu/ajr9745/iste240/finalproject/feedback.html">Feedback</a>
                <a href="../comments/index.php">Comments</a>
            </div> <!-- end of dropdown-content div -->
        </div> <!-- end of dropdown div -->
        
        <!-- plain horizontal topnav links -->
        <a href="../history/index.php">History</a>
        <a href="../commands/index.php">Commands and Shell Scripting</a>
        <a href="../file/index.php">File System and Permissions</a>
        <a href="../variants/index.php">Variants and Distributions</a>
        <a href="../security/index.php">Security and Best Practices</a>
    </div> <!-- end of nav-links div -->
</div> <!-- end of top-nav div -->

<!-- mobile nav -->
<div id="mobile-nav" class="overlay">
    
    <!-- close button for mobile curtain nav -->
    <a href="javascript:void(0)" id="closebtn" onclick="closeNav()">&times;</a>

    <!-- overlay -->
    <div class="overlay-content">
        <a href="../home/index.php">Home</a>
        <a href="../security/index.php">Security and Best Practices</a>
        <a href="../variants/index.php">Variants and Distributions</a>
        <a href="../file/index.php">File System and Permissions</a>
        <a href="../commands/index.php">Commands and Shell Scripting</a>
        <a href="../history/index.php">History</a>
        <a href="../about/index.php">About Us</a>
        <a href="../references/index.php">References</a>
        <a href="../quiz/index.php">Quiz</a>
        <a href="https://people.rit.edu/ajr9745/iste240/finalproject/feedback.html">Feedback</a>
        <a href="../comments/index.php">Comments</a>
    </div> <!-- end of overlay-content div -->
</div> <!-- end of mobile-nav/overlay div -->