<?php
require_once 'functions/functions_visits.php';
require_once 'database.php';
class visit{  
    
    protected $ip;
    protected $os;
    protected $browser;
    protected $language;
    protected $latitude;
    protected $longitude;
    protected $time;
    protected $country;
    protected $city;

    public function fetchAll(){
        $database = new database();
        $database->performQuery("select * from us_visits ORDER BY country");
        $infoSet = $database->fetchAll();
        return !empty($infoSet)? $infoSet : FALSE;
        echo "<pre>";
        print_r($infoSet);
    }
    public function countToday(){
        $time = time()-(24*60*60);  
        $database = new database();
        $database->performQuery("select count(*) as count from us_visits WHERE time >= '$time' ");
        $count = $database->fetchAll();
        return $count[0]['count'];
    }
    public function countLastWeek(){
        $time1 = time()-(7*24*60*60); 
        $time2 = time()-(24*60*60);
        $database = new database();
        $database->performQuery("select count(*) as count from us_visits WHERE time >= '$time1' and time < '$time2'");
        $count = $database->fetchAll();
        return $count[0]['count'];   
        }
    public function countBetween($time1,$time2){
        
//$time1 = str_replace(':', '/', $time1);
//$time1 = str_replace(' ', '/', $time1);
//$time2 = str_replace(':', '/', $time2);
//$time2 = str_replace(' ', '/', $time2);
//$f = explode('/',$time1);
//$t = explode('/',$time2);
        $time1 = strtotime($time1); 
        $time2 = strtotime($time2);
        $database = new database();
        $database->performQuery("select count(*) as count from us_visits WHERE time >= '$time1' and time < '$time2'");
        $count = $database->fetchAll();
        return $count[0]['count'];   
        }
    public function countLastMonth(){
        $time1 = time()-(30*24*60*60);
        $time2 = time()-(24*60*60);
        $database = new database();
        $database->performQuery("select count(*) as count from us_visits WHERE time >= '$time1' and time < '$time2'");
        $count = $database->fetchAll();
        return $count[0]['count']; 
        }
    public function countBrowser($browser){
        $database = new database();
        $database->performQuery("select count(*) as count from us_visits WHERE browser = '$browser'");
        $count = $database->fetchAll();
        if ($count[0]['count'] !=0){
        return round($count[0]['count']/$this->countAll()*100);
        }  else {
            return 0;    
        }
        }
        public function countCountry($country){
        $database = new database();
        $database->performQuery("select count(*) as count from us_visits WHERE country = '$country'");
        $count = $database->fetchAll();
        if ($count[0]['count'] !=0){
        return round($count[0]['count']);
        }  else {
            return 0;    
        }
        }
    public function countAll(){
        $database = new database();
        $database->performQuery("select count(*) as count from us_visits");
        $count = $database->fetchAll();
        return $count[0]['count'];
        }
    protected function fetchByIp($hours){
        $ip = getIp();
        $time = time()- ($hours * 60 *60);
        
        $database = new database();
        $test = $database->performQuery("select * from us_visits WHERE ip = '$ip' and time >= '$time' ");
        $visitSet = $database->fetchAll();
        return !empty($visitSet)? $visitSet : FALSE;
    }
    public function create() {
        $database = new database();
        if ($this->fetchByIp(0.5)==FALSE){
        $this->ip = getIp();
        $this->os = getOS();
        $this->browser = getBrowser();
        $this->language = getLang();
        $this->latitude = getlatitude();
        $this->longitude = getLongitude();
        $this->time = getTime();
        $this->country = getCountry();
        $this->city = getCity();
        $query = "insert into us_visits(ip, os , browser , language , latitude , longitude , time , country , city)
                  values('$this->ip', '$this->os', '$this->browser', '$this->language' , '$this->latitude' , "
                . "'$this->longitude' , '$this->time' , '$this->country' , '$this->city')";
        $database->performQuery($query);
        }
        $lastId = $database->lastInsertedId();
        return $lastId ? $lastId : FALSE;
    }
    public function delete($id){
        $database = new database();
        $database->performQuery("delete from gallery where id = $id");
        return TRUE;
    }
    public function update($id){
        $database = new database();
        $query = "update gallery set caption_eng = '$this->caption_eng',
                  caption_ar = '$this->caption_ar',
                  index_num = '$this->index_num'
                  where id = $id";  
        $database->performQuery($query);
       return TRUE;
        
    }  
}

?>
