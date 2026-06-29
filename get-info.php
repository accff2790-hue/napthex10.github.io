<?php
$id = $_POST['id'];
function getName($uid) {
    $curl = curl_init();
    curl_setopt_array($curl, array(
        CURLOPT_URL => 'https://napthe.vn/api/auth/player_id_login',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS => json_encode(["app_id" => 100067, "login_id" => $uid, "app_server_id" => 0]),
        CURLOPT_HTTPHEADER => array(
        'Accept-Language: vi-VN,vi;q=0.9,fr-FR;q=0.8,fr;q=0.7,en-US;q=0.6,en;q=0.5',
        'Connection: keep-alive',
        'Cookie: mspid2=51f709839a88cf8bc21df4ca1a17c115; _fbp=fb.1.1780338328491.276469329619857164; _ga=GA1.1.1849195136.1780338329; _ga_5WZJDBPMCK=GS2.1.s1780338328$o1$g1$t1780339467$j60$l0$h0; datadome=fzQPT595oKSrR9FfILnK~W3Pbga93VXxpVDwOUrv3BHe2zfkLbDZh0L9b8J~DwIOuDuOQ4_UJ8tdCVTIYzF2_cYCGOYPC5SAkbNMoQ9A7GBz72szgjWXO7WvsZ9LVvrD; useragent=TW96aWxsYS81LjAgKFdpbmRvd3MgTlQgMTAuMDsgV2luNjQ7IHg2NCkgQXBwbGVXZWJLaXQvNTM3LjM2IChLSFRNTCwgbGlrZSBHZWNrbykgQ2hyb21lLzE0OC4wLjAuMCBTYWZhcmkvNTM3LjM2; _uafec=Mozilla%2F5.0%20(Windows%20NT%2010.0%3B%20Win64%3B%20x64)%20AppleWebKit%2F537.36%20(KHTML%2C%20like%20Gecko)%20Chrome%2F148.0.0.0%20Safari%2F537.36;',
        'Origin: https://napthe.vn',
        'Referer: https://napthe.vn/app',
        'Sec-Fetch-Dest: empty',
        'Sec-Fetch-Mode: cors',
        'Sec-Fetch-Site: same-origin',
        'User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/132.0.0.0 Safari/537.36',
        'accept: application/json',
        'content-type: application/json',
        'sec-ch-ua: "Not A(Brand";v="8", "Chromium";v="132", "Google Chrome";v="132"',
        'sec-ch-ua-mobile: ?0',
        'sec-ch-ua-platform: "Windows"'
      ),
    ));
    $response = curl_exec($curl);
    curl_close($curl);
    $data = json_decode($response, true);
    if (isset($data['nickname'])) {
        return json_encode([
            "status" => "success",
            "name" => $data['nickname'],
            "uid" => $uid
        ], JSON_UNESCAPED_UNICODE);
    } else {
        return json_encode([
            "status" => "error",
            "message" => "Không tìm thấy nickname!"
        ], JSON_UNESCAPED_UNICODE);
    }
}
echo getName($id);