<?php
/**
 * API Client - Gọi API Node.js bằng cURL
 */
class ApiClient
{
    /**
     * Gửi request GET
     */
    public static function get($endpoint, $params = [], $token = null)
    {
        $url = API_URL . $endpoint;
        if (!empty($params)) {
            $url .= '?' . http_build_query($params);
        }
        return self::request('GET', $url, null, $token);
    }

    /**
     * Gửi request POST
     */
    public static function post($endpoint, $data = [], $token = null)
    {
        return self::request('POST', API_URL . $endpoint, $data, $token);
    }

    /**
     * Gửi request PUT
     */
    public static function put($endpoint, $data = [], $token = null)
    {
        return self::request('PUT', API_URL . $endpoint, $data, $token);
    }

    /**
     * Gửi request DELETE
     */
    public static function delete($endpoint, $token = null)
    {
        return self::request('DELETE', API_URL . $endpoint, null, $token);
    }

    /**
     * Gửi request POST với file upload (multipart/form-data)
     */
    public static function upload($endpoint, $data = [], $files = [], $token = null)
    {
        $url = API_URL . $endpoint;

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);

        // Headers
        $headers = [];
        if ($token) {
            $headers[] = 'Authorization: Bearer ' . $token;
        }
        if (!empty($headers)) {
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        }

        // Build multipart form data
        $postData = $data;
        foreach ($files as $key => $file) {
            if (!empty($file['tmp_name']) && is_uploaded_file($file['tmp_name'])) {
                $postData[$key] = new CURLFile(
                    $file['tmp_name'],
                    $file['type'] ?? 'application/octet-stream',
                    $file['name'] ?? basename($file['tmp_name'])
                );
            }
        }

        curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);

        if ($error) {
            return ['success' => false, 'loi' => 'Lỗi kết nối: ' . $error, 'http_code' => 0];
        }

        $decoded = json_decode($response, true) ?? [];
        return self::normalizeResponse($decoded, $httpCode);
    }

    /**
     * Gửi request PUT với file upload
     */
    public static function uploadPut($endpoint, $data = [], $files = [], $token = null)
    {
        $url = API_URL . $endpoint;

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'PUT');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);

        $headers = [];
        if ($token) {
            $headers[] = 'Authorization: Bearer ' . $token;
        }
        if (!empty($headers)) {
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        }

        $postData = $data;
        foreach ($files as $key => $file) {
            if (!empty($file['tmp_name']) && is_uploaded_file($file['tmp_name'])) {
                $postData[$key] = new CURLFile(
                    $file['tmp_name'],
                    $file['type'] ?? 'application/octet-stream',
                    $file['name'] ?? basename($file['tmp_name'])
                );
            }
        }

        curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);

        if ($error) {
            return ['success' => false, 'loi' => 'Lỗi kết nối: ' . $error, 'http_code' => 0];
        }

        $decoded = json_decode($response, true) ?? [];
        return self::normalizeResponse($decoded, $httpCode);
    }

    /**
     * Core request
     */
    private static function request($method, $url, $data = null, $token = null)
    {
        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);

        // Headers
        $headers = ['Content-Type: application/json'];
        if ($token) {
            $headers[] = 'Authorization: Bearer ' . $token;
        }
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

        // Body
        if ($data !== null && in_array($method, ['POST', 'PUT', 'PATCH'])) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        }

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);

        if ($error) {
            return ['success' => false, 'loi' => 'Lỗi kết nối: ' . $error, 'http_code' => 0];
        }

        $decoded = json_decode($response, true) ?? [];
        $result = self::normalizeResponse($decoded, $httpCode);

        return $result;
    }

    /**
     * Chuẩn hóa response: nếu API trả về mảng tuần tự, gói vào key 'data'
     */
    private static function normalizeResponse($decoded, $httpCode)
    {
        if (is_array($decoded) && (empty($decoded) || array_keys($decoded) === range(0, count($decoded) - 1))) {
            // Mảng tuần tự (indexed array) → gói trong 'data'
            $result = ['data' => $decoded];
        } else if (is_array($decoded)) {
            // Mảng kết hợp (associative) → giữ nguyên key
            $result = $decoded;
        } else {
            $result = ['data' => $decoded];
        }

        $result['http_code'] = $httpCode;
        $result['success'] = $httpCode >= 200 && $httpCode < 300;

        return $result;
    }

    /**
     * Lấy token từ session
     */
    public static function getToken()
    {
        return $_SESSION['jwt_token'] ?? null;
    }
}
