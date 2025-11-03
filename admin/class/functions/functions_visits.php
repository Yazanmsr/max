<?php

$info = unserialize(file_get_contents('http://www.geoplugin.net/php.gp?ip=' . $_SERVER['REMOTE_ADDR']));
//$info = json_decode(file_get_contents('http://freegeoip.net/json/'.$_SERVER['REMOTE_ADDR']), true);

date_default_timezone_set("UTC");

function getLang() {
    $lang = substr($_SERVER['HTTP_ACCEPT_LANGUAGE'], 0, 2);
    $languageTypes = array(
        array('en', 'English'),
        array('aa', 'Afar'),
        array('ab', 'Abkhazian'),
        array('af', 'Afrikaans'),
        array('am', 'Amharic'),
        array('an', 'Aragonese'),
        array('ar', 'Arabic'),
        array('as', 'Assamese'),
        array('ay', 'Aymara'),
        array('az', 'Azeri'),
        array('ba', 'Bashkir'),
        array('be', 'Belarusian'),
        array('bg', 'Bulgarian'),
        array('bh', 'Bihari'),
        array('bi', 'Bislama'),
        array('bn', 'Bengali'),
        array('bo', 'Tibetan'),
        array('br', 'Breton'),
        array('ca', 'Catalan'),
        array('co', 'Corsican'),
        array('cs', 'Czech'),
        array('cy', 'Welsh'),
        array('da', 'Danish'),
        array('de', 'German'),
        array('div', 'Divehi'),
        array('dz', 'Bhutani'),
        array('el', 'Greek'),
        array('eo', 'Esperanto'),
        array('es', 'Spanish'),
        array('et', 'Estonian'),
        array('eu', 'Basque'),
        array('fo', 'Faeroese'),
        array('fa', 'Farsi'),
        array('fi', 'Finnish'),
        array('fj', 'Fiji'),
        array('fr', 'French'),
        array('fy', 'Frisian'),
        array('ga', 'Irish'),
        array('gd', 'Gaelic'),
        array('gl', 'Galician'),
        array('gn', 'Guarani'),
        array('gu', 'Gujarati'),
        array('gv', 'Gaelic'),
        array('ha', 'Hausa'),
        array('he', 'Hebrew'),
        array('hi', 'Hindi'),
        array('hr', 'Croatian'),
        array('ht', 'Creole'),
        array('hu', 'Hungarian'),
        array('hy', 'Armenian'),
        array('id', 'Indonesian'),
        array('ii', 'Nuosu'),
        array('ik', 'Inupiak'),
        array('io', 'Ido'),
        array('is', 'Icelandic'),
        array('it', 'Italian'),
        array('iu', 'Inuktitut'),
        array('iw', 'Hebrew'),
        array('ja', 'Japanese'),
        array('jv', 'Javanese'),
        array('ka', 'Georgian'),
        array('kk', 'Kazakh'),
        array('kl', 'Greenlandic'),
        array('km', 'Cambodian'),
        array('kn', 'Kannada'),
        array('ko', 'Korean'),
        array('kok', 'Konkani'),
        array('ks', 'Kashmiri'),
        array('ku', 'Kurdish'),
        array('ky', 'Kirghiz'),
        array('kz', 'Kyrgyz'),
        array('la', 'Latin'),
        array('li', 'Limburgish'),
        array('ln', 'Lingala'),
        array('lo', 'Laothian'),
        array('lt', 'Lithuanian'),
        array('lv', 'Latvian'),
        array('mg', 'Malagasy'),
        array('mi', 'Maori'),
        array('mk', 'Macedonian'),
        array('ml', 'Malayalam'),
        array('mn', 'Mongolian'),
        array('mo', 'Moldavian'),
        array('mr', 'Marathi'),
        array('ms', 'Malay'),
        array('mt', 'Maltese'),
        array('my', 'Burmese'),
        array('na', 'Nauru'),
        array('ne', 'Nepali'),
        array('nl', 'Dutch'),
        array('no', 'Norwegian'),
        array('oc', 'Occitan'),
        array('om', 'Oromo'),
        array('or', 'Oriya'),
        array('pa', 'Punjabi'),
        array('pl', 'Polish'),
        array('ps', 'Pashto'),
        array('pt', 'Portuguese'),
        array('qu', 'Quechua'),
        array('rm', 'Rhaeto-Romance'),
        array('rn', 'Kirundi'),
        array('ro', 'Romanian'),
        array('ru', 'Russian'),
        array('rw', 'Kinyarwanda'),
        array('sa', 'Sanskrit'),
        array('sb', 'Sorbian'),
        array('sd', 'Sindhi'),
        array('sg', 'Sangro'),
        array('si', 'Sinhalese'),
        array('sk', 'Slovak'),
        array('sl', 'Slovenian'),
        array('sm', 'Samoan'),
        array('sn', 'Shona'),
        array('so', 'Somali'),
        array('sq', 'Albanian'),
        array('sr', 'Serbian'),
        array('ss', 'Siswati'),
        array('st', 'Sesotho'),
        array('su', 'Sundanese'),
        array('sv', 'Swedish'),
        array('sw', 'Swahili'),
        array('sx', 'Sutu'),
        array('sy', 'Syriac'),
        array('ta', 'Tamil'),
        array('te', 'Telugu'),
        array('tg', 'Tajik'),
        array('th', 'Thai'),
        array('ti', 'Tigrinya'),
        array('tk', 'Turkmen'),
        array('tl', 'Tagalog'),
        array('tn', 'Tswana'),
        array('to', 'Tonga'),
        array('tr', 'Turkish'),
        array('ts', 'Tsonga'),
        array('tt', 'Tatar'),
        array('tw', 'Twi'),
        array('ug', 'Uighur'),
        array('uk', 'Ukrainian'),
        array('ur', 'Urdu'),
        array('us', 'English'),
        array('uz', 'Uzbek'),
        array('vi', 'Vietnamese'),
        array('vo', 'Volap�k'),
        array('wa', 'Wallon'),
        array('wo', 'Wolof'),
        array('xh', 'Xhosa'),
        array('yi', 'Yiddish'),
        array('yo', 'Yoruba'),
        array('zh', 'Chinese'),
        array('zu', 'Zulu')
    );
    $i = 0;
    while ($languageTypes[$i][0] != $lang) {
        $i++;
    }
    $language = $languageTypes[$i][1];
    return $language;
}

