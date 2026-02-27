<?php
    
    class UserManager {
        private array $users = [];
        private PDO $db;
        public function __construct()
        {
            $host = "db.3wa.io";
            $port = "3306";
            $dbname = "simonlaroche_userbase_poo";
            $connexionString = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8";
    
            $user = "simonlaroche";
            $password = "8d907e25f2f03cd13dc353d2ae9f5891";
    
            $this->db = new PDO(
                $connexionString,
                $user,
                $password,
            );
        }
        
        public function getUsers():array
        {
            return $this->users;
        }
        public function setUsers(array $users):void
        {
            $this->users =$users;
        }
        public function loadUsers():void
        {
            $query = $this->db->prepare('SELECT * FROM users');
            $query->execute();
            $users = $query->fetchAll(PDO::FETCH_ASSOC);
            
            $userArray = [];
            $id = $this->db-> lastInsertId();
            foreach($users as $user){
                $userID = new User($user["username"], $user["email"], $user["password"], $user["role"]);
                $userID -> setId($user["id"]);
                $newUsers = array_push($userArray, $userID);
            }
            $this->setUsers($userArray);
        }
        public function saveUser(User $user):void
        {   $hash = password_hash($user->getPassword(), PASSWORD_DEFAULT);
            $query = $this->db->prepare('INSERT INTO users(username, email, password, role, created_at ) VALUES(:username, :email, :password, :role, :created_at)');   
            $parameters = [
                'username' => $user->getUsername(),
                'email' => $user->getEmail(),
                'password' => $hash,
                'role' => $user->getRole(),
                'created_at' => NULL
            ];
            $query->execute($parameters);
            $id = $this->db->lastInsertId();
            // header('Location: ../index.php');
        }
        public function deleteUser(User $user):void
        {
            $query = $this->db->prepare("DELETE FROM users WHERE id = :id");
            $parameters = [
                'id'=> $user ->getId()
            ];
            $query->execute($parameters);
        }
    }


?>