<footer>
    <p>© 2023 Unix Wizard | All Rights Reserved |
        <?php
            $filename = 'index.php';
            if (file_exists($filename)) {
                echo "Last updated: " . date ("l, F d Y, h:ia", filemtime($filename));
            }
        ?>
    </p>
</footer> 