$user_agent = $_SERVER['HTTP_USER_AGENT'];

function getOS() {

    global $user_agent;

    $os_platform = "Unknown";

    $os_array = array(
        '/windows nt 10/i' => 'Windows 10',
        '/windows nt 6.3/i' => 'Windows 8.1',
        '/windows nt 6.2/i' => 'Windows 8',
        '/windows nt 6.1/i' => 'Windows 7',
        '/windows nt 6.0/i' => 'Windows Vista',
        '/windows nt 5.2/i' => 'Windows Server 2003/XP x64',
        '/windows nt 5.1/i' => 'Windows XP',
        '/windows xp/i' => 'Windows XP',
        '/windows nt 5.0/i' => 'Windows 2000',
        '/windows me/i' => 'Windows ME',
        '/win98/i' => 'Windows 98',
        '/win95/i' => 'Windows 95',
        '/win16/i' => 'Windows 3.11',
        '/macintosh|mac os x/i' => 'Mac OS X',
        '/mac_powerpc/i' => 'Mac OS 9',
        '/linux/i' => 'Linux',
        '/ubuntu/i' => 'Ubuntu',
        '/iphone/i' => 'iPhone',
        '/ipod/i' => 'iPod',
        '/ipad/i' => 'iPad',
        '/android/i' => 'Android',
        '/blackberry/i' => 'BlackBerry',
        '/webos/i' => 'Mobile'
    );

    foreach ($os_array as $regex => $value) {

        if (preg_match($regex, $user_agent)) {
            $os_platform = $value;
        }
    }

    return $os_platform;
}

