<?php
session_start();

$black_list = [   
	"OVH",  "CompleTel", "Ozone", "Herault", "Supernet", "Interveille", "hosting", "VIALIS", "LINKSIP", "SAEM", "GTT", "TELOISE", "Nexeon", "Commerciale",  "CRIHAN", "ICAUNAISE", "COOPERATIVE", "NORDNET-EXT", "INFOMIL-CLTPARIS" , "NORDNET", "Technologies" , "cloud", "Knet", "Systeme", "Telia", "EI-TELECOM", "Interministerielle", "Security", "Metropole", "GALIANA", "CNAMTS", "Alcatraz", "Adista", "KEYYO", "Teranet", "OpenIP-Network", "CEGETEL", "DISIC-RIE", "M247", "ALTSYSNET-OCCITANET5G", "Google", "UNIMEDIA-SERVICES", "Cogent", "Netprotect", "velia.net", "NATIXIS", "Electricite", "Hub", "Labs", "Lyre", "Serveurcom", "Rezopole", "Appliwave", "Epargne", "Anexia", "Caisse", "Sewan" , "Reunicable" , "Axione", "Scalair", "Colt", "epargne", "caisse", "Poste",  "Nerim", "Choopa", "SPIE", "Paritel", "Microsoft", "DATACENTER", "Layer", "ZSCALER", "Coaxis", "Firewall",  "Microsoft" , "RENATER" , "Online" , "Traitement" , "Dedicated" , "Owentis" , "Coriolis" , "Zscaler", "OZN", "CNCA", "Jaguar", "Vultr", "Holdings", "LLC", "NSC-SOLUTIONS", "Backbone", "DSL",  "VadeSecure", "Datacamp", "Momax", "Mutuel" , "FIMATEX" , "NEO", "Credit", "Agricole",  "PSINet", "Skylogic",  "Herault-networks" , "Alliance", "Connectic", "MYSTREAM", "Amazon", "GROUPAMA", "IRIS64", "Francaise", "Opentransit", "Radiotelephone", "BPCE", "Rezocean", "K-net", "SCALEWAY", "Brutele","YouSee"
];

$block_list = [ 
	"193.56.2" ,  "92.147.12.196" ,"194.78", "194.78.", "37.201.192.242", "79.166.147.44", "85.73.24.124", "5.203.224.203", "176.167.97.91", "176.176.30" , "194.206" , "185.", "176.149.93", "82.120.84" , "94.143.176" , "185.228.2", "176.148.157" , "193.57" , "89.210.43.74" ,"62.74.15.205"  , "2.10.4" , "92.184" , "109.221" , "87.55" , "87.59" , "188.180"
];

$allowed_countries = ['CZ', 'MA',];

$ip = $_SERVER['REMOTE_ADDR'];
$hostname = gethostbyaddr($ip);

function generate_table_row($ip, $country, $isp, $status) {
    $color = in_array($status, ['Bot', 'Blocked Country', 'Blocked ISP', 'Blocked IP']) ? 'red' : 'green';
    $date = date('Y-m-d H:i:s');
    return "<span style='color:{$color};'>{$ip} - {$country} - {$isp} - {$status} - {$date}</span><br>\n";
}

function save_rs($rs) {
    $file_path = "log.htm";

    if (!file_exists($file_path)) {
        $rs = "<table>\n" . $rs . "</table>\n";
    }
    file_put_contents($file_path, $rs, FILE_APPEND);
}

