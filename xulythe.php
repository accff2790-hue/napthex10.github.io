
<?php
	$url = 'https://card24h.com/chargingws/v2';
	$partner_id = "81790848443"; 
	$partner_key =  "27fa9a1c2ebd3855632fea4f385b7eab"; 
    function creatSign($partner_key, $params) {
        $data = array();
        $data['request_id'] = $params['request_id'];
        $data['code'] = $params['code'];
        $data['partner_id'] = $params['partner_id'];
        $data['serial'] = $params['serial'];
        $data['telco'] = $params['telco'];
        $data['command'] = $params['command'];
        ksort($data);
        $sign = $partner_key;
        foreach ($data as $item) {
            $sign .= $item;
        }
        return md5($sign);
    }
    function dv_the($web_gach_the, $parter)
    {
        $url = 'https://'.$web_gach_the.'/chargingws/v2/getfee?partner_id='.$parter;
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $data = curl_exec($ch);
        curl_close($ch);
        return json_decode($data, true);
    }