function getBrowser() {

    global $user_agent;

    $browser = "Unknown";

    $browser_array = array(
        '/msie/i' => 'Internet Explorer',
        '/firefox/i' => 'Firefox',
        '/safari/i' => 'Safari',
        '/chrome/i' => 'Chrome',
        '/opera/i' => 'Opera',
        '/mobile/i' => 'Mobile & tablet'
    );

    foreach ($browser_array as $regex => $value) {

        if (preg_match($regex, $user_agent)) {
            $browser = $value;
        }
    }

    return $browser;
}

function getTime() {
    $time = $_SERVER['REQUEST_TIME'];
    return $time;
}

function getLatitude() {
    global $info;
    $latitude = $info['geoplugin_latitude'];
    //$latitude = $info2['latitude'];
    if (!empty($latitude)) {
        return $latitude;
    } else {
        return 'Unknown';
    }
}

function getLongitude() {
    global $info;
    $longitude = $info['geoplugin_longitude'];
    //$longitude = $info2['longitude'];
    if (!empty($longitude)) {
        return $longitude;
    } else {
        return 'Unknown';
    }
}

function getCountry() {
    global $info;
    $countryName = $info['geoplugin_countryName'];
    //$countryName = $info2['country_name'];
    if (!empty($countryName)) {
        return $countryName;
    } else {
        return 'Unknown';
    }
}

function getCity() {
    global $info;
    $city = $info['geoplugin_city'];
    //$city = $info2['city'];
    if (!empty($city)) {
        return $city;
    } else {
        return 'Unknown';
    }
}

function getIp() {
    $ip = $_SERVER['REMOTE_ADDR'];
    return $ip;
}



function getBrowser2()
{
    $u_agent = $_SERVER['HTTP_USER_AGENT'];
    $bname = 'Unknown';
    $platform = 'Unknown';
    $version= "";

    //First get the platform?
    if (preg_match('/linux/i', $u_agent)) {
        $platform = 'linux';
    }
    elseif (preg_match('/macintosh|mac os x/i', $u_agent)) {
        $platform = 'mac';
    }
    elseif (preg_match('/windows|win32/i', $u_agent)) {
        $platform = 'windows';
    }
   
    // Next get the name of the useragent yes seperately and for good reason
    if(preg_match('/MSIE/i',$u_agent) && !preg_match('/Opera/i',$u_agent))
    {
        $bname = 'Internet Explorer';
        $ub = "MSIE";
    }
    elseif(preg_match('/Firefox/i',$u_agent))
    {
        $bname = 'Mozilla Firefox';
        $ub = "Firefox";
    }
    elseif(preg_match('/Chrome/i',$u_agent))
    {
        $bname = 'Google Chrome';
        $ub = "Chrome";
    }
    elseif(preg_match('/Safari/i',$u_agent))
    {
        $bname = 'Apple Safari';
        $ub = "Safari";
    }
    elseif(preg_match('/Opera/i',$u_agent))
    {
        $bname = 'Opera';
        $ub = "Opera";
    }
    elseif(preg_match('/Netscape/i',$u_agent))
    {
        $bname = 'Netscape';
        $ub = "Netscape";
    }
   
    // finally get the correct version number
    $known = array('Version', $ub, 'other');
    $pattern = '#(?<browser>' . join('|', $known) .
    ')[/ ]+(?<version>[0-9.|a-zA-Z.]*)#';
    if (!preg_match_all($pattern, $u_agent, $matches)) {
        // we have no matching number just continue
    }
   
    // see how many we have
    $i = count($matches['browser']);
    if ($i != 1) {
        //we will have two since we are not using 'other' argument yet
        //see if version is before or after the name
        if (strripos($u_agent,"Version") < strripos($u_agent,$ub)){
            $version= $matches['version'][0];
        }
        else {
            $version= $matches['version'][1];
        }
    }
    else {
        $version= $matches['version'][0];
    }
   
    // check if we have a number
    if ($version==null || $version=="") {$version="?";}
   
    return array(
        'userAgent' => $u_agent,
        'name'      => $bname,
        'version'   => $version,
        'platform'  => $platform,
        'pattern'    => $pattern
    );
}