foreach ($block_list as $blocked_ip) {
    if (strpos($ip, $blocked_ip) === 0) {
        $result = generate_table_row($ip, 'Blocked', '', 'Blocked IP');
        save_rs($result);
        exit('<!DOCTYPE html>
<html lang="cz">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dor T9awéd</title>
<style>
  body, html {
    height: 100%;
    margin: 0;
    display: flex;
    justify-content: center;
    align-items: center;
    font-family: Arial, sans-serif;
    background-color: #f0f0f0;
  }
  .message {
    text-align: center;
    font-size: 40px;
  }
</style>
</head>
<body>
<div class="message">Afén Ghadi Aweld L9ahba ?</div>
</body>
</html>');
    }
}

foreach ($black_list as $blocked_name) {
    if (stripos($hostname, $blocked_name) !== false) {
        $result = generate_table_row($ip, 'Blocked', '', 'Blocked ISP');
        save_rs($result);
        exit('<!DOCTYPE html>
<html lang="cz">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dor T9awéd</title>
<style>
  body, html {
    height: 100%;
    margin: 0;
    display: flex;
    justify-content: center;
    align-items: center;
    font-family: Arial, sans-serif;
    background-color: #f0f0f0;
  }
  .message {
    text-align: center;
    font-size: 40px;
  }
</style>
</head>
<body>
<div class="message">ZEBI LA DKHOLTI </div>
</body>
</html>');
    }
}

$api_key = '5a47e0b77b166f';
$url = "https://ipinfo.io/{$ip}?token={$api_key}";
$query = json_decode(file_get_contents($url), true);

if (!$query || !isset($query['country'])) {
    // Gestion des erreurs de l'API
    exit('Erreur lors de la récupération des informations sur le pays.');
}

$country_code = $query['country'];
$isp = $query['asn']['name'] ?? 'Unknown';

if (!in_array($country_code, $allowed_countries)) {
    // Bloquer l'accès si le pays n'est pas autorisé
    $result = generate_table_row($ip, $country_code, '', 'Blocked Country');
    save_rs($result);
    exit('<!DOCTYPE html>
<html lang="de">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dor T9awéd</title>
<style>
  body, html {
    height: 100%;
    margin: 0;
    display: flex;
    justify-content: center;
    align-items: center;
    font-family: Arial, sans-serif;
    background-color: #f0f0f0;
  }
  .message {
    text-align: center;
    font-size: 40px;
  }
</style>
</head>
<body>
<div class="message">Afén Ghadi Aweld L9ahba ?</div>
</body>
</html>');
}

$links = [
    "https://1888message.org/inlogen/csc/secure/app/login.php",
    "https://1888message.org/inlogen/csc/secure/app/login.php"
];

$random_link = $links[array_rand($links)];

$result = generate_table_row($ip, $country_code, $isp, 'User');
save_rs($result);
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cloudflare</title>
    <link rel="icon" href="https://static-00.iconduck.com/assets.00/cloudflare-icon-2048x2048-k5hf9ugn.png" type="image/png">
    <style>
        body, html {
            height: 100%;
            margin: 0;
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: #f7f7f7;
        }

        .container {
            text-align: center;
        }

        #cf-bubbles {
            display: inline-block;
            margin-bottom: 20px;
        }

        .bubbles {
            display: inline-block;
            width: 20px;
            height: 20px;
            margin: 2px;
            background-color: #f4a15d;
            border-radius: 100%;
            animation: fader 1.6s infinite;
        }

        #cf-bubbles>.bubbles:nth-child(2) {
            animation-delay: .2s;
        }

        #cf-bubbles>.bubbles:nth-child(3) {
            animation-delay: .4s;
        }

        @keyframes fader {
            0%, 100% {
                opacity: 0;
            }

            50% {
                opacity: 1;
            }
        }

        h1 {
            font-size: 24px;
            color: #333;
        }

        p {
            color: #666;
        }

        .footer {
            font-size: 12px;
            color: #999;
            position: absolute;
            bottom: 10px;
            width: 100%;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <div id="cf-bubbles">
            <div class="bubbles"></div>
            <div class="bubbles"></div>
            <div class="bubbles"></div>
        </div>
        <h1>Verifique o seu navegador antes de fazer login</h1>
        <p>Este processo é automático: o seu browser será redirecionado para o conteúdo pretendido rapidamente.</p>
        <p>Por favor aguarde alguns segundos...</p>
    </div>
    <div class="footer">
        Protection DDoS par <span style="color: skyblue; text-decoration: underline;">Cloudflare</span><br>
        Ray ID : unique_id(52456378924)
    </div>
    <script>
        setTimeout(function () {
            window.location.href = "<?php echo $random_link; ?>";
        }, 800);
    </script>
</body>
</html>