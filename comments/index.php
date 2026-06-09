<?php

require "../../pinclude/dbConnect.inc";

function testInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

if ($mysqli) {

    if (isset($_POST['name']) && isset($_POST['message'])) {

        if ($_POST['name'] != '' && $_POST['message'] != '') {

            //using client entered data, so have to use a prepared statement
            //prepare query, bind, execute, close

            //prepare
            $stmt=$mysqli->prepare("INSERT INTO comments (name,message) VALUES (?,?)");

            //run inputs through the testing function
            $name = testInput($_POST['name']);
            $message = testInput($_POST['message']);

            //bind
            $stmt->bind_param("ss", $name, $message);

            //execute
            $stmt->execute();

            //close
            $stmt->close();

        } //end of if to make sure two fields aren't set to an empty value

    } //end of if to make sure two POST fields have been set

} //end of if to make sure data isn't empty

//get contents of table and send back
$sql = 'SELECT name, message FROM comments';
$res = $mysqli->query($sql);

if ($res) {

    while ($rowHolder = mysqli_fetch_array($res,MYSQLI_ASSOC)) {
        $records[] = $rowHolder;
    }

    //var_dump($records); -> used to debug while loop, displays database table comments
}

?>

<?php
	$page='Comments';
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
            <h1 class="heading">Comments</h1>

            <!-- this block will be fetch from db and display comment list with name -->

            <div class="body-copy">

                <form action="index.php" method="POST">
                    <!-- name input -->
                    Name: <br> <input type="text" id="name" name="name" placeholder="Enter your name">
                    <p>&nbsp;</p>

                    <!-- comment text area -->
                    Comment: <br> <textarea id="message" name="message" cols="90" rows="10" placeholder="Enter your comment"></textarea>

                    <!-- submit button -->
                    <p><input type="submit" value="Add to list"></p>
                </form>

                <table id="comments">
                    <tr>
                        <th>Name</th>
                        <th>Comment</th>
                    </tr>
                    <?php
                        foreach($records as $this_row) {
                            echo '<tr> <td>'.$this_row['name'].'</td> <td>'.$this_row['message'].'</td> </tr>';
                        }
                    ?>
                </table>
                
            </div>

            <!-- if user submits then the info will send to db and insert into table of comments -->

        </div> <!-- end of page-content div -->

        <!-- get footer file -->
        <?php
            require($path.'assets/inc/footer.php');
        ?>

    </body>

</html>