<?php
require_once 'include/header.php';
include_once 'class/us_visits.php';
$visit = new visit();
$all = $visit->countAll();
if (isset($_POST['search_time'])){
  //$search_count = $visit->countLastMonth();
  $search_count = $visit->countBetween($_POST['ftime'],$_POST['ttime']);  
}
?>

<div id="page-wrapper">
    <div class="graphs">
        <br>


        <div class="col_3">
            <div class="col-md-3 widget widget1">
                <div class="r3_counter_box">
                    <i class="pull-left fa fa-users user icon-rounded"></i>
                    <div class="stats">
                        <h5><strong><?php echo $visit->countToday(); ?></strong></h5>
                        <span>Today Visitors</span>
                    </div>
                </div>
            </div>
            <div class="col-md-3 widget widget1">
                <div class="r3_counter_box">
                    <i class="pull-left fa fa-users user2 icon-rounded"></i>
                    <div class="stats">
                        <h5><strong><?php echo $visit->countLastWeek(); ?></strong></h5>
                        <span>Last Week Visitors</span>
                    </div>
                </div>
            </div>
            <div class="col-md-3 widget widget1">
                <div class="r3_counter_box">
                    <i class="pull-left fa fa-users user1 icon-rounded"></i>
                    <div class="stats">
                        <h5><strong><?php echo $visit->countAll(); ?></strong></h5>
                        <span>Total Visitors</span>
                    </div>
                </div>
            </div>

            <div class="col-md-3 widget">
                <div class="r3_counter_box">
                    <i class="pull-left fa fa-users user3 icon-rounded"></i>
                    <div class="stats">
                        <h5><strong><?php if(isset($search_count)){ echo $search_count; }  else { echo "<i>Please Search</i>";} ?></strong></h5>
                        <span>Searched Visitors</span>
                    </div>
                </div>
            </div>
            <div class="clearfix"> </div>
        </div> 

        <div class="panel panel-default">
            <div class="panel-heading">
                            Searching Visitors 
                        </div>
            <h5></h5>
            <div class="panel-body">
                <form method="POST" action="">
    <div class='col-md-5'>
        <div class="form-group"><label>From : </label>
            <div class='input-group date' id='datetimepicker6'>
                
                <input type='text' class="form-control" name="ftime" required=""/>
                <span class="input-group-addon">
                    <span class="glyphicon glyphicon-calendar"></span>
                </span>
            </div>
        </div>
    </div>
    <div class='col-md-5'>
        <div class="form-group"><label>To : </label>
            <div class='input-group date' id='datetimepicker7'>
                
                <input type='text' class="form-control" name="ttime" required=""/>
                <span class="input-group-addon">
                    <span class="glyphicon glyphicon-calendar"></span>
                </span>
            </div>
        </div>
    </div>
    <div class='col-md-2'>
        <div class="form-group"><br>
            <div class='input-group' >
                
                <input type='submit' class="btn btn-default" name="search_time" value="Search"/>

            </div>
        </div>
    </div>
                </form>
                </div>
</div>
<script type="text/javascript">
    $(function () {
        $('#datetimepicker6').datetimepicker();
        $('#datetimepicker7').datetimepicker({
            useCurrent: false //Important! See issue #1075
        });
        $("#datetimepicker6").on("dp.change", function (e) {
            $('#datetimepicker7').data("DateTimePicker").minDate(e.date);
        });
        $("#datetimepicker7").on("dp.change", function (e) {
            $('#datetimepicker6').data("DateTimePicker").maxDate(e.date);
        });
    });
