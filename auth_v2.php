<?php include_once('includes/load.php'); ?>
<?php
$req_fields = array('username','password' );
validate_fields($req_fields);
$username = remove_junk($_POST['username']);
$password = remove_junk($_POST['password']);

if(empty($errors)){
    // Query the database to get the user by username
    $sql = "SELECT id, username, password, user_level FROM users WHERE username = '{$username}' LIMIT 1";
    $result = $db->query($sql);

    if($db->num_rows($result)) {
        $user = $db->fetch_assoc($result);

        // Verify the password with the stored hash
        if(password_verify($password, $user['password'])) {
            // Password is correct, so log the user in
            $session->login($user['id']);
            updateLastLogIn($user['id']);

            // Redirect user based on user level
            if($user['user_level'] === '1') {
                $session->msg("s", "Hello ".$user['username'].", Welcome to OSWA-INV.");
                redirect('admin.php',false);
            } elseif ($user['user_level'] === '2') {
                $session->msg("s", "Hello ".$user['username'].", Welcome to OSWA-INV.");
                redirect('special.php',false);
            } else {
                $session->msg("s", "Hello ".$user['username'].", Welcome to OSWA-INV.");
                redirect('home.php',false);
            }
        } else {
            // Password is incorrect
            $session->msg("d", "Sorry, Username/Password incorrect.");
            redirect('index.php',false);
        }
    } else {
        // Username not found
        $session->msg("d", "Sorry, Username/Password incorrect.");
        redirect('index.php',false);
    }
} else {
    $session->msg("d", $errors);
    redirect('login_v2.php',false);
}
?>
