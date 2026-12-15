<?php

namespace Cloudflare\APO\API;

use Cloudflare\APO\Integration\IntegrationInterface;

class Plugin extends Client
{
    public const PLUGIN_API_NAME = 'PLUGIN API';
    public const ENDPOINT = 'https://partners.cloudflare/plugins/';

    //plugin/:id/settings/:human_readable_id setting names
    public const SETTING_DEFAULT_SETTINGS = 'default_settings';
    public const SETTING_IP_REWRITE = 'ip_rewrite';
    public const SETTING_PROTOCOL_REWRITE = 'protocol_rewrite';
    public const SETTING_PLUGIN_SPECIFIC_CACHE = 'plugin_specific_cache';
    public const SETTING_PLUGIN_SPECIFIC_CACHE_TAG = 'plugin_specific_cache_tag';
    public const SETTING_AUTOMATIC_PLATFORM_OPTIMIZATION = 'automatic_platform_optimization';
    public const SETTING_AUTOMATIC_PLATFORM_OPTIMIZATION_CACHE_BY_DEVICE_TYPE = 'automatic_platform_optimization_cache_by_device_type';

    public const SETTING_ID_KEY = 'id';
    public const SETTING_VALUE_KEY = 'value';
    public const SETTING_EDITABLE_KEY = 'editable';
    public const SETTING_MODIFIED_DATE_KEY = 'modified_on';

    public static function getPluginSettingsKeys()
    {
        return array(
            self::SETTING_DEFAULT_SETTINGS,
            self::SETTING_IP_REWRITE,
            self::SETTING_PROTOCOL_REWRITE,
            self::SETTING_PLUGIN_SPECIFIC_CACHE,
            self::SETTING_PLUGIN_SPECIFIC_CACHE_TAG,
            self::SETTING_AUTOMATIC_PLATFORM_OPTIMIZATION,
            self::SETTING_AUTOMATIC_PLATFORM_OPTIMIZATION_CACHE_BY_DEVICE_TYPE,
        );
    }

    /**
     * Whether the given id names one of the plugin's own settings. Setting ids
     * double as option names, so anything else must never be read or written.
     *
     * @param mixed $settingId
     *
     * @return bool
     */
    public static function isPluginSettingKey($settingId)
    {
        return in_array($settingId, self::getPluginSettingsKeys(), true);
    }

    /**
     * @return string
     */
    public function getEndpoint()
    {
        return self::ENDPOINT;
    }

    /**
     * @return string
     */
    public function getAPIClientName()
    {
        return self::PLUGIN_API_NAME;
    }

    /**
     * @param Request $request
     *
     * @return array|mixed
     */
    public function callAPI(Request $request)
    {
        return $this->createAPIError('The url: ' . $request->getUrl() . ' is not a valid path.');
    }

    public function createAPISuccessResponse($result)
    {
        return array(
            'success' => true,
            'result' => $result,
            'messages' => array(),
            'errors' => array(),
        );
    }

    /**
     * @param $pluginSettingKey
     * @param $value
     * @param $editable
     * @param $modified_on
     *
     * @return array
     */
    public function createPluginSettingObject($pluginSettingKey, $value, $editable, $modified_on)
    {
        //allow null for settings that have never been set
        if ($modified_on !== null) {
            // Format ISO 8601
            $modified_on = date('c');
        }

        return array(
            self::SETTING_ID_KEY => $pluginSettingKey,
            self::SETTING_VALUE_KEY => $value,
            self::SETTING_EDITABLE_KEY => $editable,
            self::SETTING_MODIFIED_DATE_KEY => $modified_on,
        );
    }
}
