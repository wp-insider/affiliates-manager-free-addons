<?php
/**
 * Sends the reCAPTCHA verification request through the WordPress HTTP API.
 *
 * The library's default Post method uses file_get_contents(), which fails
 * when allow_url_fopen is disabled. wp_remote_post() picks whatever transport
 * the server supports (cURL or streams) and respects WP proxy/SSL settings.
 */

namespace ReCaptcha\RequestMethod;

use ReCaptcha\ReCaptcha;
use ReCaptcha\RequestMethod;
use ReCaptcha\RequestParameters;

class WPHttpPost implements RequestMethod
{
    /**
     * URL for reCAPTCHA siteverify API
     * @var string
     */
    private $siteVerifyUrl;

    public function __construct($siteVerifyUrl = null)
    {
        $this->siteVerifyUrl = (is_null($siteVerifyUrl)) ? ReCaptcha::SITE_VERIFY_URL : $siteVerifyUrl;
    }

    /**
     * Submit the POST request with the specified parameters.
     *
     * @param RequestParameters $params Request parameters
     * @return string Body of the reCAPTCHA response
     */
    public function submit(RequestParameters $params)
    {
        $response = wp_remote_post($this->siteVerifyUrl, array(
            'body' => $params->toQueryString(),
            'headers' => array('Content-Type' => 'application/x-www-form-urlencoded'),
            'timeout' => 15,
        ));

        if (is_wp_error($response)) {
            error_log('Affiliates Manager reCAPTCHA: verification request failed: ' . $response->get_error_message());
            return '{"success": false, "error-codes": ["' . ReCaptcha::E_CONNECTION_FAILED . '"]}';
        }

        $body = wp_remote_retrieve_body($response);
        if (empty($body)) {
            return '{"success": false, "error-codes": ["' . ReCaptcha::E_CONNECTION_FAILED . '"]}';
        }

        return $body;
    }
}
