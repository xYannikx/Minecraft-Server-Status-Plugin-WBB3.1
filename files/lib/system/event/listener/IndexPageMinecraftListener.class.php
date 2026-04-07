<?php
require_once(WCF_DIR.'lib/system/event/EventListener.class.php');

class IndexPageMinecraftListener implements EventListener {
    public function execute($eventObj, $className, $eventName) {
        if(INDEX_ENABLE_MINECRAFT_STATS) {
            $mcIp = defined('MINECRAFT_SERVER_IP') ? MINECRAFT_SERVER_IP : '';
            $mcName = defined('MINECRAFT_SERVER_NAME') ? MINECRAFT_SERVER_NAME : 'Minecraft Server';
            if (empty($mcIp)) return;

            $cacheFile = WCF_DIR . 'cache/minecraft_status_v14.json';
            $cache = null;
            $isStale = true;

            if (file_exists($cacheFile)) {
                $cache = @json_decode(file_get_contents($cacheFile), true);
                if (is_array($cache) && filemtime($cacheFile) > (time() - 60)) {
                    $isStale = false;
                }
            }

            if ($isStale) {
                $url = "https://api.mcsrvstat.us/2/" . urlencode(trim($mcIp));
                $json = false;

                if (function_exists('curl_init')) {
                    $ch = curl_init();
                    curl_setopt($ch, CURLOPT_URL, $url);
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
                    curl_setopt($ch, CURLOPT_TIMEOUT, 2);
                    curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 WCF Minecraft Plugin');
                    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
                    $json = @curl_exec($ch);
                    curl_close($ch);
                }

                if (!$json) {
                    $ctx = stream_context_create(array(
                        'http' => array('timeout' => 2, 'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) WCF Minecraft Plugin'), 
                        'ssl' => array('verify_peer' => false, 'verify_peer_name' => false)
                    ));
                    $json = @file_get_contents($url, false, $ctx);
                }

                if ($json) {
                    $newCache = @json_decode($json, true);
                    if (is_array($newCache) && isset($newCache['online'])) {
                        $cache = $newCache;
                        @file_put_contents($cacheFile, json_encode($cache));
                    } else {
                        if (file_exists($cacheFile)) @touch($cacheFile);
                    }
                } else {
                    if (is_array($cache) && file_exists($cacheFile)) {
                        @touch($cacheFile);
                    } else {
                        $cache = array('online' => false);
                        @file_put_contents($cacheFile, json_encode($cache));
                    }
                }
            }

            // This is for regular index page box (non-portal), ONLY when players > 0
            if (is_array($cache) && isset($cache['online']) && $cache['online'] && isset($cache['players']['online']) && intval($cache['players']['online']) > 0) {
                WCF::getTPL()->assign(array(
                    'mcIndexStatus' => $cache,
                    'mcIndexIp' => $mcIp,
                    'mcIndexName' => $mcName
                ));
                WCF::getTPL()->append('additionalBoxes', WCF::getTPL()->fetch('minecraftIndex'));
            }
        }
    }
}
?>