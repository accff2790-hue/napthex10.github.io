<?php
/**
 * CONFIG WEB PHỤ API THẺ
 * Upload file này lên:
 *   public_html/api/config.php
 *
 * Lưu ý:
 * - Không đưa file này cho người khác nếu đã điền ID/KEY thật.
 * - Không để PARTNER_ID / PARTNER_KEY trong JS frontend.
 */

// Domain được phép gọi API phụ.
// Đang để '*' = cho phép tất cả web kết nối.
define('ALLOWED_ORIGIN', '*');

define('CARD_API_URL', 'https://thegiatot.vn/chargingws/v2');

// ID và KEY của API phụ.
define('PARTNER_ID', '5051123994');
define('PARTNER_KEY', '9f7b51d17f769a0f7efd31e6925aacb5');
// Chỉ cho web phụ xử lý các mệnh giá này.
define('ALLOWED_AMOUNTS', [100000, 200000, 500000]);

// Timeout gọi API phụ, đơn vị giây.
define('API_CONNECT_TIMEOUT', 10);
define('API_TIMEOUT', 25);

// Bật/tắt debug.
// Khi chạy thật nên để false để tránh lộ thông tin lỗi chi tiết.
define('DEBUG_MODE', false);
