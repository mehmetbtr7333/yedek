<?php
    ini_set('display_errors', 1);
    error_reporting(E_ALL);
    class payments{
        private $db;
        public function __construct() {
            $this->db = new PDO('mysql:host=localhost;dbname=biterrco_forms','biterrco_mehmetbtr733','Mbitter20066002');
        }
        public function makepayTocash($user,$cash,$payedprice){
            $olddata = "SELECT * FROM cashes WHERE  user = ? AND cashname = ?";
            $olddata = $this->db->prepare($olddata);
            $olddata->execute([$user,$cash]);
            $oldcashtotal = 0;
            foreach($olddata as $data){
                $oldcashtotal = $data['cashtotal'];
            }
            $newcashtotal = intval($oldcashtotal) + intval($payedprice);
            $sql = "UPDATE cashes SET cashtotal = ? WHERE user = ? AND cashname = ?";
            $sql = $this->db->prepare($sql);
            if($sql->execute([$newcashtotal,$user,$cash])){
                return true;
            }
        }
        public function makepayTocurrents($user,$customer,$payedprice,$paytype){
            $olddata = "SELECT * FROM currents WHERE  user = ? AND identity = ?";
            $olddata = $this->db->prepare($olddata);
            $olddata->execute([$user,$customer]);
            $oldcashtotal = 0;
            foreach($olddata as $data){
                $oldcashtotal = $data['cash'];
            }
            if($paytype == true){
                $newcashtotal = intval($oldcashtotal) - intval($payedprice);
            }else if($paytype == false){
                $newcashtotal = intval($oldcashtotal) + intval($payedprice);
            }
            
            $sql = "UPDATE currents SET cash = ? WHERE user = ? AND identity = ?";
            $sql = $this->db->prepare($sql);
            $customer = trim($customer);
            if($sql->execute([$newcashtotal,$user,$customer])){
                return $newcashtotal.$user.$customer;
            }
        
        }
        public function makepayTosaleinvoices($user,$taxnumber,$payedprice){
            $olddata = "SELECT * FROM saleinvoices WHERE  user = ? AND taxnumber = ?";
            $olddata = $this->db->prepare($olddata);
            $olddata->execute([$user,$taxnumber]);
            $oldcashtotal = 0;
            foreach($olddata as $data){
                $oldcashtotal = explode('&',$data['paystate']);
            }
            
            $newcashtotal = intval($oldcashtotal[2]) + intval($payedprice);
           
            $newcashtotal = $oldcashtotal[0].'&'.$oldcashtotal[1].'&'.$newcashtotal;
            $sql = "UPDATE saleinvoices SET paystate = ? WHERE user = ? AND taxnumber = ?";
            $sql = $this->db->prepare($sql);
            $taxnumber = trim($taxnumber);
            if($sql->execute([$newcashtotal,$user,$taxnumber])){
                return $newcashtotal.$user.$taxnumber;
            }
        
        }
        public function makepayTopurchaseinvoices($user,$taxnumber,$payedprice){
            $olddata = "SELECT * FROM purchaseinvoices WHERE  user = ? AND taxnumber = ?";
            $olddata = $this->db->prepare($olddata);
            $olddata->execute([$user,$taxnumber]);
            $oldcashtotal = 0;
            foreach($olddata as $data){
                $oldcashtotal = explode('&',$data['paystate']);
            }
            
            $newcashtotal = intval($oldcashtotal[2]) + intval($payedprice);
           
            $newcashtotal = $oldcashtotal[0].'&'.$oldcashtotal[1].'&'.$newcashtotal;
            $sql = "UPDATE purchaseinvoices SET paystate = ? WHERE user = ? AND taxnumber = ?";
            $sql = $this->db->prepare($sql);
            $taxnumber = trim($taxnumber);
            if($sql->execute([$newcashtotal,$user,$taxnumber])){
                return $newcashtotal.$user.$taxnumber;
            }
        
        }
        public function createPayment($user,$customer,$taxnumber,$paytype,$cash,$payedprice){
            $date = date('d/m/y');
            $sql = "INSERT INTO invoicespayments(customer,taxnumber,paytype,cash,price,user,date) VALUES(?,?,?,?,?,?,?)";
            $sql = $this->db->prepare($sql);
            if($sql->execute([$customer,$taxnumber,$paytype,$cash,$payedprice,$user,$date])){
                return true;
            }
            
            
        
        }
    }
?>