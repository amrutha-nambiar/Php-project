<?php
class loginController {
    private $db;

    // public function __construct($db) {
    //     $this->db = $db;
    // }

    public function login($username, $password) {
        // Prepare SQL statement to prevent SQL injection

        $this->db = getDatabaseConnection();
        
        $stmt = $this->db->prepare("SELECT * FROM users WHERE username = :username");
        $stmt->bindParam(':username', $username);
        $stmt->execute();

        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Verify user exists and password matches
        if ($user && $password == $user['mpin']) {
            // Successful login logic (e.g., create session, return user data)

            session_start();
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username']; 
            $_SESSION['session_id'] = session_id();
        
            return [
                'status' => 'success',
                'message' => 'Login successful',
                'user' => $user
            ];
        } else {
            // Failed login logic
            return [
                'status' => 'error',
                'message' => 'Invalid username or password'
            ];
        }
    }
}
?>