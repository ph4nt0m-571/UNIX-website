<?php
	$page='About';
	$path='./../';
	require ($path.'assets/inc/header.php');
?>

    <body>

        <!-- get nav file -->
        <?php
            require($path.'assets/inc/nav.php');
        ?>

        <div class="page-content">

        <!-- Page information -->
        <h1 class="heading">About the Creators</h1>

            <div class="body-copy">

                <h2>Kyle Hsieh</h2>
                <p>A third-year Web and Mobile Development student at RIT. Enjoys video games and cooking.</p>

                <h2>Allison Regnante</h2>
                <p>A third-year New Media Design student at RIT. In addition to studying New Media, I'm taking an immersion in Advertising and PR and minoring in Mobile Design and Development, which is why I'm taking this class. In my free time, I love to hike, cook, ski, run, and take photos.</p>

                <h2>Brandon Seaton</h2>
                <p>A second-year Computing and Information Technology at RIT. Enjoys doing photography and learning foreign languages.</p>

                <h2>Junheng Zheng</h2>
                <p>A second-year Web and Mobile student at RIT. I enjoy coding and design and I love expressing my creativity in unique and different ways. In my free time I love drawing, biking, and having fun with friends/family.</p>

            </div> <!-- end of body-copy div -->

        </div> <!-- end of page-content div -->

        <!-- get footer file -->
        <?php
            require($path.'assets/inc/footer.php');
        ?>

    </body>

</html>