</script>

        <div class="col_1">

            <div class="col-md-4 span_7">	
                <div class="cal1 cal_2"><div class="clndr"><div class="clndr-controls"><div class="clndr-control-button"><p class="clndr-previous-button">previous</p></div><div class="month">July 2015</div><div class="clndr-control-button rightalign"><p class="clndr-next-button">next</p></div></div><table class="clndr-table" border="0" cellspacing="0" cellpadding="0"><thead><tr class="header-days"><td class="header-day">S</td><td class="header-day">M</td><td class="header-day">T</td><td class="header-day">W</td><td class="header-day">T</td><td class="header-day">F</td><td class="header-day">S</td></tr></thead><tbody><tr><td class="day adjacent-month last-month calendar-day-2015-06-28"><div class="day-contents">28</div></td><td class="day adjacent-month last-month calendar-day-2015-06-29"><div class="day-contents">29</div></td><td class="day adjacent-month last-month calendar-day-2015-06-30"><div class="day-contents">30</div></td><td class="day calendar-day-2015-07-01"><div class="day-contents">1</div></td><td class="day calendar-day-2015-07-02"><div class="day-contents">2</div></td><td class="day calendar-day-2015-07-03"><div class="day-contents">3</div></td><td class="day calendar-day-2015-07-04"><div class="day-contents">4</div></td></tr><tr><td class="day calendar-day-2015-07-05"><div class="day-contents">5</div></td><td class="day calendar-day-2015-07-06"><div class="day-contents">6</div></td><td class="day calendar-day-2015-07-07"><div class="day-contents">7</div></td><td class="day calendar-day-2015-07-08"><div class="day-contents">8</div></td><td class="day calendar-day-2015-07-09"><div class="day-contents">9</div></td><td class="day calendar-day-2015-07-10"><div class="day-contents">10</div></td><td class="day calendar-day-2015-07-11"><div class="day-contents">11</div></td></tr><tr><td class="day calendar-day-2015-07-12"><div class="day-contents">12</div></td><td class="day calendar-day-2015-07-13"><div class="day-contents">13</div></td><td class="day calendar-day-2015-07-14"><div class="day-contents">14</div></td><td class="day calendar-day-2015-07-15"><div class="day-contents">15</div></td><td class="day calendar-day-2015-07-16"><div class="day-contents">16</div></td><td class="day calendar-day-2015-07-17"><div class="day-contents">17</div></td><td class="day calendar-day-2015-07-18"><div class="day-contents">18</div></td></tr><tr><td class="day calendar-day-2015-07-19"><div class="day-contents">19</div></td><td class="day calendar-day-2015-07-20"><div class="day-contents">20</div></td><td class="day calendar-day-2015-07-21"><div class="day-contents">21</div></td><td class="day calendar-day-2015-07-22"><div class="day-contents">22</div></td><td class="day calendar-day-2015-07-23"><div class="day-contents">23</div></td><td class="day calendar-day-2015-07-24"><div class="day-contents">24</div></td><td class="day calendar-day-2015-07-25"><div class="day-contents">25</div></td></tr><tr><td class="day calendar-day-2015-07-26"><div class="day-contents">26</div></td><td class="day calendar-day-2015-07-27"><div class="day-contents">27</div></td><td class="day calendar-day-2015-07-28"><div class="day-contents">28</div></td><td class="day calendar-day-2015-07-29"><div class="day-contents">29</div></td><td class="day calendar-day-2015-07-30"><div class="day-contents">30</div></td><td class="day calendar-day-2015-07-31"><div class="day-contents">31</div></td><td class="day adjacent-month next-month calendar-day-2015-08-01"><div class="day-contents">1</div></td></tr></tbody></table></div></div>
                <!----Calender -------->
                <link rel="stylesheet" href="css/clndr.css" type="text/css" />
                <script src="js/underscore-min.js" type="text/javascript"></script>
                <script src= "js/moment-2.2.1.js" type="text/javascript"></script>
                <script src="js/clndr.js" type="text/javascript"></script>
                <script src="js/site.js" type="text/javascript"></script>
                <!----End Calender -------->
            </div>
            <div class="col-md-4 span_8">

                <div class="activity_box">

                    <div class="scrollbar" id="style-2">
                        <div class="panel-heading2">
                            <h4 class="panel-title">Visitors By Country</h4><br>
                        </div>
                        <?php 

$countries = $visit->fetchAll();
$countriesSet = array();
if($countries){
foreach ($countries as $country){
if(!in_array($country['country'], $countriesSet)){
$countriesSet[] = $country['country']; 
echo '<div class="activity-row1">
                            <div class="col-xs-12 activity-desc2">
                                <h5>'.$country['country'].' Visitors <div class="text-success pull-right">'.$visit->countCountry($country['country']).'</div></h5>

                            </div>
                            <div class="clearfix"> </div>
                        </div>';
}   
}
}
?>
                     
                    </div>
                </div>
            </div>
            <div class="col-md-4 stats-info">
                <div class="panel-heading">
                    <h4 class="panel-title">Browser Stats</h4>
                </div>

                <div class="panel-body">
                    <ul class="list-unstyled">
                        <li>Google Chrome<div class="text-success pull-right"><?php echo $visit->countBrowser('Chrome'); ?>%</div></li>
                        <li>Firefox<div class="text-success pull-right"><?php echo $visit->countBrowser('Firefox'); ?>%</div></li>
                        <li>Internet Explorer<div class="text-success pull-right"><?php echo $visit->countBrowser('Internet Explorer'); ?>%</div></li>
                        <li>Safari<div class="text-success pull-right"><?php echo $visit->countBrowser('Safari'); ?>%</div></li>
                        <li>Opera<div class="text-success pull-right"><?php echo $visit->countBrowser('Opera'); ?>%</div></li>
                        <li>Mobile &amp; tablet<div class="text-success pull-right"><?php echo $visit->countBrowser('Mobile & tablet'); ?>%</div></li>
                        <li class="last">Others<div class="text-danger pull-right"><?php echo $visit->countBrowser('Unknown'); ?>%</div></li> 
                    </ul>
                </div>
            </div>
            <div class="clearfix"> </div>
        </div>


        <?php require_once 'include/footer.php'; ?>
