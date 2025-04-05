<?php

class path{
    public $indexPath = "http://localhost/dashboard/xn--sgn-jua/";
    public $indexName = "localhost";
    function goto_index(){
        header("Location:". $this->indexPath);
    }
    function set_cookie($email){
        setcookie("email", $email, time() + 43200, "/", ".". $this->indexName);
    }
}
?>